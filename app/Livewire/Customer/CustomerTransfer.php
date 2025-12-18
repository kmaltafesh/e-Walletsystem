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

use Exception;

class CustomerTransfer extends Component
{
    public ?string $phone = null;
    public ?float $amount = null;
    public $receiver = null;
    public bool $showConfirm = false;
    public $walletBalance = 0;
    public $recentTransfers = [];

      // التحليل
    public bool $isAnalyzing = false;
    public ?string $analysisResult = null;
    public ?string $riskLevel = null;
    public ?array $analysisDetails = null;

    protected function rules()
    {
        return [
            'phone'  => ['required', 'string', 'exists:users,phone'],
            'amount' => ['required', 'numeric', 'min:1'],
        ];
    }

    public function mount()
    {
        $this->refreshWalletBalance();
        $this->loadRecentTransfers();
    }

    public function updatedPhone()
    {
        $this->validateOnly('phone');
        // تأكد من عدم جلب المستخدم الحالي
        $this->receiver = User::where('phone', $this->phone)
            ->where('id', '!=', Auth::id())
            ->first();
        $this->showConfirm = false;
    }

    public function confirmTransfer()
    {
        $this->validate();

        $receiver = User::where('phone', $this->phone)->first();
        if (!$receiver) {
            Notification::make()->title('المستلم غير موجود')->danger()->send();
            return;
        }

        if ($receiver->id === Auth::id()) {
            Notification::make()->title('لا يمكنك التحويل لنفسك')->danger()->send();
            return;
        }

        if (Auth::user()->wallet->balance < $this->amount) {
            Notification::make()->title('الرصيد غير كافٍ')->danger()->send();
            return;
        }

        // جلب بيانات المستلم (يجب أن يكون Receiver هو من تم جلبه في updatedPhone)
        // إذا لم يكن موجوداً، قم بجلبه لضمان وجوده
        $this->receiver = $receiver;

        $this->showConfirm = true;
    }

    public function cancelTransfer()
    {
        $this->showConfirm = false;
    }


