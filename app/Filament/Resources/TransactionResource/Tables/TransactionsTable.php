<?php

namespace App\Filament\Resources\TransactionResource\Tables;
use Filament\Tables\Table;

class TransactionsTable
{
    /**
     * يقوم بتكوين الجدول المشترك الخاص بالمدفوعات (Payments).
     *
     * @param Table $table
     * @return Table
     */
    public static function configure(Table $table): Table
    {
        return $table;
    }
}