<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FAQRCode\Google2FA;

class CustomerTwoFactor extends Component
{
    public $user;
    public $secret;
    public $qrCodeUrl;
    public $recoveryCodes = [];
    
    public function mount()
    {
        $this->user = Auth::user();
        
        if (!$this->user->two_factor_secret) {
            $google2fa = app(Google2FA::class);
            $this->secret = $google2fa->generateSecretKey();
            $this->qrCodeUrl = $google2fa->getQRCodeInline(
                config('app.name'),
                $this->user->email,
                $this->secret
            );

            // أكواد مؤقتة للعرض قبل التفعيل
            $this->recoveryCodes = $this->generateRecoveryCodes();
        } else {
            $this->recoveryCodes = $this->user->two_factor_recovery_codes
                ? json_decode(decrypt($this->user->two_factor_recovery_codes), true)
                : [];
        }
    }

    private function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4)));
        }
        return $codes;
    }

    public function enable2FA()
    {
        $codes = $this->generateRecoveryCodes();
        $this->user->update([
            'two_factor_secret' => encrypt($this->secret),
            'two_factor_recovery_codes' => encrypt(json_encode($codes)),
            'two_factor_confirmed_at' => now(),
        ]);

        $this->recoveryCodes = $codes;
        session()->flash('success', 'تم تفعيل المصادقة الثنائية بنجاح.');
    }

    public function disable2FA()
    {
        $this->user->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);

        $this->qrCodeUrl = null;
        $this->recoveryCodes = [];
        session()->flash('success', 'تم تعطيل المصادقة الثنائية.');
    }

    public function regenerateRecoveryCodes()
    {
        $codes = $this->generateRecoveryCodes();
        $this->user->update([
            'two_factor_recovery_codes' => encrypt(json_encode($codes)),
        ]);
        $this->recoveryCodes = $codes;
        session()->flash('success', 'تم إنشاء أكواد جديدة بنجاح.');
    }

public function render()
{
    return view('livewire.customer.customer-two-factor', [
        'user' => $this->user,
        'qrCodeUrl' => $this->qrCodeUrl,
        'recoveryCodes' => $this->recoveryCodes,
    ]);
}

}
