<?php

namespace App\Filament\Resources\RechargePointsResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class RechargePointsTable
{
    /**
     * يقوم بتكوين الجدول المشترك الخاص بنقاط الشحن (Recharge Points).
     *
     * @param Table $table
     * @return Table
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('name')->label('اسم نقطة الشحن')->searchable()->sortable(),
                TextColumn::make('code')->label('الرمز')->searchable(),
                TextColumn::make('location')->label('الموقع')->searchable(),
                TextColumn::make('balance')->label('الرصيد')->sortable()->numeric(),
                TextColumn::make('created_at')->label('تاريخ الإنشاء')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}
