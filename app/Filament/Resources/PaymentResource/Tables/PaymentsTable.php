<?php

namespace App\Filament\Resources\PaymentResource\Tables;

use App\Filament\Resources\PaymentResource\PaymentResource;
use App\Models\Payment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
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
            ->model(Payment::class) // تحديد النموذج لاستخدامه عند استدعاء configure بشكل منفصل
            ->columns([
                TextColumn::make('wallet.user.name')
                    ->label('المستخدم')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('amount')
                    ->label('المبلغ')
                    ->numeric(decimalPlaces: 2)
                    ->suffix('ILS')
                    ->sortable(),
                
                TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'deposit' => 'success',
                        'withdrawal' => 'danger',
                        'transfer' => 'warning',
                        default => 'gray',
                    }),
                
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge(),

                TextColumn::make('payment_date')
                    ->label('التاريخ')
                    ->dateTime(),

                TextColumn::make('reference_id')
                    ->label('المرجع')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('تصفية حسب النوع')
                    ->options([
                        'deposit' => 'إيداع',
                        'withdrawal' => 'سحب',
                        'transfer' => 'تحويل',
                    ]),
                
                SelectFilter::make('status')
                    ->label('تصفية حسب الحالة')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'completed' => 'مكتملة',
                        'failed' => 'فاشلة',
                    ]),
            ])
            ->defaultSort('payment_date', 'desc'); // الترتيب الافتراضي
    }
}