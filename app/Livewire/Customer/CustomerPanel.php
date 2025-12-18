<?php

namespace App\Livewire\Customer;

use App\Services\AiFinancialChat;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\AiFinancialService;

class CustomerPanel extends Component
{
    public $user;
    public $secret;
    public $qrCodeUrl;
    public $recoveryCodes = [];
    public $verificationCode;
    public $showRecoveryCodes = false;
    public $filterType = 'all';


public $aiAnalysis;
public $chatMessage;
public $chatHistory = [];

public function sendChat()
{
    $service = app(AiFinancialChat::class);

    $reply = $service->chat($this->user, $this->chatMessage);

    $this->chatHistory[] = [
        'user' => $this->chatMessage,
        'ai' => $reply,
    ];

    $this->chatMessage = '';
}
public function runFinancialAi()
{
    $service = app(AiFinancialService::class);

    $this->aiAnalysis = $service->analyzeUserFinancialStatus($this->user);

    if (!$this->aiAnalysis) {
        session()->flash('error', 'فشل تحليل البيانات المالية');
    }
}

    // قواعد التحقق
    protected $rules = [
        'verificationCode' => 'required|digits:6',
    ];

    protected $messages = [
        'verificationCode.required' => 'يرجى إدخال رمز التحقق.',
        'verificationCode.digits' => 'رمز التحقق يجب أن يكون 6 أرقام.',
    ];

    /**
     * تهيئة المكون
     */
    public function mount(): void
    {
        $this->user = Auth::user();
        $this->authorizeUser();
        $this->initializeTwoFactorState();
    }

    /**
     * التحقق من صلاحية المستخدم
     */
    private function authorizeUser(): void
    {
        if (!$this->user || in_array($this->user->role ?? null, ['admin', 'agent'])) {
            abort(403, 'هذه الصفحة مخصصة للعملاء فقط.');
        }
    }

    /**
     * تهيئة حالة المصادقة الثنائية
     */
    private function initializeTwoFactorState(): void
    {
        if ($this->user->two_factor_secret) {
            $this->loadExistingRecoveryCodes();
        }
    }

    /**
     * بدء إعداد المصادقة الثنائية
     */
    public function startSetup2FA(): void
    {
        try {
            $google2fa = app(Google2FA::class);
            $this->secret = $google2fa->generateSecretKey();
            
            $qrCodeUrl = $google2fa->getQRCodeUrl(
                config('app.name', 'التطبيق'),
                $this->user->email,
                $this->secret
            );

            $this->qrCodeUrl = $this->generateQrCode($qrCodeUrl);
            
        } catch (\Exception $e) {
            $this->logError('Failed to initialize 2FA', $e);
            session()->flash('error', 'حدث خطأ أثناء إعداد المصادقة الثنائية.');
        }
    }

    /**
     * توليد QR Code
     */
    private function generateQrCode(string $url): string
    {
        try {
            $renderer = new ImageRenderer(
                new RendererStyle(250, 4),
                new SvgImageBackEnd()
            );
            
            $writer = new Writer($renderer);
            $qrCode = $writer->writeString($url);
            
            return 'data:image/svg+xml;base64,' . base64_encode($qrCode);
            
        } catch (\Exception $e) {
            $this->logError('Failed to generate QR code', $e);
            return '';
        }
    }

    /**
     * تحميل أكواد الاسترداد الموجودة
     */
    private function loadExistingRecoveryCodes(): void
    {
        try {
            if ($this->user->two_factor_recovery_codes) {
                $decrypted = decrypt($this->user->two_factor_recovery_codes);
                $this->recoveryCodes = json_decode($decrypted, true) ?? [];
            }
        } catch (\Exception $e) {
            $this->logError('Failed to decrypt recovery codes', $e);
            $this->recoveryCodes = [];
        }
    }

    /**
     * توليد أكواد استرداد جديدة
     */
    private function generateRecoveryCodes(): array
    {
        return array_map(
            fn() => strtoupper(bin2hex(random_bytes(4))),
            range(1, 8)
        );
    }

