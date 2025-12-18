<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WalletResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'balance' => (float) $this->balance, // تحويل لرقم
            'currency' => $this->currency,
            'formatted_balance' => number_format($this->balance, 2) . ' ' . $this->currency,
            'status' => $this->status,
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}