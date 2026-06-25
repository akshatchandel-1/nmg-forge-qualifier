<?php

return [
    'default_ai_provider' => env('AI_PROVIDER', 'gemini'),

    'api_token' => env('FORGE_API_TOKEN'),

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-2.0-flash'),
    ],

    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
        'model' => env('GROQ_MODEL', 'llama-3.3-70b-versatile'),
    ],

    'ollama' => [
        'base_url' => env('OLLAMA_BASE_URL', 'http://127.0.0.1:11434'),
        'model' => env('OLLAMA_MODEL', 'llama3.2'),
    ],

    'slack' => [
        'webhook_url' => env('SLACK_WEBHOOK_URL'),
        'bot_token' => env('SLACK_BOT_TOKEN'),
        'signing_secret' => env('SLACK_SIGNING_SECRET'),
        'default_channel' => env('SLACK_DEFAULT_CHANNEL', '#forge-kanban'),
    ],

    'openclaw' => [
        'base_url' => env('OPENCLAW_BASE_URL', 'http://127.0.0.1:8787'),
        'plugin_name' => 'nmg-forge-kanban',
    ],

    'hermes' => [
        'base_url' => env('HERMES_BASE_URL', 'http://127.0.0.1:8000'),
        'kanban_sync' => env('HERMES_KANBAN_SYNC', true),
    ],
];
