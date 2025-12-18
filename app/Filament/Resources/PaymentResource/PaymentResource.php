<?php

namespace App\Filament\Resources\PaymentResource;

use App\Filament\Resources\PaymentResource\Pages\CreatePayment;
use App\Filament\Resources\PaymentResource\Pages\EditPayment;
use App\Filament\Resources\PaymentResource\Pages\ListPayments;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use UnitEnum;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;
    protected static string|UnitEnum|null $navigationGroup = 'إدارة المحفظة والمدفوعات';
    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'عملية دفع';
    protected static ?string $pluralModelLabel = 'المدفوعات';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            ComponentsSection::make('بيانات الدفع')
                ->schema([
                    TextInput::make('wallet_search')
                        ->label('ابحث بالاسم أو رقم الجوال')
                        ->placeholder('059xxxxxxx أو اسم المستخدم')
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if (strlen($state) < 3) {
                                $set('wallet_id', null);
                                $set('wallet_info', null);
                                return;
                            }

                            $query = \App\Models\User::query()->with('wallet');

                            if (preg_match('/^\d+$/', $state)) {
                                $query->where('phone', $state);
                            } else {
                                $query->where('name', 'like', "%{$state}%");
                            }

                            $user = $query->first();

                            if (!$user || !$user->wallet) {
                                $set('wallet_id', null);
                                $set('wallet_info', null);
                                return;
                            }

                            $set('wallet_id', $user->wallet->id);

                            // هنا نعيّن wallet_info كـ state
                            $set('wallet_info', [
                                'name' => $user->name,
                                'phone' => $user->phone,
                                'balance' => number_format($user->wallet->balance, 2),
                            ]);
                        })
                        ->dehydrated(false),

                    // حقل مخفي لتخزين الحالة
                    Hidden::make('wallet_info')
                        ->dehydrated(false),
Hidden::make('wallet_id')
    ->required()
    ->dehydrated(true), 
                    // Placeholder لعرض الاسم والرقم والرصيد
                    Placeholder::make('wallet_info_display')
                        ->label('بيانات المستخدم')
                        ->content(function ($get) {
                            $info = $get('wallet_info');
                            if (!$info) {
                                return 'لم يتم اختيار مستخدم بعد';
                            }
                            return "👤 {$info['name']} | 📞 {$info['phone']} | 💰 {$info['balance']} ILS";
                        }),


                    Select::make('bill_id')
                        ->label('الفاتورة')
                        ->relationship('bill', 'name') // أو أي عمود يصف الفاتورة
                        ->searchable()
                        ->preload()
                        ->required(),
                    ToggleButtons::make('type')
                        ->label('نوع العملية')
                        ->options([
                            'deposit' => 'إيداع',
                            'withdrawal' => 'سحب',
                            'transfer' => 'تحويل',
                        ])
                        ->colors([
                            'deposit' => 'success',
                            'withdrawal' => 'danger',
                            'transfer' => 'warning',
                        ])
                        ->inline()
                        ->required(),
                    TextInput::make('amount')
                        ->label('المبلغ (ILS)')
                        ->numeric()
                        ->prefix('ILS')
                        ->required(),

                    Select::make('status')
                        ->label('حالة الدفع')
                        ->options([
                            'pending' => 'قيد الانتظار',
                            'completed' => 'مكتملة',
                            'failed' => 'فاشلة',
                        ])
                        ->default('completed')
                        ->required(),

                    TextInput::make('reference_id')
                        ->label('رقم مرجعي')
                        ->maxLength(255)
                        ->nullable(),

                    DateTimePicker::make('payment_date')
                        ->label('تاريخ ووقت العملية')
                        ->default(now())
                        ->required(),

                    Textarea::make('notes')
                        ->label('ملاحظات')
                        ->columnSpanFull()
                        ->nullable(),
                ])
                ->columns(2),
        ]);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('wallet.user.name')
                    ->label('المستخدم')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('amount')
                    ->label('المبلغ')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' ILS')
                    ->sortable(),

                TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'deposit' => 'success',
                        'withdrawal' => 'danger',
                        'transfer' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge(),

                TextColumn::make('payment_date')
                    ->label('التاريخ')
                    ->dateTime(),

                TextColumn::make('reference_id')
                    ->label('المرجع')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('تصفية حسب النوع')
                    ->options([
                        'deposit' => 'إيداع',
                        'withdrawal' => 'سحب',
                        'transfer' => 'تحويل',
                    ]),

                SelectFilter::make('status')
                    ->label('تصفية حسب الحالة')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'completed' => 'مكتملة',
                        'failed' => 'فاشلة',
                    ]),

            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }


    public static function mutateFormDataBeforeSave(array $data, $record): array
    {
        if (isset($data['wallet_id'])) {
            $wallet = Wallet::findOrFail($data['wallet_id']);
            $data['user_id'] = $wallet->user_id;
        }

        return $data;
    }


    /**
     * قبل حفظ تعديل الدفع، عدل الرصيد
     */

    // public static function canAccess(): bool
    // {
    //     /** @var User|null $user */
    //     $user = Auth::user();

    //     return $user?->hasRole('admin') ?? false;
    // }
    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'create' => CreatePayment::route('/create'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }
}
