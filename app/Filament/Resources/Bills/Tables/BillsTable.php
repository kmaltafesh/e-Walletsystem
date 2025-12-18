<?php

namespace App\Filament\Resources\Bills\Tables;

use App\Filament\Resources\Bills\BillResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action; // استخدم هذا بدل ViewAction
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class BillsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable()->label('رقم الفاتورة'),

                TextColumn::make('user.name')
                    ->label('المستخدم')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('الوصف')
                    ->searchable(),

                TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('ILS')
                    ->sortable(),

                TextColumn::make('category')
                    ->label('التصنيف')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Utility' => 'gray',
                        'Communication' => 'warning',
                        'Education' => 'success',
                        'General' => 'primary',
                        default => 'gray',
                    }),

                IconColumn::make('is_paid')
                    ->label('مدفوعة؟')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_paid')
                    ->label('حالة الدفع')
                    ->options([
                        true => 'مدفوعة',
                        false => 'غير مدفوعة',
                    ]),
            ])
            ->recordActions([
                Action::make('view') // بديل ViewAction
                    ->label('عرض')
               ->url(fn ($record) => BillResource::getUrl('view', ['record' => $record])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
