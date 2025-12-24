<?php

namespace App\Services;

use App\Models\User;
use OpenAI\Laravel\Facades\OpenAI;

class FinancialAiAnalyzer
{
    public function analyzeUserFinancialStatus(User $user): ?string
    {
        try {
            $wallet = $user->wallet;

            // This will now use the transactions() relationship with wallet_id column
            $transactions = $wallet->transactions()
                ->latest()
                ->take(20)
                ->get(['type', 'amount', 'created_at']);

            $summary = $this->buildFinancialSummary($wallet->balance, $transactions);

            $response = OpenAI::chat()->create([
                'model' => 'gpt-4.1-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' =>
                            'أنت محلل مالي محترف. 
                            حلل بيانات المستخدم المالية وقدّم:
                            - تقييم واضح للوضع المالي
                            - مستوى المخاطر (منخفض، متوسط، مرتفع)
                            - 3 نصائح عملية
                            - تحذير إن وجد
                            أجب بالعربية وبأسلوب مختصر.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $summary
                    ],
                ],
                'temperature' => 0.3,
            ]);

            return trim($response['choices'][0]['message']['content'] ?? null);

        } catch (\Throwable $e) {
            dd([
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }
    }

    private function buildFinancialSummary(float $balance, $transactions): string
    {
        $text = "الرصيد الحالي: {$balance}\n";
        $text .= "آخر العمليات:\n";

        foreach ($transactions as $tx) {
            $text .= "- {$tx->type} | {$tx->amount} | {$tx->created_at}\n";
        }

        return $text;
    }

    public function suggestMonthlyBudget(User $user): ?string
    {
        try {
            $wallet = $user->wallet;
            
            $income = $wallet->transactions()
                ->where('amount', '>', 0)
                ->sum('amount');

            $expense = $wallet->transactions()
                ->where('amount', '<', 0)
                ->sum('amount') * -1;

            $prompt = "
الدخل الشهري: {$income}
المصروفات الشهرية: {$expense}

اقترح ميزانية شهرية مناسبة مع نسب مئوية.
";

            $response = OpenAI::chat()->create([
                'model' => 'gpt-4.1-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' =>
                            'أنت مستشار مالي. قدّم ميزانية شهرية عملية وواضحة.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ],
                ],
            ]);

            return trim($response['choices'][0]['message']['content'] ?? null);

        } catch (\Throwable $e) {
            dd([
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }
    }
}