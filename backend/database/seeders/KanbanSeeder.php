<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\Member;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class KanbanSeeder extends Seeder
{
    public function run(): void
    {
        $members = collect([
            ['name' => 'Alex Builder', 'email' => 'alex@nmg.labs', 'role' => 'lead'],
            ['name' => 'Sam Agent', 'email' => 'sam@nmg.labs', 'role' => 'agent'],
            ['name' => 'Jordan Ops', 'email' => 'jordan@nmg.labs', 'role' => 'member'],
        ])->map(fn ($data) => Member::create($data));

        $board = Board::create([
            'title' => 'NMG Forge Sprint Board',
            'description' => 'Edition 1 qualifier demo board with boards, lists, cards, tags, members, and due dates.',
            'color' => '#6366f1',
        ]);

        $board->members()->attach($members->pluck('id')->mapWithKeys(fn ($id, $index) => [
            $id => ['role' => $members[$index]->role],
        ]));

        $tags = collect([
            ['name' => 'backend', 'color' => '#3b82f6'],
            ['name' => 'frontend', 'color' => '#22c55e'],
            ['name' => 'ai', 'color' => '#a855f7'],
            ['name' => 'urgent', 'color' => '#ef4444'],
        ])->map(fn ($data) => $board->tags()->create($data));

        $todo = $board->lists()->create(['title' => 'To Do', 'position' => 0]);
        $doing = $board->lists()->create(['title' => 'In Progress', 'position' => 1]);
        $done = $board->lists()->create(['title' => 'Done', 'position' => 2]);

        $cardOne = $todo->cards()->create([
            'title' => 'Wire Laravel API for boards',
            'description' => 'Expose REST endpoints for boards, lists, cards, tags, and members.',
            'position' => 0,
            'member_id' => $members[0]->id,
            'due_date' => now()->addDays(2),
        ]);
        $cardOne->tags()->attach([$tags[0]->id, $tags[2]->id]);

        $cardTwo = $todo->cards()->create([
            'title' => 'Build React Kanban UI',
            'description' => 'Drag-and-drop board with due dates and tag chips.',
            'position' => 1,
            'member_id' => $members[1]->id,
            'due_date' => now()->addDays(3),
        ]);
        $cardTwo->tags()->attach([$tags[1]->id]);

        $cardThree = $doing->cards()->create([
            'title' => 'Connect OpenClaw + Hermes agents',
            'description' => 'Agent API for status reports and card automation.',
            'position' => 0,
            'member_id' => $members[2]->id,
            'due_date' => now()->addDay(),
        ]);
        $cardThree->tags()->attach([$tags[2]->id, $tags[3]->id]);

        $done->cards()->create([
            'title' => 'Initialize SQLite database',
            'description' => 'Migrations and seed data for demo sprint.',
            'position' => 0,
            'member_id' => $members[0]->id,
            'due_date' => now()->subDay(),
        ]);
    }
}
