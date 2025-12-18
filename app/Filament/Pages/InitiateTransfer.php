<?php

namespace App\Filament\Pages;

use App\Models\Transfer;
use App\Models\User;
use BackedEnum;
use Exception;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use UnitEnum;

class InitiateTransfer extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $title = 'إرسال تحويل مالي فوري';
    protected static ?string $navigationLabel = 'تحويل فوري';
    protected static string|UnitEnum|null $navigationGroup = 'إدارة المالية';
    protected static ?int $navigationSort = 1;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';
    protected string $view = 'filament.pages.initiate-transfer';

    public $receiver_phone;
    public $amount;
    public $note;

    public bool $showConfirmModal = false;
    public bool $isSubmitting = false;

    // التحليل
    public bool $isAnalyzing = false;
    public ?string $analysisResult = null;
    public ?string $riskLevel = null;
    public ?array $analysisDetails = null;

    public $confirmData = [];

    public function mount(): void
    {
        // التحقق من وجود محفظة للمستخدم الحالي
        $this->ensureUserHasWallet();
        $this->form->fill();
    }

    protected function ensureUserHasWallet(): void
    {
        $user = Auth::user();
        
        if (!$user->wallet) {
            Notification::make()
                ->danger()
                ->title('خطأ')
                ->body('ليس لديك محفظة نشطة. يرجى التواصل مع الإدارة.')
                ->persistent()
                ->send();
                
            // يمكنك إعادة التوجيه أو منع الوصول للصفحة
            $this->redirect(route('filament.admin.pages.dashboard'));
        }
    }

    protected function getFormSchema(): array
    {
        $currentUser = Auth::user();
        $maxAmount = $currentUser->wallet?->balance ?? 0;
        $hasWallet = $currentUser->wallet !== null;

        return [
            Section::make('معلومات التحويل')
                ->description($hasWallet 
                    ? "رصيدك الحالي: " . number_format($maxAmount, 2) . " ILS" 
                    : "تحذير: لا توجد محفظة نشطة"
                )
                ->icon('heroicon-o-banknotes')
                ->schema([
                    TextInput::make('receiver_phone')
                        ->label('رقم هاتف المستقبل')
                        ->placeholder('05xxxxxxxx')
                        ->required()
                        ->tel()
                        ->mask('9999999999')
                        ->rule('digits:10')
                        ->rule('regex:/^[0-9]+$/')
                        ->helperText('أدخل رقم الهاتف المكون من 10 أرقام')
                        ->disabled(!$hasWallet),

                    TextInput::make('amount')
                        ->label('المبلغ المراد تحويله')
                        ->placeholder('أدخل المبلغ')
                        ->numeric()
                        ->required()
                        ->minValue(1)
                        ->maxValue($maxAmount > 0 ? $maxAmount : 999999999)
                        ->suffix('ILS')
                        ->step(0.01)
                        ->helperText($hasWallet && $maxAmount > 0 
                            ? "الحد الأقصى: " . number_format($maxAmount, 2) . " ILS"
                            : "لا يوجد رصيد كافٍ"
                        )
                        ->rules([
                            'required',
                            'numeric',
                            'min:1',
                            function ($attribute, $value, $fail) use ($maxAmount) {
                                if ($value > $maxAmount) {
                                    $fail("المبلغ يتجاوز رصيدك المتاح (" . number_format($maxAmount, 2) . " ILS)");
                                }
                            },
                        ])
                        ->disabled(!$hasWallet || $maxAmount <= 0)
                        ->reactive()
                        ->afterStateUpdated(function ($state, $set) use ($maxAmount) {
                            if ($state && $state > $maxAmount) {
                                Notification::make()
                                    ->warning()
                                    ->title('تنبيه')
                                    ->body("المبلغ المدخل أكبر من رصيدك المتاح")
                                    ->send();
                            }
                        }),

                    Textarea::make('note')
                        ->label('ملاحظة (اختياري)')
                        ->placeholder('أضف ملاحظة عن التحويل...')
                        ->maxLength(500)
                        ->rows(3)
                        ->disabled(!$hasWallet),
                ]),
        ];
    }

    public function submit()
    {
        // التحقق من المحفظة مرة أخرى
        if (!Auth::user()->wallet) {
            Notification::make()
                ->danger()
                ->title('خطأ')
                ->body('لا يمكنك إجراء تحويلات بدون محفظة نشطة.')
                ->send();
            return;
        }

        $this->isSubmitting = true;

        try {
            $data = $this->form->getState();
            
            // البحث عن المستقبل
            $receiver = User::where('phone', $data['receiver_phone'])->first();

            if (!$receiver) {
                Notification::make()
                    ->danger()
                    ->title('خطأ')
                    ->body('لا يوجد مستخدم مسجل بهذا الرقم.')
                    ->send();
                return;
            }

            if ($receiver->id === Auth::id()) {
                Notification::make()
                    ->danger()
                    ->title('خطأ')
                    ->body('لا يمكنك تحويل الأموال لنفسك.')
                    ->send();
                return;
            }

            if (!$receiver->wallet) {
                Notification::make()
                    ->danger()
                    ->title('خطأ')
                    ->body('المستخدم المستقبل لا يملك محفظة نشطة.')
                    ->send();
                return;
            }

            $sender = Auth::user();
            $senderBalance = $sender->wallet->balance;

            if ($senderBalance < $data['amount']) {
                Notification::make()
                    ->danger()
                    ->title('رصيد غير كافٍ')
                    ->body("رصيدك الحالي (" . number_format($senderBalance, 2) . " ILS) لا يكفي لإتمام هذا التحويل.")
                    ->send();
                return;
            }

            $this->confirmData = [
                'sender_name'       => $sender->name,
                'sender_balance'    => $senderBalance,
                'receiver_name'     => $receiver->name,
                'receiver_phone'    => $receiver->phone,
                'receiver_id'       => $receiver->id,
                'amount'            => $data['amount'],
                'note'              => $data['note'] ?? '',
                'current_balance'   => $senderBalance,
                'remaining_balance' => $senderBalance - $data['amount'],
            ];

            $this->showConfirmModal = true;

        } catch (Exception $e) {
            Notification::make()
                ->danger()
                ->title('خطأ غير متوقع')
                ->body($e->getMessage())
                ->send();
        } finally {
            $this->isSubmitting = false;
        }
    }

    public function runAnalysis()
    {
        $this->isAnalyzing = true;
        $this->analysisResult = null;
        $this->riskLevel = null;

        try {
            $sender = Auth::user();
            
            // جمع إحصائيات إضافية
            $recentTransfers = Transfer::where('sender_wallet_id', $sender->wallet->id)
                ->where('created_at', '>=', now()->subDays(7))
                ->count();
                
            $totalSentToday = Transfer::where('sender_wallet_id', $sender->wallet->id)
                ->whereDate('created_at', today())
                ->sum('amount');

            $prompt = $this->buildAnalysisPrompt(
                $this->confirmData, 
                $recentTransfers, 
                $totalSentToday
            );

            $payload = [
                'model' => 'gpt-4.1-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'أنت محلل مالي متخصص في تقييم مخاطر التحويلات المالية. قدم تحليلاً دقيقاً ومختصراً.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 500,
            ];

            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                    'Content-Type'  => 'application/json',
                ])
                ->post('https://api.openai.com/v1/chat/completions', $payload);

            if ($response->failed()) {
                throw new Exception('فشل الاتصال بخدمة التحليل: ' . $response->body());
            }

            $data = $response->json();

            $this->analysisResult = $data['choices'][0]['message']['content'] 
                ?? 'لم يتم الحصول على نتيجة تحليل.';

            $this->riskLevel = $this->detectRisk($this->analysisResult);

            Notification::make()
                ->success()
                ->title('تم التحليل')
                ->body('تم إجراء التحليل بنجاح')
                ->send();

        } catch (Exception $e) {
            $this->analysisResult = "خطأ أثناء التحليل: " . $e->getMessage();
            $this->riskLevel = 'unknown';
            
            Notification::make()
                ->warning()
                ->title('تعذر التحليل')
                ->body('حدث خطأ أثناء تحليل التحويل')
                ->send();
        } finally {
            $this->isAnalyzing = false;
        }
    }

    private function buildAnalysisPrompt(array $data, int $recentTransfers, float $totalSentToday): string
    {
        $percentageOfBalance = $data['current_balance'] > 0 
            ? round(($data['amount'] / $data['current_balance']) * 100, 2) 
            : 0;

        return "
أنت خبير مالي متخصص في تقييم مخاطر التحويلات المالية.

📋 **تفاصيل التحويل:**
- المرسل: {$data['sender_name']}
- المستقبل: {$data['receiver_name']} ({$data['receiver_phone']})
- المبلغ: " . number_format($data['amount'], 2) . " شيكل
- الملاحظة: " . ($data['note'] ?: 'لا توجد') . "

💰 **الوضع المالي:**
- الرصيد الحالي: " . number_format($data['current_balance'], 2) . " شيكل
- الرصيد المتبقي: " . number_format($data['remaining_balance'], 2) . " شيكل
- نسبة التحويل من الرصيد: {$percentageOfBalance}%

📊 **الإحصائيات:**
- عدد التحويلات في آخر 7 أيام: {$recentTransfers}
- مجموع المبالغ المرسلة اليوم: " . number_format($totalSentToday, 2) . " شيكل

🎯 **المطلوب:**
1. تقييم مستوى المخاطر (منخفض / متوسط / مرتفع)
2. تحديد إذا كان التحويل طبيعياً أم يحتاج مراجعة
3. تحليل نسبة التحويل من الرصيد
4. توصيات وملاحظات مهمة

الرجاء الإجابة بشكل مختصر ومباشر باللغة العربية.
";
    }

    private function detectRisk(string $text): string
    {
        $text = mb_strtolower($text);

        $highRiskKeywords = ['مرتفع', 'خطر', 'تحذير', 'احتيال', 'مشبوه', 'غير طبيعي'];
        $mediumRiskKeywords = ['متوسط', 'تنبيه', 'مراجعة', 'انتباه'];

        foreach ($highRiskKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                return 'high';
            }
        }

        foreach ($mediumRiskKeywords as $keyword) {
            if (str_contains($text, $keyword)) {
                return 'medium';
            }
        }

        return 'low';
    }

    public function confirmTransfer()
    {
        if (!Auth::user()->wallet) {
            Notification::make()
                ->danger()
                ->title('خطأ')
                ->body('لا يمكن إتمام التحويل بدون محفظة نشطة.')
                ->send();
            return;
        }

        $data = $this->form->getState();
        $sender = Auth::user();
        $receiver = User::where('phone', $data['receiver_phone'])->first();

        if (!$receiver || !$receiver->wallet) {
            Notification::make()
                ->danger()
                ->title('خطأ')
                ->body('المستخدم المستقبل غير صالح.')
                ->send();
            return;
        }

        try {
            DB::transaction(function () use ($sender, $receiver, $data) {
                // إنشاء سجل التحويل
                $transfer = Transfer::create([
                    'sender_wallet_id'   => $sender->wallet->id,
                    'receiver_wallet_id' => $receiver->wallet->id,
                    'amount'             => $data['amount'],
                    'balance_after'      => $sender->wallet->balance - $data['amount'],
                    'note'               => $data['note'],
                    'status'             => 'completed',
                ]);

                // تحديث الأرصدة
                $sender->wallet->decrement('balance', $data['amount']);
                $receiver->wallet->increment('balance', $data['amount']);
            });

            Notification::make()
                ->success()
                ->title('✅ تم التحويل بنجاح')
                ->body("تم تحويل " . number_format($data['amount'], 2) . " ILS إلى {$receiver->name}")
                ->duration(5000)
                ->send();

            // إعادة تعيين النموذج
            $this->showConfirmModal = false;
            $this->analysisResult = null;
            $this->riskLevel = null;
            $this->confirmData = [];
            $this->form->fill();
            
            // تحديث الصفحة لإظهار الرصيد الجديد
            $this->redirect(route('filament.admin.pages.initiate-transfer'));

        } catch (Exception $e) {
            Notification::make()
                ->danger()
                ->title('فشل التحويل')
                ->body('حدث خطأ: ' . $e->getMessage())
                ->persistent()
                ->send();
        }
    }

    public function cancelTransfer()
    {
        $this->showConfirmModal = false;
        $this->analysisResult = null;
        $this->riskLevel = null;
        $this->confirmData = [];
        
        Notification::make()
            ->info()
            ->title('تم الإلغاء')
            ->body('تم إلغاء عملية التحويل')
            ->send();
    }
}

