<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardList;
use App\Models\Card;
use App\Services\SlackNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function __construct(private readonly SlackNotifier $slack) {}

    public function store(Request $request, BoardList $list): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'member_id' => ['nullable', 'exists:members,id'],
            'due_date' => ['nullable', 'date'],
            'position' => ['nullable', 'integer', 'min:0'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ]);

        $position = $validated['position']
            ?? (($list->cards()->max('position') ?? -1) + 1);

        $card = $list->cards()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'member_id' => $validated['member_id'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'position' => $position,
        ]);

        if (! empty($validated['tag_ids'])) {
            $card->tags()->sync($validated['tag_ids']);
        }

        $card->load(['assignee', 'tags', 'list.board']);
        $this->slack->notifyCardEvent('Card created', $card->toArray(), $card->list->board->toArray());

        return response()->json(['data' => $card], 201);
    }

    public function update(Request $request, Card $card): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'board_list_id' => ['sometimes', 'exists:board_lists,id'],
            'member_id' => ['nullable', 'exists:members,id'],
            'due_date' => ['nullable', 'date'],
            'position' => ['sometimes', 'integer', 'min:0'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ]);

        $card->update(collect($validated)->except('tag_ids')->all());

        if (array_key_exists('tag_ids', $validated)) {
            $card->tags()->sync($validated['tag_ids'] ?? []);
        }

        $card->load(['assignee', 'tags', 'list.board']);
        $this->slack->notifyCardEvent('Card updated', $card->toArray(), $card->list->board->toArray());

        return response()->json(['data' => $card]);
    }

    public function destroy(Card $card): JsonResponse
    {
        $card->delete();

        return response()->json(null, 204);
    }
}
