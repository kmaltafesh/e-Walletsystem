<?php

namespace App\Services;

use App\Models\User;
use App\Models\AiChat;
use OpenAI\Laravel\Facades\OpenAI;

class AIFinancialChat
{
    public function chat(User $user, string $question): string
    {
        // حفظ سؤال المستخدم
        AiChat::create([
            'user_id' => $user->id,
            'role' => 'customer',
            'message' => $question,
        ]);

        // آخر 10 رسائل (Context)
        $history = AiChat::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get()
            ->reverse()
            ->map(fn ($m) => [
        'role' => $m->role === 'customer' ? 'user' : $m->role, // 🔹 تحويل تلقائي
                'content' => $m->message,
            ])
            ->values()
            ->toArray();

        // ملخص مالي (بدون بيانات حساسة)
        $financialSummary = $this->financialContext($user);

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4.1-mini',
            'messages' => array_merge([
                [
                    'role' => 'system',
                    'content' =>
                        "أنت مستشار مالي.
                        لديك بيانات مالية مجهولة الهوية.
                        لا تطلب أي معلومات شخصية.
                        قدم نصائح عملية فقط."
                ],
                [
                    'role' => 'system',
                    'content' => $financialSummary
                ],
            ], $history),
            'temperature' => 0.4,
        ]);

        $answer = $response['choices'][0]['message']['content'];

        // حفظ رد AI
        AiChat::create([
            'user_id' => $user->id,
            'role' => 'assistant',
            'message' => $answer,
        ]);

        return $answer;
    }

    private function financialContext(User $user): string
    {
        $income = $user->transactions()->where('amount', '>', 0)->sum('amount');
        $expense = $user->transactions()->where('amount', '<', 0)->sum('amount') * -1;

        return "
الرصيد الحالي: {$user->wallet->balance}
الدخل الكلي: {$income}
المصروفات الكلية: {$expense}
";
    }
}
