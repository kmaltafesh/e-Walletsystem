<?php

namespace App\Filament\Resources\Bills\Pages;

use App\Filament\Resources\Bills\BillResource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\ViewRecord;

class ViewBill extends ViewRecord
{
    protected static string $resource = BillResource::class;

    protected function getFormSchema(): array
    {
        return [
            TextInput::make('user.name')->label('المستخدم')->disabled(),
            TextInput::make('name')->label('وصف الفاتورة')->disabled(),
            TextInput::make('reference_code')->label('الرمز المرجعي')->disabled(),
            TextInput::make('amount')->label('المبلغ')->prefix('SAR')->disabled(),
            Select::make('category')->label('التصنيف')->options([
                'Utility' => 'خدمات عامة',
                'Communication' => 'اتصالات',
                'Education' => 'تعليم',
                'General' => 'عام',
            ])->disabled(),
            Toggle::make('is_paid')->label('مدفوعة؟')->disabled(),
            TextInput::make('created_at')->label('تاريخ الإنشاء')->disabled(),
        ];
    }
}
