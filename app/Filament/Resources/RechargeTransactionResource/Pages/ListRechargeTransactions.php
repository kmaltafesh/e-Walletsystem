<?php

namespace App\Filament\Resources\RechargeTransactionResource\Pages;

use App\Filament\Resources\RechargeTransactionResource\RechargeTransactionResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListRechargeTransactions extends ListRecords
{
    protected static string $resource = RechargeTransactionResource::class;
   protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
