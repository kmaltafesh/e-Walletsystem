<?php

namespace App\Filament\Resources\PermissionResource\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')->label('اسم الصلاحية')->required()->maxLength(255),
            TextInput::make('guard_name')->label('Guard')->default('web')->required(),
        ]);
    }
}
