<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OllamaService
{
    public function complete(string $prompt): array
    {
        $baseUrl = rtrim(config('forge.ollama.base_url', 'http://127.0.0.1:11434'), '/');
        $model = config('forge.ollama.model', 'llama3.2');

        $response = Http::timeout(120)->post("{$baseUrl}/api/generate", [
            'model' => $model,
            'prompt' => $prompt,
            'stream' => false,
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('Ollama request failed: '.$response->body());
        }

        return [
            'provider' => 'ollama',
            'model' => $model,
            'content' => data_get($response->json(), 'response', ''),
        ];
    }
}
