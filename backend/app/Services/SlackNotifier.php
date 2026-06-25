<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SlackNotifier
{
    public function send(string $message, array $blocks = []): bool
    {
        $webhook = config('forge.slack.webhook_url');

        if (empty($webhook)) {
            Log::info('Slack webhook not configured; skipping notification.', ['message' => $message]);

            return false;
        }

        $payload = ['text' => $message];

        if (! empty($blocks)) {
            $payload['blocks'] = $blocks;
        }

        $response = Http::post($webhook, $payload);

        return $response->successful();
    }

    public function notifyCardEvent(string $event, array $card, ?array $board = null): bool
    {
        $boardTitle = $board['title'] ?? 'Unknown board';
        $message = "*Forge Kanban* · {$event}\nBoard: *{$boardTitle}*\nCard: *{$card['title']}*";

        if (! empty($card['due_date'])) {
            $message .= "\nDue: {$card['due_date']}";
        }

        return $this->send($message);
    }
}
