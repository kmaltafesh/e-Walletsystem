<?php

namespace App\Filament\Resources\RechargePointsResource\Pages;

use App\Filament\Resources\RechargePointsResource\RechargePointsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRechargePoints extends ListRecords
{
    protected static string $resource = RechargePointsResource::class;
        protected function getHeaderActions(): array
{
    return [
        CreateAction::make(),
    ];
}

}
