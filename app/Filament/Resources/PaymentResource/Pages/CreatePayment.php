<?php

namespace App\Filament\Resources\PaymentResource\Pages;

use App\Filament\Resources\PaymentResource\PaymentResource;
use App\Models\Wallet;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;
      public function getTitle(): string
    {
        return 'إضافة عملية دفع جديدة';
    }
   protected function mutateFormDataBeforeCreate(array $data): array
    {
        $wallet = Wallet::findOrFail($data['wallet_id']);

        $data['user_id'] = $wallet->user_id;

        return $data;
    }
}
