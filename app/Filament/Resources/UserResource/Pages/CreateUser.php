<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

protected function afterCreate(): void
{
    $roles = $this->form->getState()['roles'] ?? [];

    // مزامنة الأدوار فقط إذا اختار المستخدم أي دور
    if (!empty($roles)) {
        $this->record->syncRoles($roles);
    }
}


}