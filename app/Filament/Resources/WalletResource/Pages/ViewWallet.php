<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Filament\Resources\WalletResource\WalletResource;
use App\Filament\Resources\WalletResource\Schemas\WalletInfolist;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms\Components\Section as ComponentsSection;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Gate;

class ViewWallet extends ViewRecord
{
    // ربط الصفحة بالـ Resource الخاص بالمحفظة
    protected static string $resource = WalletResource::class;

    /**
     * استدعاء الـ schema لعرض البيانات فقط
     */
    protected function getFormSchema(): array
    {
        return WalletInfolist::configure();
    }

    /**
     * يمكن إضافة أي منطق إضافي بعد عرض البيانات هنا
     */
    protected function afterView(): void
    {
        // على سبيل المثال: تسجيل دخول أو تتبع المشاهدة
    }
//      protected function authorizeAccess(): void { 
//    abort_unless(Gate::allows('view', WalletResource::getModel()), 403); } 
}
