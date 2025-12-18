<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'name'     => $this->name,
            'email'    => $this->email,
            'phone'    => $this->phone,
            
            // دالة توليد الأحرف الأولى من الاسم
            'initials' => $this->initials(),

            // محفظة المستخدم (null-safe)
            'wallet'   => $this->whenLoaded('wallet', function () {
                return new WalletResource($this->wallet);
            }),

            // الأدوار (Spatie Roles)
            'roles'    => $this->when(
                method_exists($this, 'getRoleNames'),
                fn() => $this->getRoleNames()
            ),
        ];
    }
}
