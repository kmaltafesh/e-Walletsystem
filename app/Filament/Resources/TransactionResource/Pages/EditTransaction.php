<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource\TransactionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTransaction extends EditRecord
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // زر حذف عملية الدفع من صفحة التعديل
            DeleteAction::make(),
        ];
    }

    /**
     * تحديد عنوان الصفحة
     */
    public function getTitle(): string
    {
        return 'تعديل عملية دفع';
    }
}