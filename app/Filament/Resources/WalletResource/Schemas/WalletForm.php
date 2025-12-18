<?php

namespace App\Filament\Resources\WalletResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use App\Models\User;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Support\Enums\FontFamily;

class WalletForm
{
    /**
     * إرجاع الـ schema الخاصة بنموذج المحفظة
     *
     * @return array
     */
    public static function schema(): array
    {
        return [
            ComponentsSection::make('معلومات المحفظة الأساسية')
                ->columns(2)
                ->schema([
                    Select::make('user_id')
                        ->label('مالك المحفظة')
                        ->required()
                        ->relationship('user', 'name') // العلاقة مع نموذج المستخدم
                        ->searchable()
                        ->preload()
                        ->options(User::all()->pluck('name', 'id'))
                        ->placeholder('اختر المستخدم صاحب المحفظة'),

                    TextInput::make('uuid')
                        ->label('الرمز المرجعي للمحفظة (UUID)')
                        ->default(fn () => (string)\Illuminate\Support\Str::uuid())
                        ->required()
                        ->maxLength(36)
                        ->unique(ignoreRecord: true)
                        ->disabledOn('edit')
                        ->columnSpan(1),
                ]),

            ComponentsSection::make('الرصيد')
                ->columns(1)
                ->schema([
                    TextInput::make('balance')
                        ->label('الرصيد الحالي (ر.س)')
                        ->numeric()
                        ->step(0.01)
                        ->minValue(0)
                        ->default(0.00)
                        ->required()
                        ->fontFamily(FontFamily::Mono)
                        ->suffix('ILS'),
                ]),
        ];
    }
    protected static function generateUniqueUuid(): string
{
    do {
        $uuid = (string) \Illuminate\Support\Str::uuid();
    } while (\App\Models\Wallet::where('uuid', $uuid)->exists());

    return $uuid;
}
}
