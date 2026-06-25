<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\Member;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function manifest(): JsonResponse
    {
        return response()->json([
            'data' => [
                'name' => 'NMG Forge Kanban',
                'version' => '1.0.0',
                'integrations' => ['openclaw', 'hermes', 'slack'],
                'providers' => ['gemini', 'groq', 'ollama'],
                'tools' => [
                    'kanban_list_boards',
                    'kanban_show_board',
                    'kanban_create_card',
                    'kanban_move_card',
                    'kanban_assign_member',
                    'kanban_add_tag',
                    'kanban_status_report',
                ],
            ],
        ]);
    }

    public function listBoards(): JsonResponse
    {
        $boards = Board::withCount('lists')->get(['id', 'title', 'description', 'color']);

        return response()->json(['data' => $boards]);
    }

    public function showBoard(Board $board): JsonResponse
    {
        $board->load(['lists.cards.assignee', 'lists.cards.tags', 'members', 'tags']);

        return response()->json(['data' => $board]);
    }

    public function createCard(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'board_list_id' => ['required', 'exists:board_lists,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'member_id' => ['nullable', 'exists:members,id'],
            'due_date' => ['nullable', 'date'],
            'tag_ids' => ['nullable', 'array'],
        ]);

        $list = BoardList::findOrFail($validated['board_list_id']);
        $position = ($list->cards()->max('position') ?? -1) + 1;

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

        return response()->json(['data' => $card->load(['assignee', 'tags'])], 201);
    }

    public function moveCard(Request $request, Card $card): JsonResponse
    {
        $validated = $request->validate([
            'board_list_id' => ['required', 'exists:board_lists,id'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);

        $card->update([
            'board_list_id' => $validated['board_list_id'],
            'position' => $validated['position'] ?? (($card->list->cards()->max('position') ?? -1) + 1),
        ]);

        return response()->json(['data' => $card->fresh(['assignee', 'tags', 'list'])]);
    }

    public function statusReport(Board $board): JsonResponse
    {
        $board->load(['lists.cards.assignee', 'lists.cards.tags', 'members']);

        $report = [
            'board' => $board->only(['id', 'title', 'description']),
            'summary' => [
                'lists' => $board->lists->count(),
                'cards' => $board->lists->sum(fn ($list) => $list->cards->count()),
                'members' => $board->members->count(),
                'overdue_cards' => $board->lists
                    ->flatMap->cards
                    ->filter(fn ($card) => $card->due_date && $card->due_date->isPast())
                    ->count(),
            ],
            'lists' => $board->lists->map(fn ($list) => [
                'id' => $list->id,
                'title' => $list->title,
                'cards' => $list->cards->map(fn ($card) => [
                    'id' => $card->id,
                    'title' => $card->title,
                    'due_date' => $card->due_date,
                    'assignee' => $card->assignee?->name,
                    'tags' => $card->tags->pluck('name'),
                ]),
            ]),
            'members' => $board->members->map->only(['id', 'name', 'email', 'role']),
        ];

        return response()->json(['data' => $report]);
    }
}
