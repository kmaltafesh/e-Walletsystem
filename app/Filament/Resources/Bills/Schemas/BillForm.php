<?php

namespace App\Filament\Resources\Bills\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;

class BillForm
{
   public static function form(Form $form): Form
    {
return $form->schema([
            Select::make('user_id')
                ->relationship('user', 'name') // ربط بالـ User
                ->label('المستخدم')
                ->required(),

            TextInput::make('name')
                ->label('وصف الفاتورة')
                ->required()
                ->maxLength(255),

            Select::make('category')
                ->label('التصنيف')
                ->options([
                    'Utility' => 'خدمات عامة',
                    'Communication' => 'اتصالات',
                    'Education' => 'تعليم',
                    'General' => 'عام',
                ])
                ->default('General')
                ->required(),

            TextInput::make('reference_code')
                ->label('الرمز المرجعي')
                ->default(fn () => 'REF-' . strtoupper(uniqid()))
                ->disabled()
                ->required(),

            TextInput::make('amount')
                ->label('المبلغ')
                ->numeric()
                ->prefix('ILS')
                ->required(),

            Toggle::make('is_paid')
                ->label('مدفوعة؟')
                ->default(false)
                // ->disabled(),
        ]);
    }
}
