<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Filament\Resources\WalletResource\WalletResource;
use App\Filament\Resources\WalletResource\Schemas\WalletForm;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Gate;

class EditWallet extends EditRecord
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
     * يمكن إضافة أي منطق بعد حفظ التعديلات هنا
     */
    protected function afterSave(): void
    {
        $this->notify('success', 'تم تعديل المحفظة بنجاح!');
    }
//      protected function authorizeAccess(): void { 
//    abort_unless(Gate::allows('edit', WalletResource::getModel()), 403); } 
}
