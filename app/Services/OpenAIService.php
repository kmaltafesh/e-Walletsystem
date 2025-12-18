<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAIService
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY'));
    }

    /**
     * إرسال رسالة إلى ChatGPT واستقبال الرد
     */
    public function chat(string $prompt): string
    {
     $response = OpenAI::chat()->create([
    'model' => 'gpt-4.1-mini',
    'messages' => [
        ['role' => 'user', 'content' => 'Hello'],
    ],
]);

        // استخراج المحتوى الصحيح بناءً على بنية API الجديدة
        return $response['choices'][0]['message']['content'] ?? '';
    }
}
