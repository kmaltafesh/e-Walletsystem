<?php
namespace App\Filament\Resources\UserResource\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section as ComponentsSection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Builder;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                ComponentsSection::make('بيانات الحساب والصلاحيات')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('الاسم')
                            ->required(),

                        TextInput::make('email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),

                        TextInput::make('phone')
                            ->label('رقم الهاتف')
                            ->tel()
                            ->required(),

                        DateTimePicker::make('email_verified_at')
                            ->label('تاريخ تأكيد البريد'),

                        TextInput::make('password')
                            ->label('كلمة المرور')
                            ->password()
                            ->required(fn($context) => $context === 'create')
                            ->dehydrateStateUsing(fn($state) => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn($state) => filled($state)) // أهم سطر!
                            ->helperText('اترك الحقل فارغًا إذا لم ترغب بتغيير كلمة المرور عند التعديل'),

                        Select::make('roles')
                            ->label('الدور')
                            ->multiple()
                            ->relationship('roles', 'name')
                            ->preload()
                            ->searchable()
                            ->columnSpanFull()
                            ->saveRelationshipsUsing(function ($component, $state, $record) {
                                $record->syncRoles($state); // أهم سطر
                            }),

                        Textarea::make('two_factor_secret')
                            ->columnSpanFull()
                            ->hidden(fn($context) => $context === 'create'),

                        Textarea::make('two_factor_recovery_codes')
                            ->columnSpanFull()
                            ->hidden(fn($context) => $context === 'create'),

                        DateTimePicker::make('two_factor_confirmed_at')
                            ->columnSpanFull()
                            ->hidden(fn($context) => $context === 'create'),
                    ]),
            ]);
    }
}
