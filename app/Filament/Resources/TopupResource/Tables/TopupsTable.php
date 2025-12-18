<?php

namespace App\Filament\Resources\TopupResource\Tables;
use Filament\Tables\Table;

class TopupsTable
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