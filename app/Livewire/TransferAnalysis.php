<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Transfer;
use App\Services\OpenAIService;

class TransferAnalysis extends Component
{
    public Transfer $transfer; // يجب أن تكون public
    public ?string $analysis = null; // لتخزين نتيجة التحليل
    protected string $view = 'filament.pages.initiate-transfer';
    // جعل الطريقة public ليتم استدعاؤها من Blade
    public function runAnalysis(OpenAIService $ai)
    {
        $prompt = "
قم بتحليل هذا التحويل:
- المرسل: {$this->transfer->senderWallet->user->name}
- المستقبل: {$this->transfer->receiverWallet->user->name}
- المبلغ: {$this->transfer->amount} ILS
- ملاحظات: {$this->transfer->note}

قدم تحليل مخاطر مختصر، التصنيف، ونصيحة للمدير.
";

        $response = $ai->chat($prompt);

        $this->analysis = is_string($response) ? $response : json_encode($response);
    }

    public function render()
    {
        return view('livewire.transfer-analysis', [
            'transfer' => $this->transfer,
            'analysis' => $this->analysis,
        ]);
    }
}
