<?php

namespace App\Filament\Resources\PaymentResource\Pages;

use App\Filament\Resources\PaymentResource\PaymentResource;
use Filament\Actions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // زر إنشاء عملية دفع جديدة
            CreateAction::make()
                ->label('إنشاء عملية دفع جديدة'),
        ];
    }

    /**
     * تحديد عنوان الصفحة
     */
public function getTitle(): string
{
    return 'إدارة المدفوعات والعمليات المالية';
}

}
