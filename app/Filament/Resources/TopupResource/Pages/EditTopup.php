<?php

namespace App\Filament\Resources\TopupResource\Pages;

use App\Filament\Resources\TopupResource\TopupResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Gate;

class EditTopup extends EditRecord
{
    protected static string $resource = TopupResource::class;

   protected function mutateFormDataBeforeFill(array $data): array
{
    // لا يمكن تعديل حالة أو قيمة الشحن من صفحة التعديل
    $this->record->status_is_locked = true;

    return $data;
}

protected function getFormSchema(): array
{
    return [
        ...parent::getFormSchema(),

        // اجعل الحقول غير قابلة للتعديل
        Select::make('status')
            ->label('الحالة')
            ->disabled()
            ->dehydrated(false),

        TextInput::make('amount')
            ->label('المبلغ')
            ->disabled()
            ->dehydrated(false),

        Select::make('wallet_id')
            ->label('المحفظة')
            ->disabled()
            ->dehydrated(false),
    ];
}

}
