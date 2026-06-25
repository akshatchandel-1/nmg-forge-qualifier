<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\Card;
use App\Services\Ai\AiProviderManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AiController extends Controller
{
    public function __construct(private readonly AiProviderManager $ai) {}

    public function providers(): JsonResponse
    {
        return response()->json(['data' => $this->ai->availableProviders()]);
    }

    public function summarizeCard(Request $request, Card $card): JsonResponse
    {
        $validated = $request->validate([
            'provider' => ['nullable', 'in:gemini,groq,ollama'],
        ]);

        $card->load(['assignee', 'tags', 'list.board']);

        $prompt = <<<PROMPT
Summarize this Kanban card in 2-3 bullet points and suggest one next action.

Board: {$card->list->board->title}
List: {$card->list->title}
Title: {$card->title}
Description: {$card->description}
Due date: {$card->due_date}
Assignee: {$card->assignee?->name}
Tags: {$card->tags->pluck('name')->join(', ')}
PROMPT;

        try {
            $result = $this->ai->complete($prompt, $validated['provider'] ?? null);
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        }

        return response()->json(['data' => $result]);
    }

    public function generateBoardPlan(Request $request, Board $board): JsonResponse
    {
        $validated = $request->validate([
            'goal' => ['required', 'string', 'max:2000'],
            'provider' => ['nullable', 'in:gemini,groq,ollama'],
        ]);

        $prompt = <<<PROMPT
You are a Kanban planning assistant for NMG Forge.

Board: {$board->title}
Goal: {$validated['goal']}

Return JSON with this shape:
{
  "lists": [{"title": "...", "cards": [{"title": "...", "description": "...", "due_in_days": 3, "tags": ["..."]}]}]
}

Keep it practical for a one-day sprint. Max 4 lists and 3 cards per list.
PROMPT;

        try {
            $result = $this->ai->complete($prompt, $validated['provider'] ?? null);
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        }

        return response()->json(['data' => $result]);
    }
}
