<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransferResource\Pages;
use App\Models\Transfer;
use App\Services\OpenAIService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use UnitEnum;

class TransferResource extends Resource
{
    protected static ?string $model = Transfer::class;
    
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path';
    
    protected static string|UnitEnum|null $navigationGroup = 'إدارة المالية';
    
    protected static ?string $modelLabel = 'تحويل مالي';
    
    protected static ?string $pluralModelLabel = 'سجل التحويلات';
    
    protected static ?int $navigationSort = 2;

    public static function canEdit(?Model $record = null): bool
    {
        return false;
    }

    public static function canDelete(?Model $record = null): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            ComponentsSection::make('تفاصيل التحويل')
                ->description('معلومات التحويل المالي')
                ->icon('heroicon-o-information-circle')
                ->columns(2)
                ->schema([
                    Select::make('sender_wallet_id')
                        ->label('المحفظة المُرسِلة')
                        ->relationship('senderWallet.user', 'name')
                        ->searchable()
                        ->preload()
                        ->disabled()
                        ->dehydrated(false),

                    Select::make('receiver_wallet_id')
                        ->label('المحفظة المُستقبِلة')
                        ->relationship('receiverWallet.user', 'name')
                        ->searchable()
                        ->preload()
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('amount')
                         ->label('المبلغ')
                ->numeric()
                ->required()
                ->suffix('ILS'),

                    Select::make('status')
                        ->label('حالة التحويل')
                        ->options(self::getStatusOptions())
                        ->disabled()
                        ->dehydrated(false),

                    Textarea::make('note')
                        ->label('الملاحظات')
                        ->columnSpanFull()
                        ->rows(3)
                        ->disabled()
                        ->dehydrated(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('رقم التحويل')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('التاريخ')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('senderWallet.user.name')
                    ->label('المرسِل')
                    ->searchable()
                    ->weight(FontWeight::Bold)
                    ->icon('heroicon-o-arrow-up-circle')
                    ->iconColor('danger')
                    ->copyable()
                    ->copyMessage('تم نسخ اسم المرسل'),

                TextColumn::make('receiverWallet.user.name')
                    ->label('المستقبِل')
                    ->searchable()
                    ->weight(FontWeight::Bold)
                    ->icon('heroicon-o-arrow-down-circle')
                    ->iconColor('success')
                    ->copyable()
                    ->copyMessage('تم نسخ اسم المستقبل'),

                TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('ILS')
                    ->sortable()
                    ->alignEnd()
                    ->weight(FontWeight::Bold)
                    ->color('primary'),

                TextColumn::make('balance_after')
                    ->label('الرصيد بعد التحويل')
                    ->money('ILS')
                    ->sortable()
                    ->alignEnd()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::getStatusLabel($state))
                    ->color(fn (string $state): string => self::getStatusColor($state)),

                TextColumn::make('note')
                    ->label('الملاحظات')
                    ->limit(50)
                    ->wrap()
                    ->tooltip(fn (Transfer $record): ?string => $record->note)
                    ->toggleable()
                    ->placeholder('لا توجد ملاحظات'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('حالة التحويل')
                    ->options(self::getStatusOptions())
                    ->multiple(),
            ])
            ->actions([
                ViewAction::make()
                    ->label('عرض'),

                self::getAiAnalysisAction(),
            ])
            ->bulkActions([])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->emptyStateHeading('لا توجد تحويلات')
            ->emptyStateDescription('لم يتم إجراء أي تحويلات مالية بعد')
            ->emptyStateIcon('heroicon-o-arrow-path');
    }

    protected static function getAiAnalysisAction(): Action
    {
        return Action::make('analyze')
            ->label('تحليل AI')
            ->icon('heroicon-o-sparkles')
            ->color('info')
            ->modalHeading('تحليل الذكاء الاصطناعي للتحويل')
            ->modalDescription('سيتم تحليل التحويل المالي باستخدام الذكاء الاصطناعي')
            ->modalSubmitActionLabel('تنفيذ التحليل')
            ->modalCancelActionLabel('إلغاء')
            ->requiresConfirmation()
            ->action(function (Transfer $record) {
                try {
                    $analysis = self::performAiAnalysis($record);
                    
                    Notification::make()
                        ->title('تم إجراء التحليل بنجاح')
                        ->body($analysis)
                        ->success()
                        ->duration(10000)
                        ->send();
                        
                    session()->flash('ai_analysis', $analysis);
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('فشل التحليل')
                        ->body('حدث خطأ أثناء تحليل التحويل: ' . $e->getMessage())
                        ->danger()
                        ->send();
                }
            })
            ->visible(fn (Transfer $record): bool => $record->status === 'completed');
    }

    protected static function performAiAnalysis(Transfer $transfer): string
    {
        $cacheKey = "transfer_analysis_{$transfer->id}";
        
        return Cache::remember($cacheKey, now()->addHours(24), function () use ($transfer) {
            $ai = app(OpenAIService::class);
            
            $prompt = self::buildAnalysisPrompt($transfer);
            $response = $ai->chat($prompt);
            
            return self::extractAnalysisFromResponse($response);
        });
    }

    protected static function buildAnalysisPrompt(Transfer $transfer): string
    {
        return sprintf(
            "قم بتحليل هذا التحويل المالي:
- المرسل: %s
- المستقبل: %s
- المبلغ: %s ILS
- الحالة: %s
- التاريخ: %s
- ملاحظات: %s

قدم تحليلاً مختصراً يتضمن:
1. تقييم المخاطر (منخفض/متوسط/عالي)
2. التصنيف (عادي/مشبوه/يحتاج مراجعة)
3. نصائح للمدير
4. أي ملاحظات إضافية",
            $transfer->senderWallet->user->name,
            $transfer->receiverWallet->user->name,
            number_format($transfer->amount, 2),
            self::getStatusLabel($transfer->status),
            $transfer->created_at->format('Y-m-d H:i'),
            $transfer->note ?? 'لا توجد ملاحظات'
        );
    }

    protected static function extractAnalysisFromResponse($response): string
    {
        if (is_string($response)) {
            return $response;
        }
        
        if (is_array($response) && isset($response['choices'][0]['message']['content'])) {
            return $response['choices'][0]['message']['content'];
        }
        
        if (is_object($response)) {
            if (isset($response->choices[0]->message->content)) {
                return $response->choices[0]->message->content;
            }
            
            if (method_exists($response, 'toArray')) {
                $arr = $response->toArray();
                return $arr['choices'][0]['message']['content'] ?? json_encode($arr);
            }
            
            return json_encode($response);
        }
        
        return 'لم يتم الحصول على نتيجة من خدمة الذكاء الاصطناعي.';
    }

    protected static function getStatusOptions(): array
    {
        return [
            'completed' => 'مكتمل',
            'failed' => 'فشل',
            'pending' => 'قيد الانتظار',
        ];
    }

    protected static function getStatusLabel(string $status): string
    {
        return self::getStatusOptions()[$status] ?? $status;
    }

    protected static function getStatusColor(string $status): string
    {
        return match ($status) {
            'completed' => 'success',
            'failed' => 'danger',
            'pending' => 'warning',
            default => 'gray',
        };
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransfers::route('/'),
        ];
    }
}