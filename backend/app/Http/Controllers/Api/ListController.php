<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\BoardList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListController extends Controller
{
    public function store(Request $request, Board $board): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);

        $position = $validated['position']
            ?? (($board->lists()->max('position') ?? -1) + 1);

        $list = $board->lists()->create([
            'title' => $validated['title'],
            'position' => $position,
        ]);

        return response()->json(['data' => $list], 201);
    }

    public function update(Request $request, BoardList $list): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'position' => ['sometimes', 'integer', 'min:0'],
        ]);

        $list->update($validated);

        return response()->json(['data' => $list->fresh()]);
    }

    public function destroy(BoardList $list): JsonResponse
    {
        $list->delete();

        return response()->json(null, 204);
    }
}
