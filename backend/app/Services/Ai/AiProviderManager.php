<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiProviderManager
{
    public function __construct(
        private readonly GeminiService $gemini,
        private readonly GroqService $groq,
        private readonly OllamaService $ollama,
    ) {}

    public function complete(string $prompt, ?string $provider = null): array
    {
        $provider = $provider ?? config('forge.default_ai_provider', 'gemini');

        return match ($provider) {
            'gemini' => $this->gemini->complete($prompt),
            'groq' => $this->groq->complete($prompt),
            'ollama' => $this->ollama->complete($prompt),
            default => throw new RuntimeException("Unsupported AI provider: {$provider}"),
        };
    }

    public function availableProviders(): array
    {
        return [
            'gemini' => [
                'name' => 'Google Gemini',
                'configured' => ! empty(config('forge.gemini.api_key')),
            ],
            'groq' => [
                'name' => 'Groq',
                'configured' => ! empty(config('forge.groq.api_key')),
            ],
            'ollama' => [
                'name' => 'Ollama',
                'configured' => true,
            ],
        ];
    }
}
