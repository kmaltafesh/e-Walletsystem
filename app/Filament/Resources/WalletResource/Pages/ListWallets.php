<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Filament\Resources\WalletResource\WalletResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Gate;

class ListWallets extends ListRecords
{
    // ربط الصفحة بمورد المحفظة
    protected static string $resource = WalletResource::class;

    /**
     * تعريف الإجراءات (Actions) في رأس الصفحة.
     * هنا نضيف زر "إنشاء محفظة جديدة".
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('إنشاء محفظة'),
        ];
    }
//     protected function authorizeAccess(): void { 
//    abort_unless(Gate::allows('viewny', WalletResource::getModel()), 403); } 
}