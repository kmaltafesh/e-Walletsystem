<?php

namespace App\Filament\Resources\TransactionResource;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\Pages\ListTransactions;
use App\Filament\Resources\TransactionResource\Pages\ViewTransaction;
use App\Models\Transaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;
    protected static string|UnitEnum|null $navigationGroup  = 'معاملات الإدارة المالية';
    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'معاملة';
    protected static ?string $pluralModelLabel = 'سجلات المعاملات';

    /**
     * نموذج الإدخال (Form) سيكون للقراءة فقط في الغالب.
     */
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Section::make('تفاصيل المعاملة')
                ->columns(3)
                ->schema([
                    // رقم المعاملة المرجعي
                    TextInput::make('uuid')
                        ->label('الرمز المرجعي (UUID)')
                        ->disabled()
                        ->columnSpan(2),

                    // حالة المعاملة
                    TextInput::make('status')
                        ->label('الحالة')
                        ->disabled(),

                    // المحفظة المتأثرة
                    Select::make('wallet_id')
                        ->label('المحفظة')
                        ->relationship('wallet', 'uuid') // يمكنك عرض اسم المستخدم هنا بدلاً من الـ UUID
                        ->disabled()
                        ->columnSpan(1),

                    // المبلغ المتأثر
                    TextInput::make('amount')
                        ->label('المبلغ')
                        ->numeric()
                        ->prefix('ILS')
                        ->disabled(),

                    // الرصيد بعد العملية (للتدقيق)
                    TextInput::make('balance_after')
                        ->label('الرصيد بعد العملية')
                        ->numeric()
                        ->prefix('ILS')
                        ->disabled(),

                    // نوع المعاملة
                    TextInput::make('type')
                        ->label('النوع')
                        ->disabled(),

                    // رابط السجل المرجعي (Polymorphic)
                    KeyValue::make('reference_type')
                        ->label('نوع السجل المرجعي')
                        ->disabled(),

                    TextInput::make('reference_id')
                        ->label('معرّف السجل المرجعي')
                        ->disabled(),

                    // الملاحظات الإضافية
                    Textarea::make('notes')
                        ->label('ملاحظات')
                        ->columnSpanFull()
                        ->disabled(),
                ]),
        ]);
    }

    /**
     * الجدول الرئيسي لعرض سجلات المعاملات.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. المحفظة والمالك
                TextColumn::make('wallet.user.name')
                    ->label('مالك المحفظة')
                    ->searchable(query: fn($query, $search) => $query->whereHas('wallet.user', fn($q) => $q->where('name', 'like', "%{$search}%"))),

                // 2. المبلغ مع التمييز اللوني
                TextColumn::make('amount')
                    ->label('المبلغ (ش)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix('ILS')
                    ->weight(FontWeight::Bold)
                    ->color(fn(float $state): string => match (true) {
                        $state > 0 => Color::Green[500],
                        $state < 0 => Color::Red[500],
                        default     => Color::Gray[500],
                    })
                    ->sortable(),

                // 3. نوع المعاملة
                BadgeColumn::make('type')
                    ->label('النوع')
                    ->colors([
                        'primary' => 'transfer',
                        'success' => 'topup',
                        'info' => 'bill_payment',
                        'warning' => 'refund',
                    ])
                    ->sortable()
                    ->searchable(),

                // 4. حالة المعاملة
                BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'success' => 'completed',
                        'danger' => 'failed',
                        'warning' => 'pending',
                    ])
                    ->sortable(),

                // 5. الرصيد بعد (للتدقيق)
                TextColumn::make('balance_after')
                    ->label('الرصيد بعد')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' ILS')
                    ->toggleable(isToggledHiddenByDefault: true),

                // 6. التاريخ
                TextColumn::make('created_at')
                    ->label('التاريخ')
                    ->dateTime()
                    ->sortable(),

                // 7. الـ UUID المرجعي
                TextColumn::make('uuid')
                    ->label('UUID')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                // تصفية حسب نوع المعاملة
                SelectFilter::make('type')
                    ->label('نوع المعاملة')
                    ->options([
                        'transfer' => 'تحويل',
                        'topup' => 'شحن رصيد',
                        'bill_payment' => 'دفع فاتورة',
                    ]),
                // تصفية حسب المحفظة
                SelectFilter::make('wallet_id')
                    ->label('المحفظة')
                    ->relationship('wallet', 'uuid')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                ViewAction::make(),
                // EditAction::make(), // نادراً ما يتم تعديل المعاملات يدوياً
                // DeleteAction::make(), // نادراً ما يتم حذف المعاملات يدوياً
            ])
            ->bulkActions([
                // لا يوجد إجراءات جماعية للمراجعة المالية
            ]);
    }
// public static function canAccess(): bool
// {
//     /** @var User|null $user */
//     $user = Auth::user();

//     return $user?->hasRole('admin') ?? false;
// }
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTransactions::route('/'),
            // 'create' => Pages\CreateTransaction::route('/create'), // تم إيقاف الإنشاء اليدوي
            'view' => ViewTransaction::route('/{record}'),
            // 'edit' => Pages\EditTransaction::route('/{record}/edit'), // تم إيقاف التعديل اليدوي
        ];
    }

    // إخفاء زر الإنشاء في صفحة القائمة
    public static function canCreate(): bool
    {
        return false;
    }
}
