<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'amount' => (float) $this->amount,
            'type' => $this->type, // debit/credit
            'status' => $this->status,
            'description' => $this->description ?? $this->notes, // حسب المسمى في جدولك
            'balance_after' => (float) $this->balance_after,
            'date' => $this->created_at->toIso8601String(),
            'human_date' => $this->created_at->diffForHumans(),
            
            // تفاصيل الطرف الآخر في المعاملة (إذا كان تحويلاً)
            'reference_type' => class_basename($this->reference_type),
        ];
    }
}