<?php

namespace App\Filament\Resources\Audits\Pages;

use App\Filament\Resources\Audits\AuditResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\KeyValue; // استدعاء مكون KeyValue
use Filament\Schemas\Components\Section;

class ViewAudit extends ViewRecord
{
    protected static string $resource = AuditResource::class;

    protected function getHeaderActions(): array
    {
        return []; // Read-only
    }

    protected function getFormSchema(): array
{
    // ✨ أبسط Schema ممكنة لاختبار عمل الصفحة
    return [
        \Filament\Forms\Components\TextInput::make('id')->disabled(),
    ];
}
}