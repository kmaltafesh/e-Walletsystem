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
                'model' => 'gpt-4.1-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'أنت محلل مالي ذكي. حلّل عملية الشحن وقدّر مستوى الخطورة.'
                    ],
                    [
                        'role' => 'user',
                        'content' => 'تفاصيل الشحن: ' . json_encode($data, JSON_UNESCAPED_UNICODE)
                    ]
                ],
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', $payload);

            $this->analysisResult = $response->json()['choices'][0]['message']['content'] ?? 'لم يتم العثور على نتيجة.';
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

        // ❗ إذا لم يتم إجراء تحليل → العملية تكون Pending
        if (!$this->analysisResult) {
            $status = 'pending';
        } else {
            // ❗ إذا كانت المخاطرة عالية → نوقف العملية
            if ($this->riskLevel === 'high') {
                Notification::make()
                    ->danger()
                    ->title('عملية عالية المخاطرة')
                    ->body('لا يمكن تأكيد عملية شحن عالية المخاطرة!')
                    ->send();
                return;
            }

            // ❗ إذا كانت المخاطرة متوسطة → اجعلها Pending
            if ($this->riskLevel === 'medium') {
                $status = 'pending';
            }

            // ❗ إذا كانت المخاطرة منخفضة → اجعلها Approved
            if ($this->riskLevel === 'low') {
                $status = 'approved';
            }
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
        Topup::create([
            'wallet_id' => $wallet->id,
            'amount' => $data['amount'],
            'status' => $status,
            'notes' => $data['notes'] ?? null,
        ]);

        // زيادة الرصيد فقط لو العملية "مقبولة"
        if ($status === 'approved') {
            $wallet->increment('balance', $data['amount']);
        }

        Notification::make()
            ->success()
            ->title('تمت العملية')
            ->body("تم تسجيل عملية الشحن بالحالة: {$status}")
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
                ->action('confirmTopup')
                // ->disabled(fn() => !$this->analysisResult || $this->riskLevel === 'high'),

            ,Action::make('cancel')
                ->label('إلغاء')
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),
        ];
    }

    /**
     * عرض نتيجة التحليل أسفل النموذج (اختياري)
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
