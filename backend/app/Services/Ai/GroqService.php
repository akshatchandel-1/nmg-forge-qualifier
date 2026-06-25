<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GroqService
{
    public function complete(string $prompt): array
    {
        $apiKey = config('forge.groq.api_key');
        $model = config('forge.groq.model', 'llama-3.3-70b-versatile');

        if (empty($apiKey)) {
            throw new RuntimeException('GROQ_API_KEY is not configured.');
        }

        $response = Http::withToken($apiKey)
            ->timeout(60)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Groq request failed: '.$response->body());
        }

        return [
            'provider' => 'groq',
            'model' => $model,
            'content' => data_get($response->json(), 'choices.0.message.content', ''),
        ];
    }
}
