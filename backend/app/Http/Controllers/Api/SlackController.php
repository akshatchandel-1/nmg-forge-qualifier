<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Services\SlackNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SlackController extends Controller
{
    public function __construct(private readonly SlackNotifier $slack) {}

    public function status(): JsonResponse
    {
        return response()->json([
            'data' => [
                'configured' => ! empty(config('forge.slack.webhook_url')),
                'channel' => config('forge.slack.default_channel'),
            ],
        ]);
    }

    public function notify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $sent = $this->slack->send($validated['message']);

        return response()->json(['data' => ['sent' => $sent]]);
    }

    public function boardDigest(Board $board): JsonResponse
    {
        $board->load(['lists.cards']);

        $totalCards = $board->lists->sum(fn ($list) => $list->cards->count());
        $overdue = $board->lists
            ->flatMap->cards
            ->filter(fn ($card) => $card->due_date && $card->due_date->isPast())
            ->count();

        $message = "*Forge Board Digest*\n"
            ."Board: *{$board->title}*\n"
            ."Lists: {$board->lists->count()}\n"
            ."Cards: {$totalCards}\n"
            ."Overdue: {$overdue}";

        $sent = $this->slack->send($message);

        return response()->json(['data' => ['sent' => $sent, 'message' => $message]]);
    }
}
