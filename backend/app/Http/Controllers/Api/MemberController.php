<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Member::orderBy('name')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:members,email'],
            'avatar' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:50'],
        ]);

        $member = Member::create($validated);

        return response()->json(['data' => $member], 201);
    }

    public function attach(Request $request, Board $board, Member $member): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['nullable', 'string', 'max:50'],
        ]);

        $board->members()->syncWithoutDetaching([
            $member->id => ['role' => $validated['role'] ?? 'member'],
        ]);

        return response()->json(['data' => $board->load('members')]);
    }

    public function detach(Board $board, Member $member): JsonResponse
    {
        $board->members()->detach($member->id);

        return response()->json(['data' => $board->load('members')]);
    }
}
