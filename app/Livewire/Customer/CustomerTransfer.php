<?php

namespace App\Livewire\Customer;

use App\Events\TransferReceived;
use App\Models\Transfer;
use App\Models\User;
use App\Models\Wallet;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Exception;
use Illuminate\Support\Facades\Log;

class CustomerTransfer extends Component
{
    public ?string $phone = null;
    public ?float $amount = null;
    public $receiver = null;
    public bool $showConfirm = false;
    public $walletBalance = 0;
    public $recentTransfers = [];

    // التحليل الذكي
    public bool $isAnalyzing = false;
    public ?string $analysisResult = null;
    public ?string $riskLevel = null;

    // التحقق من الأخطاء
    public ?string $searchError = null;

    protected function rules()
    {
        return [
            'phone'  => [
                'required',
                'string',
                'regex:/^(05|06)\d{8}$/', // ✅ التحقق من صيغة الهاتف (للأردن)
                'exists:users,phone',
            ],
            'amount' => [
                'required',
                'numeric',
                'min:1',
                'max:100000', // ✅ حد أقصى
                'regex:/^\d+(\.\d{1,2})?$/', // صيغة المال
            ],
        ];
    }

    protected function messages()
    {
        return [
            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.regex' => 'صيغة رقم الهاتف غير صحيحة (مثال: 0599999999)',
            'phone.exists' => 'رقم الهاتف غير موجود',
            'amount.required' => 'المبلغ مطلوب',
            'amount.numeric' => 'المبلغ يجب أن يكون رقم',
            'amount.min' => 'الحد الأدنى 1 شيكل',
            'amount.max' => 'الحد الأقصى 100000 شيكل',
            'amount.regex' => 'صيغة المبلغ غير صحيحة',
        ];
    }

    public function mount()
    {
        $this->refreshWalletBalance();
        $this->loadRecentTransfers();
    }

    public function updatedPhone()
    {
        // ✅ حذف الفراغات والعلامات الزائدة
        $this->phone = trim($this->phone);
        $this->searchError = null;

        // التحقق الأساسي من الصيغة
        if (!preg_match('/^(05|06)\d{8}$/', $this->phone)) {
            $this->receiver = null;
            $this->showConfirm = false;
            return;
        }

        try {
            $this->validateOnly('phone');

            // ✅ البحث عن المستخدم (بدون المستخدم الحالي)
            $this->receiver = User::where('phone', $this->phone)
                ->where('id', '!=', Auth::id())
                ->first();

            if (!$this->receiver) {
                $this->searchError = 'المستخدم غير موجود';
            }

            $this->showConfirm = false;

        } catch (\Exception $e) {
            $this->receiver = null;
            $this->searchError = 'حدث خطأ في البحث';
            \Log::error('Phone search error: ' . $e->getMessage());
        }
    }

    public function confirmTransfer()
    {
        $this->validate();

        // ✅ التحقق الإضافي من الشروط
        if (!$this->receiver || $this->receiver->id === Auth::id()) {
            Notification::make()
                ->title('خطأ')
                ->body('المستقبل غير صحيح')
                ->danger()
                ->send();
            return;
        }

        if (Auth::user()->wallet->balance < $this->amount) {
            Notification::make()
                ->title('الرصيد غير كافٍ')
                ->body('رصيدك: ' . Auth::user()->wallet->balance)
                ->danger()
                ->send();
            return;
        }

        $this->showConfirm = true;
    }

    public function cancelTransfer()
    {
        $this->showConfirm = false;
        $this->analysisResult = null;
        $this->riskLevel = null;
    }

