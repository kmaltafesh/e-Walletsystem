<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FAQRCode\Google2FA;
use UnitEnum;

class TwoFactorSettings extends Page
{
    protected string $view = 'filament.pages.two-factor-settings';

    protected static ?string $navigationLabel = 'Two-Factor Authentication';
    protected static ?string $slug = 'two-factor-settings';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';
    protected static string|UnitEnum|null $navigationGroup = 'إعدادات الحساب';

    public $user;
    public $secret;
    public $qrCodeUrl;
    public $recoveryCodes = [];

    public function mount()
    {
        $this->user = Auth::user();

        if (!class_exists(Google2FA::class)) {
            return; // تجنب الأخطاء في حال عدم التثبيت
        }

        $google2fa = app(Google2FA::class);

        // إذا لم يكن لدى المستخدم 2FA → أنشئ مفتاحاً جديداً وQR Code
        if (!$this->user->two_factor_secret) {

            $this->secret = $google2fa->generateSecretKey();

            $this->qrCodeUrl = $google2fa->getQRCodeInline(
                config('app.name'),
                $this->user->email,
                $this->secret
            );

            // أكواد مؤقتة للعرض قبل التفعيل
            $this->recoveryCodes = $this->generateRecoveryCodes();
        } else {

            // إذا كانت 2FA مفعّلة → فك التشفير
            $this->secret = decrypt($this->user->two_factor_secret);

            $this->recoveryCodes = $this->user->two_factor_recovery_codes
                ? json_decode(decrypt($this->user->two_factor_recovery_codes), true)
                : [];
        }
    }

    // -----------------------
    // توليد أكواد الاسترداد
    // -----------------------
    private function generateRecoveryCodes(): array
    {
        $codes = [];

        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4)));
        }

        return $codes;
    }

    // -----------------------
    // تفعيل المصادقة الثنائية
    // -----------------------
    public function enable2FA()
    {
        $codes = $this->generateRecoveryCodes();

        $this->user->forceFill([
            'two_factor_secret' => encrypt($this->secret),
            'two_factor_recovery_codes' => encrypt(json_encode($codes)),
            'two_factor_confirmed_at' => now(),
        ])->save();

        session()->put('2fa_passed', true);
        session()->put('2fa_passed_at', now());

        session()->flash('success', 'تم تفعيل المصادقة الثنائية بنجاح.');

        return redirect('/admin');
    }

    // -----------------------
    // تعطيل المصادقة الثنائية
    // -----------------------
    public function disable2FA()
    {
        $this->user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        session()->flash('success', 'تم تعطيل المصادقة الثنائية.');

        return redirect(static::getUrl());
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

}
