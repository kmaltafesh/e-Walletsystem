<?php

namespace App\Filament\Resources\TopupResource;

use App\Filament\Resources\TopupResource\Pages\CreateTopup;
use App\Filament\Resources\TopupResource\Pages\EditTopup;
use App\Filament\Resources\TopupResource\Pages\ListTopups;
use App\Models\Topup;
use App\Models\Wallet;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Forms\Components\Placeholder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Filament\Forms\Form;

class TopupResource extends Resource
{
    protected static ?string $model = Topup::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static string|null $navigationGroup  = 'إدارة المالية';
    protected static ?string $modelLabel = 'عملية شحن';
    protected static ?string $pluralModelLabel = 'عمليات الشحن';
    public static function form(Form $form): Form
    {
        return $form->schema([
            // البحث عن المستخدم أو رقم الجوال
            TextInput::make('wallet_search')
                ->label('ابحث باسم المستخدم أو رقم الجوال')
                ->placeholder('059xxxxxxx أو اسم المستخدم')
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    if (strlen($state) < 3) {
                        $set('wallet_id', null);
                        $set('wallet_info', null);
                        return;
                    }

                    $wallet = Wallet::with('user')
                        ->when(preg_match('/^\d+$/', $state), fn($q) => $q->whereHas('user', fn($q) => $q->where('phone', 'like', "%{$state}%")))
                        ->when(!preg_match('/^\d+$/', $state), fn($q) => $q->whereHas('user', fn($q) => $q->where('name', 'like', "%{$state}%")))
                        ->first();

                    if (!$wallet) {
                        $set('wallet_id', null);
                        $set('wallet_info', null);
                        return;
                    }

                    $set('wallet_id', $wallet->id);
                    $set('wallet_info', [
                        'name' => $wallet->user->name,
                        'phone' => $wallet->user->phone,
                        'uuid' => $wallet->uuid,
                        'balance' => number_format($wallet->balance, 2),
                    ]);
                })
                ->dehydrated(false),


            // Placeholder لإظهار بيانات المحفظة والمستخدم
            Placeholder::make('wallet_info_display')
                ->label('بيانات المحفظة')
                ->content(
                    fn($get) => $get('wallet_info')
                        ? "👤 {$get('wallet_info')['name']} | 📞 {$get('wallet_info')['phone']} | 💰 {$get('wallet_info')['balance']} ILS | 🆔 {$get('wallet_info')['uuid']}"
                        : 'لم يتم اختيار مستخدم بعد'
                ),

            // حقل مخفي لتخزين wallet_id الفعلي
            Select::make('wallet_id')
                ->label('المحفظة')
                ->options(function () {
                    return Wallet::all()->pluck('uuid', 'id')->toArray();
                })
                ->required()
                ->disabled() // بدلاً من hidden()
                ->dehydrated() // إضافة هذا السطر فقط
                ->reactive(),
            TextInput::make('amount')
                ->label('المبلغ')
                ->numeric()
                ->required(),

            Select::make('status')
                ->label('الحالة')
                ->options([
                    'pending' => 'معلق',
                    'approved' => 'مقبول',
                    'rejected' => 'مرفوض',
                ])
                ->default('pending')
                ->required(),

            FileUpload::make('receipt_path')
                ->label('صورة الإيصال')
                ->image()
                ->directory('receipts/topups')
                ->nullable(),

            Textarea::make('notes')
                ->label('الملاحظات')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('wallet.uuid')->label('رقم المحفظة / UUID')->sortable()->searchable(),
                TextColumn::make('amount')->label('المبلغ')->money('ILS')->sortable(),
                BadgeColumn::make('status')->label('الحالة')->colors([
                    'warning' => 'pending',
                    'success' => 'approved',
                    'danger' => 'rejected',
                ]),
                ImageColumn::make('receipt_path')->label('الإيصال')->square(),
                TextColumn::make('created_at')->label('تاريخ الإنشاء')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('الحالة')->options([
                    'pending' => 'معلق',
                    'approved' => 'مقبول',
                    'rejected' => 'مرفوض',
                ]),
            ])
            ->actions([
                // Filament سيستخدم Policy تلقائيًا للتحقق من الصلاحيات
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make()
                    ->visible(fn() => Gate::allows('edit-topup')),
            ]);
    }
    // public static function canAccess(): bool
    // {
    //     /** @var User|null $user */
    //     $user = Auth::user();

    //     return $user?->hasRole('admin') ?? false;
    // }
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->hasRole('agent')) {
            // Agent يرى عمليات الشحن للمحافظ التي يملكها فقط
            return $query->whereHas('wallet', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        // Admin يرى كل العمليات
        return $query;
    }
    public static function getPages(): array
    {
        return [
            'index' => ListTopups::route('/'),
            'create' => CreateTopup::route('/create'),
            'edit' => EditTopup::route('/{record}/edit'),
        ];
    }
}
