<?php

namespace App\Filament\Resources\TopupResource\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class TopupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
        ]);
    }
}