    /**
     * تفعيل المصادقة الثنائية
     */
    public function enable2FA(): void
    {
        if (!$this->secret) {
            session()->flash('error', 'يرجى إعداد المصادقة الثنائية أولاً.');
            return;
        }

        $this->validate();

        try {
            DB::beginTransaction();
            
            $google2fa = app(Google2FA::class);
            $valid = $google2fa->verifyKey($this->secret, $this->verificationCode);

            if (!$valid) {
                $this->addError('verificationCode', 'رمز التحقق غير صحيح.');
                return;
            }

            $codes = $this->generateRecoveryCodes();
            
            $this->user->update([
                'two_factor_secret' => encrypt($this->secret),
                'two_factor_recovery_codes' => encrypt(json_encode($codes)),
                'two_factor_confirmed_at' => now(),
            ]);

            DB::commit();

            $this->resetTwoFactorSetup($codes);
            
            session()->flash('success', '🎉 تم تفعيل المصادقة الثنائية بنجاح!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->logError('Failed to enable 2FA', $e);
            $this->addError('verificationCode', 'حدث خطأ أثناء تفعيل المصادقة الثنائية.');
        }
    }

    /**
     * إعادة تعيين إعدادات المصادقة الثنائية بعد التفعيل
     */
    private function resetTwoFactorSetup(array $codes): void
    {
        $this->recoveryCodes = $codes;
        $this->showRecoveryCodes = true;
        $this->verificationCode = null;
        $this->qrCodeUrl = null;
        $this->secret = null;
        $this->user->refresh();
    }

    /**
     * تعطيل المصادقة الثنائية
     */
    public function disable2FA(): void
    {
        if (!$this->user->two_factor_secret) {
            session()->flash('error', 'المصادقة الثنائية غير مفعلة.');
            return;
        }

        try {
            DB::beginTransaction();
            
            $this->user->update([
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ]);

            DB::commit();

            $this->recoveryCodes = [];
            $this->showRecoveryCodes = false;
            $this->user->refresh();

            session()->flash('success', 'تم تعطيل المصادقة الثنائية بنجاح.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->logError('Failed to disable 2FA', $e);
            session()->flash('error', 'حدث خطأ أثناء تعطيل المصادقة الثنائية.');
        }
    }

    /**
     * إعادة إنشاء أكواد الاسترداد
     */
    public function regenerateRecoveryCodes(): void
    {
        if (!$this->user->two_factor_secret) {
            session()->flash('error', 'يجب تفعيل المصادقة الثنائية أولاً.');
            return;
        }

        try {
            $codes = $this->generateRecoveryCodes();
            
            $this->user->update([
                'two_factor_recovery_codes' => encrypt(json_encode($codes)),
            ]);

            $this->recoveryCodes = $codes;
            $this->showRecoveryCodes = true;

            session()->flash('success', '✓ تم إنشاء أكواد استرداد جديدة بنجاح.');
            
        } catch (\Exception $e) {
            $this->logError('Failed to regenerate recovery codes', $e);
            session()->flash('error', 'حدث خطأ أثناء إنشاء الأكواد الجديدة.');
        }
    }

    /**
     * تبديل عرض أكواد الاسترداد
     */
    public function toggleRecoveryCodes(): void
    {
        $this->showRecoveryCodes = !$this->showRecoveryCodes;
    }

    /**
     * تعيين نوع الفلتر
     */
    public function setFilter(string $type): void
    {
        $this->filterType = $type;
    }

    /**
     * تحديث رصيد المحفظة
     */
    public function refreshWallet(): void
    {
        $this->user->refresh();
        $this->dispatch('walletUpdated');
    }

    /**
     * تسجيل الأخطاء
     */
    private function logError(string $message, \Exception $e): void
    {
        Log::error($message, [
            'user_id' => $this->user->id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }

    /**
     * الحصول على المعاملات المفلترة
     */
    private function getFilteredTransactions()
    {
        return $this->user->transactions()
            ->with([
                'reference' => function (MorphTo $morphTo) {
                    $morphTo->morphWith([
                        \App\Models\Payment::class => ['bill'],
                        \App\Models\Transfer::class => ['senderWallet.user', 'receiverWallet.user'],
                    ]);
                },
            ])
            ->when($this->filterType === 'bill', fn($q) => $q->where('type', 'bill_payment'))
            ->when($this->filterType === 'transfer', fn($q) => $q->where('type', 'transfer'))
            ->latest()
            ->limit(20)
            ->get();
    }

    /**
     * عرض الصفحة
     */
    public function render()
    {
        $user = $this->user->fresh();

        return view('livewire.customer-panel', [
            'user' => $user,
            'transactions' => $this->getFilteredTransactions(),
            'wallet' => $user->wallet,
            'bills' => $user->bills()->latest()->limit(10)->get(),
            'payments' => $user->payments()->latest()->limit(10)->get(),
            'topups' => $user->topups()->latest()->limit(10)->get(),
            'is2FAEnabled' => !empty($user->two_factor_secret),
        ]);
    }
}