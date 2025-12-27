<?php

namespace App\Filament\Resources\TopupResource\Pages;

use App\Filament\Resources\TopupResource\TopupResource;
use App\Models\Topup;
use App\Models\Wallet;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Placeholder;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Http;
use Exception;

class CreateTopup extends CreateRecord
{
    protected static string $resource = TopupResource::class;

    public bool $isAnalyzing = false;
    public ?string $analysisResult = null;
    public ?string $riskLevel = null;

    /**
     * تنفيذ التحليل الذكي
     */
    public function runAnalysis(): void
    {
        $this->isAnalyzing = true;

        try {
            $data = $this->form->getState();

            $payload = [
                'model' => 'gpt-4.1-mini', // تصحيح: استخدم النموذج الصحيح
                'temperature' => 0.2,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'أنت محلل مالي ذكي. حلّل عملية الشحن وقدّر مستوى الخطورة.'
                    ],
                    [
                        'role' => 'user',
                        'content' => 'تفاصيل الشحن: ' . json_encode($data, JSON_UNESCAPED_UNICODE) .
                            ". الرجاء تحليل العملية وتحديد مستوى المخاطرة (مرتفع/متوسط/منخفض) مع تفسير قصير."
                    ]
                ],
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', $payload);

            // ✅ التحقق من نجاح الطلب
            if (!$response->successful()) {
                throw new Exception('خطأ API: ' . $response->status() . ' - ' . $response->body());
            }

            // ✅ استخراج النتيجة بشكل آمن
            $responseData = $response->json();
            $this->analysisResult = $responseData['choices'][0]['message']['content'] ?? null;

            if (empty($this->analysisResult)) {
                throw new Exception('لم تعيد API نتيجة صحيحة');
            }

            // ✅ كشف مستوى المخاطرة
            $this->riskLevel = $this->detectRisk($this->analysisResult);

            // عرض النتيجة في Notification
            Notification::make()
                ->success()
                ->title("نتيجة التحليل: {$this->riskLevel}")
                ->body($this->analysisResult)
                ->send();

        } catch (Exception $e) {
            $this->analysisResult = "خطأ أثناء التحليل: " . $e->getMessage();
            $this->riskLevel = 'high';

            Notification::make()
                ->danger()
                ->title('خطأ في التحليل')
                ->body($e->getMessage())
                ->send();
        }

        $this->isAnalyzing = false;
    }

    /**
     * كشف مستوى المخاطرة
     */
    private function detectRisk(string $text): string
    {
        $text = mb_strtolower($text);

        if (str_contains($text, 'مرتفع') || str_contains($text, 'خطر') || str_contains($text, 'احتيال')) {
            return 'high';
        }

        if (str_contains($text, 'متوسط') || str_contains($text, 'تنبيه')) {
            return 'medium';
        }

        return 'low';
    }

    /**
     * تأكيد عملية الشحن
     */
    public function confirmTopup(): void
{
    try {
        $data = $this->form->getState();

        $status = 'pending'; // الافتراضي دائمًا

        if ($this->analysisResult && $this->riskLevel) {
            if ($this->riskLevel === 'low') {
                $status = 'approved';
            }
            // high و medium تبقى pending
        }

        $walletId = $data['wallet_id'] ?? null;
        if (!$walletId) {
            Notification::make()
                ->danger()
                ->title('خطأ')
                ->body('لم يتم اختيار محفظة!')
                ->send();
            return;
        }

        $wallet = Wallet::findOrFail($walletId);

        $topup = Topup::create([
            'wallet_id' => $wallet->id,
            'amount' => $data['amount'],
            'status' => $status,
            'notes' => $data['notes'] ?? null,
            // يفضّل حفظ التحليل
            'ai_analysis' => $this->analysisResult,
            'risk_level' => $this->riskLevel,
        ]);

        // زيادة الرصيد فقط لو Approved
        if ($status === 'approved') {
            $wallet->increment('balance', $data['amount']);
        }

        Notification::make()
            ->success()
            ->title('تم تسجيل العملية')
            ->body("حالة الشحن: {$status}")
            ->send();

        $this->redirect(static::getResource()::getUrl('index'));

    } catch (Exception $e) {
        Notification::make()
            ->danger()
            ->title('خطأ')
            ->body($e->getMessage())
            ->send();
    }
}


    /**
     * أزرار الإجراءات داخل النموذج
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('runAnalysis')
                ->label('🔍 تحليل ذكي')
                ->color('info')
                ->action('runAnalysis')
                ->disabled(fn() => $this->isAnalyzing),

            Action::make('confirmTopup')
                ->label('✓ تأكيد الشحن')
                ->color('success')
                ->action('confirmTopup'),
            Action::make('cancel')
                ->label('إلغاء')
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),
                
        ];
    }

    /**
     * عرض نتيجة التحليل أسفل النموذج
     */
    protected function getFormFooterWidgets(): array
    {
        if (!$this->analysisResult) return [];

        return [
            Placeholder::make('analysis_result')
                ->label("نتيجة التحليل - المستوى: {$this->riskLevel}")
                ->helperText($this->analysisResult)
                ->columnSpan('full'),
        ];
    }
}