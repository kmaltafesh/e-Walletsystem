<?php

namespace App\Filament\Resources\WalletResource\Schemas;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\TextSize;

class WalletInfolist
{
    /**
     * تكوين مخطط المحفظة لعرض المعلومات
     */
    public static function configure(): array
    {
        return [
            // قسم تفاصيل المستخدم والمحفظة
            ComponentsSection::make('تفاصيل المحفظة')
                ->columns(2)
                ->schema([
                    TextInput::make('user.name')
                        ->label('مالك المحفظة')
                        ->size(TextSize::Large)
                        ->weight(FontWeight::SemiBold)
                        ->disabled(),

                    TextInput::make('uuid')
                        ->label('الرمز المرجعي للمحفظة')
                        ->copyable()
                        ->copyMessage('تم نسخ الرمز المرجعي!'),
                ]),

            // قسم الرصيد والمعلومات المالية
            ComponentsSection::make('الرصيد والمعلومات المالية')
                ->columns(1)
                ->schema([
                    TextInput::make('balance')
                        ->label('الرصيد الحالي (ر.س)')
                        ->size(TextSize::Large)
                        ->fontFamily(FontFamily::Mono)
                        ->weight(FontWeight::Bold)
                        ->numeric(decimalPlaces: 2)
                        ->suffix('ILS')
                        ->color(fn (float $state): string => match (true) {
                            $state >= 1000 => 'success',
                            $state > 0 => 'info',
                            $state === 0.0 => 'gray',
                            default => 'danger',
                        })
                        ->disabled(),

                    TextInput::make('created_at')
                        ->label('تاريخ إنشاء السجل')
                        ->dateTime()
                        ->size(TextSize::Small)
                        ->color('gray')
                        ->disabled(),
                ]),
        ];
    }
}
