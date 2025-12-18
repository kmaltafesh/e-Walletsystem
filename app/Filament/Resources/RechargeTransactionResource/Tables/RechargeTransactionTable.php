<?php

namespace App\Filament\Resources\RechargeTransactionResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class RechargeTransactionTable
{
    /**
     * يقوم بتكوين الجدول المشترك الخاص بنقاط الشحن (Recharge Points).
     *
     * @param Table $table
     * @return Table
     */
    public static function configure(Table $table): Table
    {
        return $table;
    }
}
