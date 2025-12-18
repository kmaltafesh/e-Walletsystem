<?php

namespace App\Filament\Resources\PaymentResource\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
        ]);
    }
}
