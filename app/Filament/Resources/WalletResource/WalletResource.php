<?php

namespace App\Filament\Resources\WalletResource;

use App\Filament\Resources\WalletResource\Pages\CreateWallet;
use App\Filament\Resources\WalletResource\Pages\EditWallet;
use App\Filament\Resources\WalletResource\Pages\ListWallets;
use App\Models\User;
use App\Models\Wallet;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use BackedEnum;
use UnitEnum;

class WalletResource extends Resource
{
    protected static ?string $model = Wallet::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWallet;
    protected static string|UnitEnum|null $navigationGroup = 'إدارة المحفظة والمدفوعات';
    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'محفظة';
    protected static ?string $pluralModelLabel = 'المحافظ';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            ComponentsSection::make('بيانات المحفظة الأساسية')
                ->schema([
                    // حقل البحث عن المستخدم
                    TextInput::make('user_search')
                        ->label('ابحث باسم المستخدم أو رقم الجوال')
                        ->placeholder('059xxxxxxx أو اسم المستخدم')
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if (strlen($state) < 3) {
                                $set('user_id', null);
                                $set('user_info', null);
                                return;
                            }

                            $query = User::query();

                            if (preg_match('/^\d+$/', $state)) {
                                $query->where('phone', 'like', "%{$state}%");
                            } else {
                                $query->where('name', 'like', "%{$state}%");
                            }

                            $user = $query->first();

                            if (!$user) {
                                $set('user_id', null);
                                $set('user_info', 'لم يتم العثور على مستخدم بهذا الاسم أو الرقم');
                                return;
                            }

                            // تحقق من وجود محفظة مسبقًا
                            $existingWallet = Wallet::where('user_id', $user->id)
                                ->first();

                            if ($existingWallet) {
                                $set('user_id', null);
                                $set('user_info', sprintf(
                                    '⚠️ هذا المستخدم لديه محفظة بالفعل: %.2f ILS',
                                    $existingWallet->balance
                                ));
                                return;
                            }

                            // تعيين user_id و user_info
                            $set('user_id', $user->id);
                            $set('user_info', sprintf(
                                '👤 %s | 📞 %s | ✅ لا توجد محفظة',
                                $user->name,
                                $user->phone
                            ));
                        })
                        ->dehydrated(false),

                    // حقل مخفي لتخزين user_id
                    Hidden::make('user_id')->required(),

                    // Placeholder لعرض المعلومات
                    Placeholder::make('user_info_display')
                        ->label('بيانات المستخدم')
                        ->content(fn($get) => $get('user_info') ?? 'لم يتم اختيار مستخدم بعد'),

                    // الرصيد
                    TextInput::make('balance')
                        ->label('الرصيد الافتراضي')
                        ->numeric()
                        ->default(0)
                        ->prefix('ILS')
                        ->required(),

                    // UUID المحفظة
                    TextInput::make('uuid')
                        ->label('رقم المحفظة (UUID)')
                        ->required()
                        ->maxLength(36)
                        ->default(fn () => (string) \Illuminate\Support\Str::uuid())
                        ->disabled()
                        ->columnSpanFull(),

                    // ملاحظات
                    TextInput::make('notes')
                        ->label('ملاحظات')
                        ->nullable()
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('uuid')->label('UUID')->searchable(),
                TextColumn::make('user.name')->label('اسم المستخدم')->searchable(),
                TextColumn::make('balance')->label('الرصيد')->numeric(2)->suffix('ILS'),
                TextColumn::make('created_at')->label('تاريخ الإنشاء')->dateTime(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWallets::route('/'),
            'create' => CreateWallet::route('/create'),
            'edit' => EditWallet::route('/{record}/edit'),
        ];
    }
}
