<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index(): JsonResponse
    {
        $boards = Board::withCount(['lists', 'members', 'tags'])->latest()->get();

        return response()->json(['data' => $boards]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:7'],
        ]);

        $board = Board::create($validated);

        return response()->json(['data' => $board], 201);
    }

    public function show(Board $board): JsonResponse
    {
        $board->load([
            'lists.cards.assignee',
            'lists.cards.tags',
            'members',
            'tags',
        ]);

        return response()->json(['data' => $board]);
    }

    public function update(Request $request, Board $board): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:7'],
        ]);

        $board->update($validated);

        return response()->json(['data' => $board->fresh()]);
    }

    public function destroy(Board $board): JsonResponse
    {
        $board->delete();

        return response()->json(null, 204);
    }
}
