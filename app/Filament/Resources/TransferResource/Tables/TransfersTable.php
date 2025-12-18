<?php

namespace App\Filament\Resources\TransferResource\Tables;
use Filament\Tables\Table;

class TransfersTable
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