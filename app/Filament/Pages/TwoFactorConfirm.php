<?php

namespace App\Filament\Pages;

use Closure;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorConfirm extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $slug = 'two-factor-confirm';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $title = 'تأكيد المصادقة الثنائية';
protected static string $view = 'filament.pages.two-factor-confirm';

    public $user;
    public ?string $code = null;

    protected static function shouldSkipAuthorization(): bool
    {
        return true;
    }

    public function mount(): void
    {
        $this->user = Auth::user();

        if (!$this->user) {
            redirect()->to('/login');
            return;
        }

        $passed = session()->get('2fa_passed');
        $passedAt = session()->get('2fa_passed_at');

        $secretExists = !empty($this->user->two_factor_secret);
        $recentPass = $passed && $passedAt && now()->diffInMinutes($passedAt) < 30;

        if (!$secretExists || $recentPass) {
            redirect('/admin');
            return;
        }

        // تهيئة النموذج
        $this->form->fill(['code' => $this->code]);
    }

    /**
     * 📝 تعريف قواعد التحقق (Validation Rules)
     */
    protected function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:20',
                function (string $attribute, $value, Closure $fail) {
                    $normalizedCode = $this->normalizeCode($value);
                    
                    if (!$this->isCodeValid($normalizedCode, false)) {
                        $fail('الرمز الذي أدخلته غير صالح. يرجى التحقق من رمز 2FA أو كود الاسترداد.');
                    }
                },
            ],
        ];
    }

    /**
     * 📝 تعريف حقل النموذج (Form Schema)
     */
    protected function getFormSchema(): array
    {
        return [
            TextInput::make('code')
                ->label('رمز المصادقة (OTP) أو كود الاسترداد')
                ->required()
                ->maxLength(20)
                ->placeholder('أدخل رمز 2FA (ستة أرقام) أو Recovery Code')
                ->helperText('يمكنك إدخال الرمز من تطبيق المصادقة أو استخدام أحد أكواد الاسترداد')
                ->extraInputAttributes([
                    'inputmode' => 'numeric',
                    'autocomplete' => 'one-time-code',
                    'pattern' => '[0-9A-Za-z]*'
                ])
                ->autofocus(),
        ];
    }

    /**
     * 🔧 تطبيع الرمز (إزالة المسافات والرموز)
     */
    protected function normalizeCode(string $code): string
    {
        return strtoupper(trim(preg_replace('/[^A-Z0-9]/', '', $code)));
    }

    /**
     * 🔎 دالة التحقق من صحة الرمز
     * @param string $code الرمز المدخل (منظف مسبقاً)
     * @param bool $consumeRecoveryCode هل يجب استهلاك كود الاسترداد؟
     */
    protected function isCodeValid(string $code, bool $consumeRecoveryCode = false): bool
    {
        try {
            $google2fa = app(Google2FA::class);
            $secret = decrypt($this->user->two_factor_secret);

            // 1️⃣ التحقق من TOTP (6 أرقام)
            if (preg_match('/^[0-9]{6}$/', $code)) {
                // استخدام نافذة زمنية أوسع (±1 فترة = 60 ثانية)
                if ($google2fa->verifyKey($secret, $code, 1)) {
                    return true;
                }
            }

            // 2️⃣ التحقق من Recovery Codes
            $recoveryCodes = json_decode(decrypt($this->user->two_factor_recovery_codes), true) ?? [];
            
            if (empty($recoveryCodes)) {
                return false;
            }

            $normalizedCodes = array_map(fn($c) => strtoupper(trim($c)), $recoveryCodes);

            if (in_array($code, $normalizedCodes, true)) {
                if ($consumeRecoveryCode) {
                    // استهلاك الكود (حذفه من القائمة)
                    $newCodes = array_values(
                        array_filter($recoveryCodes, fn($x) => strtoupper(trim($x)) !== $code)
                    );
                    
                    $this->user->update([
                        'two_factor_recovery_codes' => encrypt(json_encode($newCodes)),
                    ]);

                    // تنبيه المستخدم بعدد الأكواد المتبقية
                    $remaining = count($newCodes);
                    if ($remaining <= 2) {
                        Notification::make()
                            ->warning()
                            ->title('تحذير: أكواد الاسترداد')
                            ->body("تبقى لديك {$remaining} كود استرداد فقط. يُنصح بإنشاء أكواد جديدة.")
                            ->persistent()
                            ->send();
                    }
                }
                return true;
            }

            return false;

        } catch (\Exception $e) {
            // تسجيل الخطأ للمطورين
            logger()->error('Two-Factor verification error', [
                'user_id' => $this->user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * ✅ تأكيد الدخول
     */
    public function confirm()
    {
        try {
            // 1. التحقق من صحة البيانات
            $this->validate();

            // 2. تطبيع الرمز
            $code = $this->normalizeCode($this->code);

            // 3. التحقق النهائي مع استهلاك كود الاسترداد
            if ($this->isCodeValid($code, true)) {
                return $this->successAuth();
            }

            // 4. في حال فشل غير متوقع
            Notification::make()
                ->title('رمز غير صالح')
                ->body('تعذر التحقق من الرمز. يرجى المحاولة مرة أخرى.')
                ->danger()
                ->send();

        } catch (ValidationException $e) {
            // إعادة رمي استثناء التحقق لعرض الأخطاء
            throw $e;
        } catch (\Exception $e) {
            logger()->error('Two-Factor confirmation error', [
                'user_id' => $this->user->id,
                'error' => $e->getMessage()
            ]);

            Notification::make()
                ->title('خطأ')
                ->body('حدث خطأ أثناء التحقق. يرجى المحاولة مرة أخرى.')
                ->danger()
                ->send();
        }
    }

    /**
     * 🎉 معالجة نجاح المصادقة
     */
    private function successAuth()
    {
        // تسجيل الجلسة
        session()->put('2fa_passed', true);
        session()->put('2fa_passed_at', now());

        // تسجيل نشاط المستخدم (اختياري - احذف إذا لم تستخدم activity log)
        if (function_exists('activity')) {
            activity()
                ->causedBy($this->user)
                ->log('Two-factor authentication successful');
        }

        Notification::make()
            ->title('تم التأكيد بنجاح')
            ->body('تم تسجيل الدخول بنجاح.')
            ->success()
            ->send();

        return redirect('/admin');
    }

    /**
     * 🔄 إعادة إرسال الرمز (اختياري)
     */
    public function resendCode(): void
    {
        Notification::make()
            ->title('معلومة')
            ->body('يرجى استخدام تطبيق المصادقة الخاص بك للحصول على رمز جديد.')
            ->info()
            ->send();
    }
}