    /**
     * ✅ تحليل العملية باستخدام OpenAI
     */
    public function runAnalysis()
    {
        $this->validate();

        if (!$this->receiver) {
            Notification::make()->title('المستقبل غير محدد')->danger()->send();
            return;
        }

        $this->isAnalyzing = true;

        try {
            $analysisPrompt = $this->buildAnalysisPrompt();

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4.1-mini', // ✅ النموذج الصحيح
                'temperature' => 0.2,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'أنت محلل مالي ذكي متخصص في الكشف عن العمليات المريبة والاحتيالية.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $analysisPrompt
                    ]
                ],
            ]);

            // ✅ معالجة الأخطاء بشكل صحيح
            if (!$response->successful()) {
                throw new Exception('OpenAI API Error: ' . $response->status());
            }

            $data = $response->json();
            
            if (!isset($data['choices'][0]['message']['content'])) {
                throw new Exception('استجابة API غير صحيحة');
            }

            $this->analysisResult = $data['choices'][0]['message']['content'];
            $this->riskLevel = $this->detectRisk($this->analysisResult);

            Notification::make()
                ->success()
                ->title('تم التحليل بنجاح')
                ->body('مستوى المخاطرة: ' . $this->getRiskLabel())
                ->send();

        } catch (\Exception $e) {
            $this->analysisResult = null;
            $this->riskLevel = 'unknown';

            Log::error('Transfer analysis error: ' . $e->getMessage());

            Notification::make()
                ->danger()
                ->title('خطأ في التحليل')
                ->body($e->getMessage())
                ->send();
        }

        $this->isAnalyzing = false;
    }

    /**
     * ✅ بناء الطلب الذكي للتحليل
     */
    private function buildAnalysisPrompt(): string
    {
        $sender = Auth::user();
        $senderWallet = $sender->wallet;
        $recentTransfersCount = Transfer::where('sender_wallet_id', $senderWallet->id)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();
        $totalSentToday = Transfer::where('sender_wallet_id', $senderWallet->id)
            ->where('created_at', '>=', now()->startOfDay())
            ->sum('amount');

        return "
حلّل عملية التحويل التالية وحدد مستوى المخاطرة:

**بيانات العملية:**
- المرسل: {$sender->name} (ID: {$sender->id})
- المستقبل: {$this->receiver->name} (ID: {$this->receiver->id})
- رقم المستقبل: {$this->receiver->phone}
- المبلغ: {$this->amount} شيكل
- الرصيد الحالي: {$senderWallet->balance} شيكل
- الرصيد المتبقي: " . ($senderWallet->balance - $this->amount) . " شيكل

**الإحصائيات:**
- عدد تحويلات آخر 7 أيام: {$recentTransfersCount}
- مجموع ما تم إرساله اليوم: {$totalSentToday} شيكل

**المخرجات المطلوبة:**
1. مستوى المخاطرة (منخفض / متوسط / مرتفع)
2. أسباب التصنيف
3. التوصيات (إن وجدت)

يُرجى الإجابة بشكل مختصر وواضح.
";
    }

    /**
     * ✅ كشف مستوى المخاطرة من النص
     */
    private function detectRisk(string $text): string
    {
        $text = mb_strtolower($text);

        // ✅ تحسين الكشف
        $highRiskPatterns = ['خطر', 'احتيال', 'مريب', 'تحذير شديد', 'رفع العلم'];
        $mediumRiskPatterns = ['متوسط', 'تنبيه', 'يجب الحذر', 'قد يكون'];

        foreach ($highRiskPatterns as $pattern) {
            if (str_contains($text, $pattern)) {
                return 'high';
            }
        }

        foreach ($mediumRiskPatterns as $pattern) {
            if (str_contains($text, $pattern)) {
                return 'medium';
            }
        }

        return 'low';
    }

    /**
     * ✅ الحصول على تسمية مستوى المخاطرة
     */
    private function getRiskLabel(): string
    {
        return match($this->riskLevel) {
            'high' => '⚠️ مرتفع',
            'medium' => '⚡ متوسط',
            'low' => '✅ منخفض',
            default => '❓ غير محدد',
        };
    }

    /**
     * ✅ تنفيذ التحويل مع الحماية من الإساءة
     */
    public function submit()
    {
        $this->validate();

        $user = Auth::user();
        $senderWallet = $user->wallet;

        // ✅ التحقق من Rate Limiting (حد أقصى 20 تحويل في الساعة)
        $rateLimitKey = 'transfer_limit_' . $user->id;
        if (RateLimiter::tooManyAttempts($rateLimitKey, 20)) {
            Notification::make()
                ->danger()
                ->title('تم تجاوز الحد الأقصى')
                ->body('جرب مرة أخرى بعد ' . RateLimiter::availableIn($rateLimitKey) . ' ثواني')
                ->send();
            return;
        }

        RateLimiter::hit($rateLimitKey, 3600); // ساعة واحدة

        // ✅ جلب المحفظة مع القفل
        $receiverWallet = Wallet::where('user_id', $this->receiver->id)
            ->lockForUpdate()
            ->first();

        if (!$senderWallet || !$receiverWallet) {
            Notification::make()
                ->danger()
                ->title('خطأ')
                ->body('بيانات المحفظة غير مكتملة')
                ->send();
            return;
        }

        if ($senderWallet->balance < $this->amount) {
            Notification::make()
                ->danger()
                ->title('الرصيد غير كافٍ')
                ->send();
            return;
        }

        try {
            DB::transaction(function () use ($senderWallet, $receiverWallet) {
                // ✅ إنشاء سجل التحويل
                $transfer = Transfer::create([
                    'sender_wallet_id' => $senderWallet->id,
                    'receiver_wallet_id' => $receiverWallet->id,
                    'amount' => $this->amount,
                    'status' => 'pending',
                    'note' => 'تحويل عبر رقم الهاتف',
                ]);

                // ✅ التحقق من حالة التحويل بعد Observer
                $transfer->refresh();

                if ($transfer->status === 'flagged_for_review') {
                    throw new Exception('SECURITY_REVIEW_REQUIRED');
                }

                // ✅ تنفيذ العمليات المالية
                $senderWallet->decrement('balance', $this->amount);
                $receiverWallet->increment('balance', $this->amount);

                $transfer->update(['status' => 'completed']);

                // ✅ بث الحدث
                event(new TransferReceived($transfer, $receiverWallet));
            });

            // نجاح العملية
            Notification::make()
                ->success()
                ->title('تم التحويل بنجاح')
                ->body('تم تحويل ' . $this->amount . ' شيكل إلى ' . $this->receiver->name)
                ->send();

            $this->refreshWalletBalance();
            $this->loadRecentTransfers();
            $this->reset(['phone', 'amount', 'receiver', 'showConfirm', 'analysisResult', 'riskLevel']);

        } catch (Exception $e) {
            $this->showConfirm = false;

            if ($e->getMessage() === 'SECURITY_REVIEW_REQUIRED') {
                Notification::make()
                    ->warning()
                    ->title('العملية قيد المراجعة الأمنية')
                    ->body('تم اكتشاف نشاط غير عادي. سيتم مراجعة العملية من قبل فريق الدعم.')
                    ->send();
            } else {
                \Log::error('Transfer error: ' . $e->getMessage());
                Notification::make()
                    ->danger()
                    ->title('فشلت العملية')
                    ->body('حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.')
                    ->send();
            }
        }
    }

    /**
     * ✅ تحديث الرصيد
     */
    private function refreshWalletBalance()
    {
        $user = Auth::user();
        if ($user?->wallet) {
            $this->walletBalance = $user->wallet->refresh()->balance;
        } else {
            $this->walletBalance = 0;
        }
    }

    /**
     * ✅ تحميل التحويلات الأخيرة
     */
    private function loadRecentTransfers()
    {
        $userWallet = Auth::user()->wallet;

        if (!$userWallet) {
            $this->recentTransfers = [];
            return;
        }

        $this->recentTransfers = Transfer::with(['receiverWallet.user:id,name,phone'])
            ->where('sender_wallet_id', $userWallet->id)
            ->whereIn('status', ['completed', 'flagged_for_review'])
            ->latest()
            ->take(5)
            ->get();
    }

    #[On('refreshWalletData')]
    public function refreshWalletData()
    {
        $this->refreshWalletBalance();
        $this->loadRecentTransfers();
    }

    public function render()
    {
        return view('livewire.customer-transfer');
    }
}