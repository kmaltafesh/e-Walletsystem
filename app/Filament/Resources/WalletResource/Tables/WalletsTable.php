<?php

namespace App\Filament\Resources\WalletResource\Tables;

use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class WalletsTable
{
    /**
     * يقوم بتكوين الجدول المشترك الخاص بالمدفوعات (Payments).
     *
     * @param Table $table
     * @return Table
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. عرض اسم المستخدم الذي قام بالدفع
                TextColumn::make('user.name')
                    ->label('الدافع')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user'),

                // 2. عرض الفاتورة المدفوعة
                TextColumn::make('bill.name')
                    ->label('الفاتورة')
                    ->searchable()
                    ->sortable(),

                // 3. المبلغ المدفوع
                TextColumn::make('amount')
                    ->label('المبلغ')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' ILS')
                    ->sortable(),

                // 4. حالة الدفع
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                     ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success', // أخضر
                        'failed' => 'danger',    // أحمر
                        'initiated' => 'info',    // أزرق
                        default => 'gray',       // رمادي
                    })
                    ->sortable(),

                // 5. الرقم المرجعي الخارجي (من مزود الخدمة)
                TextColumn::make('external_reference')
                    ->label('المرجع الخارجي')
                    ->placeholder('غير متاح')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // 6. تاريخ الدفع
                TextColumn::make('created_at')
                    ->label('تاريخ العملية')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                // تصفية حسب حالة الدفع
                SelectFilter::make('status')
                    ->label('حالة الدفع')
                    ->options([
                        'completed' => 'مكتملة',
                        'failed' => 'فاشلة',
                        'initiated' => 'مُبدأة',
                    ]),

                // تصفية حسب الفاتورة
                SelectFilter::make('bill_id')
                    ->label('الفاتورة')
                    ->relationship('bill', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                // هنا يمكن إضافة إجراءات خاصة بالمدفوعات مثل إعادة المحاولة (Retry) أو العرض (View)
            ])
            ->bulkActions([
                // لا يوجد عادة إجراءات جماعية على سجلات الدفع
            ])
            ->defaultSort('created_at', 'desc');
    }
}