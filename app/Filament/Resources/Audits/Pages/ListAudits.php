<?php

namespace App\Filament\Resources\Audits\Pages;

use App\Filament\Resources\Audits\AuditResource;
use Filament\Resources\Pages\ListRecords;

class ListAudits extends ListRecords
{
    protected static string $resource = AuditResource::class;

    // Read-only → لا حاجة لأي Create أو Edit
    protected function getHeaderActions(): array
    {
        return [];
    }
}
