<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource\TransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransactions extends ListRecords
{
    protected static string $resource = TransactionResource::class;

    // تم إزالة زر الإنشاء لعدم السماح بإنشاء سجلات المعاملات يدوياً
    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}