<?php

namespace App\Filament\Resources\RechargeTransactionResource\Pages;

use App\Filament\Resources\RechargeTransactionResource\RechargeTransactionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRechargeTransaction extends EditRecord
{
    protected static string $resource = RechargeTransactionResource::class;
   
}
