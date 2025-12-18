<?php

namespace App\Filament\Resources\PaymentResource\Pages;

use App\Filament\Resources\PaymentResource\PaymentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPayment extends EditRecord
{
    protected static string $resource = PaymentResource::class;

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