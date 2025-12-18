<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Filament\Resources\WalletResource\WalletResource;
use App\Filament\Resources\WalletResource\Schemas\WalletForm;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Gate;

class CreateWallet extends CreateRecord
{
    // ربط الصفحة بالـ Resource الخاص بالمحفظة
    protected static string $resource = WalletResource::class;

    /**
     * استخدام الـ schema المعرّفة مسبقًا في WalletForm
     */
    protected function getFormSchema(): array
    {
        return WalletForm::schema();
    }

    /**
     * يمكن إضافة أي منطق بعد الحفظ هنا
     */
    protected function afterCreate(): void
{
    Notification::make()
        ->title('تم إنشاء المحفظة بنجاح!')
        ->success() // أو danger, warning, info حسب الحالة
        ->send();
}
//  protected function authorizeAccess(): void { 
//    abort_unless(Gate::allows('create', WalletResource::getModel()), 403); } 
}
