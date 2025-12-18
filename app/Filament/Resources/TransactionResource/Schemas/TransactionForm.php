<?php

namespace App\Filament\Resources\TransactionResource\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
        ]);
    }
}