   public function runAnalysis()
{
    $this->isAnalyzing = true;

    try {
        $payload = [
            'model' => 'gpt-4.1-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'أنت محلل مالي ذكي. حلّل عملية التحويل وقدّر مستوى الخطورة.'
                ],
                [
                    'role' => 'user',
                    'content' => 'تفاصيل العملية: ' . json_encode([
                        'sender' => Auth::user()->name,
                        'receiver' => $this->receiver->name ?? 'غير معروف',
                        'phone' => $this->phone,
                        'amount' => $this->amount,
                        'wallet_balance' => $this->walletBalance ?? 0,
                    ], JSON_UNESCAPED_UNICODE)
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', $payload);

        if ($response->failed()) {
            throw new \Exception('OpenAI Error: ' . $response->body());
        }

        $data = $response->json();
        $this->analysisResult = $data['choices'][0]['message']['content'] ?? 'لم يتم العثور على نتيجة.';
        $this->riskLevel = $this->detectRisk($this->analysisResult);

    } catch (\Exception $e) {
        $this->analysisResult = "خطأ أثناء التحليل: " . $e->getMessage();
        $this->riskLevel = 'high';
    }

    $this->isAnalyzing = false;
}

    private function detectRisk($text)
    {
        $text = strtolower($text);

        if (str_contains($text, 'خطر') || str_contains($text, 'تحذير') || str_contains($text, 'احتيال')) {
            return 'high';
        }

        if (str_contains($text, 'متوسط') || str_contains($text, 'تنبيه')) {
            return 'medium';
        }

        return 'low';
    }

    private function buildAnalysisPrompt($data, $recentTransfers, $totalSentToday): string
    {
        return "
أنت خبير مالي متخصص في تقييم مخاطر التحويلات.

الرجاء تحليل التحويل التالي:

- المرسل: {$data['sender_name']}
- المستقبل: {$data['receiver_name']}
- المبلغ: {$data['amount']} شيكل
- الملاحظة: " . ($data['note'] ?: 'لا توجد')
            . "
- الرصيد الحالي: {$data['current_balance']} شيكل
- الرصيد بعد التحويل: {$data['remaining_balance']} شيكل

إحصائيات:
- عدد تحويلات آخر 7 أيام: {$recentTransfers}
- مجموع ما أرسل اليوم: {$totalSentToday}

المخرجات المطلوبة:
1. مستوى المخاطر (منخفض / متوسط / مرتفع)
2. هل التحويل طبيعي أم مشبوه؟
3. تحليل نسبة التحويل من الرصيد
4. توصيات مختصرة.
";
    }

    private function parseAnalysisResult(string $text): void
    {
        if (str_contains($text, 'مرتفع')) {
            $this->riskLevel = 'high';
        } elseif (str_contains($text, 'متوسط')) {
            $this->riskLevel = 'medium';
        } else {
            $this->riskLevel = 'low';
        }
    }
    public function submit()
    {
        $this->validate();

        $senderWallet = Auth::user()->wallet;
        // نستخدم lockForUpdate() لضمان عدم وجود تعديلات متزامنة على محفظة المستلم
        $receiverWallet = Wallet::where('user_id', $this->receiver->id)->lockForUpdate()->first();

        // تعريف حالة التوقيف التي يضعها المراقب
        $flaggedStatus = 'flagged_for_review';
        $transfer = null; // تعريف متغير التحويل

        if (!$senderWallet || !$receiverWallet) {
            Notification::make()->title('بيانات المحفظة غير مكتملة')->danger()->send();
            return;
        }

        if ($senderWallet->balance < $this->amount) {
            Notification::make()->title('الرصيد غير كافٍ')->danger()->send();
            return;
        }

        // رسالة مخصصة لتمييز حالة المراجعة
        $reviewMessage = 'SECURITY_REVIEW_REQUIRED';

        try {
            DB::transaction(function () use ($senderWallet, $receiverWallet, $flaggedStatus, &$transfer, $reviewMessage) {

                // 1. إنشاء سجل التحويل أولاً (ليتم تشغيل المراقب/Observer)
                // حالة البدء: 'pending'. المراقب سيغيرها لـ 'completed' أو 'flagged_for_review' فوراً.
                $transfer = Transfer::create([
                    'sender_wallet_id'   => $senderWallet->id,
                    'receiver_wallet_id' => $receiverWallet->id,
                    'amount'             => $this->amount,
                    'status'             => 'pending',
                    'note'               => 'تحويل عبر رقم الهاتف',
                ]);

                // 2. تحديث سجل التحويل للحصول على التغييرات التي أجراها المراقب
                $transfer->refresh();

                // 3. التحقق من حالة التحويل بعد عمل المراقب
                if ($transfer->status === $flaggedStatus) {
                    // التحويل مشبوه: لا يتم خصم أو إضافة الرصيد.
                    // يتم رمي استثناء مخصص لـ Rollback العملية وإظهار رسالة مخصصة للمستخدم
                    throw new Exception($reviewMessage);
                } else {
                    // التحويل آمن: يتم تنفيذ العمليات المالية

                    // خصم وإضافة الرصيد
                    $senderWallet->decrement('balance', $this->amount);
                    $receiverWallet->increment('balance', $this->amount);

                    // تحديث حالة التحويل إلى 'completed' نهائياً (إن لم يكن المراقب قد فعل ذلك)
                    $transfer->update(['status' => 'completed']);

                    // بث حدث النجاح
                    event(new TransferReceived($transfer, $receiverWallet));

                    // إرسال إشعار النجاح مباشرة
                    Notification::make()->title('تم التحويل بنجاح')->success()->send();
                }
            });

            // إذا خرج من الترانزكشن بنجاح (أي لم يرمِ استثناء المراجعة)
            $this->refreshWalletBalance();
            $this->loadRecentTransfers();
            $this->reset(['phone', 'amount', 'receiver', 'showConfirm']);
        } catch (Exception $e) {
            $this->showConfirm = false;

            // التعامل مع حالة المراجعة المخصصة
            if ($e->getMessage() === $reviewMessage) {
                Notification::make()
                    ->title('تحذير أمني: العملية قيد المراجعة')
                    ->body('تم وضع علامة مراجعة على هذه العملية للاشتباه في نشاط غير طبيعي. يرجى الانتظار حتى تتم مراجعتها من قبل فريق الدعم.')
                    ->warning()
                    ->send();
            } else {
                // رسالة عامة لأي خطأ آخر (مثل فشل قاعدة بيانات)
                Notification::make()
                    ->title('فشلت العملية')
                    ->body('حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى لاحقاً.')
                    ->danger()
                    ->send();
            }
        }
    }

    private function refreshWalletBalance()
    {
        // استخدام refresh() لضمان جلب أحدث رصيد من قاعدة البيانات
        $user = Auth::user();
        if ($user && $user->wallet) {
            $this->walletBalance = $user->wallet->refresh()->balance;
        } else {
            $this->walletBalance = 0;
        }
    }

    private function loadRecentTransfers()
    {
        $userWallet = Auth::user()->wallet;

        if (!$userWallet) {
            $this->recentTransfers = [];
            return;
        }

        $this->recentTransfers = Transfer::with(['receiverWallet.user:id,name,phone'])
            ->where('sender_wallet_id', $userWallet->id)
            // إضافة حالة المراجعة هنا لكي يراها المستخدم في قائمة التحويلات
            ->whereIn('status', ['completed', 'flagged_for_review'])
            ->latest()
            ->take(5)
            ->get();
    }

    // استقبال حدث من JavaScript لتحديث البيانات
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
