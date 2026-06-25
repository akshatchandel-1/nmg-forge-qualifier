<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$base = 'http://127.0.0.1:8000/api';
$results = [];
$boardId = 1;
$listId = null;
$cardId = null;
$tagId = null;
$memberId = null;
$createdBoardId = null;

function request(string $method, string $url, ?array $body = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
        CURLOPT_TIMEOUT => 30,
    ]);

    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'status' => $status,
        'body' => json_decode($response ?: 'null', true),
        'raw' => $response,
    ];
}

function record(array &$results, string $name, array $response, array $expect = []): void
{
    $ok = $response['status'] >= 200 && $response['status'] < 300;
    if (isset($expect['status'])) {
        $ok = $response['status'] === $expect['status'];
    }

    $results[] = [
        'endpoint' => $name,
        'status' => $response['status'],
        'ok' => $ok,
    ];
}

$board = request('GET', "$base/boards");
record($results, 'GET /api/boards', $board);
if (! empty($board['body']['data'][0]['id'])) {
    $boardId = $board['body']['data'][0]['id'];
}

$showBoard = request('GET', "$base/boards/$boardId");
record($results, "GET /api/boards/$boardId", $showBoard);
$listId = $showBoard['body']['data']['lists'][0]['id'] ?? null;
$cardId = $showBoard['body']['data']['lists'][0]['cards'][0]['id'] ?? null;
$tagId = $showBoard['body']['data']['tags'][0]['id'] ?? null;
$memberId = $showBoard['body']['data']['members'][0]['id'] ?? null;

$createBoard = request('POST', "$base/boards", [
    'title' => 'Verification Board',
    'description' => 'Created during API verification',
    'color' => '#14b8a6',
]);
record($results, 'POST /api/boards', $createBoard, ['status' => 201]);
$createdBoardId = $createBoard['body']['data']['id'] ?? null;

$updateBoard = request('PATCH', "$base/boards/$boardId", ['title' => 'NMG Forge Sprint Board']);
record($results, "PATCH /api/boards/$boardId", $updateBoard);

$createList = request('POST', "$base/boards/$boardId/lists", ['title' => 'Verify List']);
record($results, "POST /api/boards/$boardId/lists", $createList, ['status' => 201]);
$verifyListId = $createList['body']['data']['id'] ?? null;

$updateList = request('PATCH', "$base/lists/$verifyListId", ['title' => 'Verified List']);
record($results, "PATCH /api/lists/$verifyListId", $updateList);

$createCard = request('POST', "$base/lists/$listId/cards", [
    'title' => 'Verification Card',
    'description' => 'API test card',
    'member_id' => $memberId,
    'due_date' => date('Y-m-d', strtotime('+2 days')),
    'tag_ids' => $tagId ? [$tagId] : [],
]);
record($results, "POST /api/lists/$listId/cards", $createCard, ['status' => 201]);
$verifyCardId = $createCard['body']['data']['id'] ?? null;

$updateCard = request('PATCH', "$base/cards/$verifyCardId", [
    'title' => 'Verification Card Updated',
    'board_list_id' => $verifyListId,
]);
record($results, "PATCH /api/cards/$verifyCardId", $updateCard);

$tags = request('GET', "$base/boards/$boardId/tags");
record($results, "GET /api/boards/$boardId/tags", $tags);

$createTag = request('POST', "$base/boards/$boardId/tags", ['name' => 'verify', 'color' => '#f97316']);
record($results, "POST /api/boards/$boardId/tags", $createTag, ['status' => 201]);
$verifyTagId = $createTag['body']['data']['id'] ?? null;

$updateTag = request('PATCH', "$base/tags/$verifyTagId", ['name' => 'verified']);
record($results, "PATCH /api/tags/$verifyTagId", $updateTag);

$members = request('GET', "$base/members");
record($results, 'GET /api/members', $members);

$createMember = request('POST', "$base/members", [
    'name' => 'Verify Bot',
    'email' => 'verify-'.time().'@nmg.labs',
    'role' => 'agent',
]);
record($results, 'POST /api/members', $createMember, ['status' => 201]);
$verifyMemberId = $createMember['body']['data']['id'] ?? null;

$attachMember = request('POST', "$base/boards/$boardId/members/$verifyMemberId", ['role' => 'agent']);
record($results, "POST /api/boards/$boardId/members/$verifyMemberId", $attachMember);

$detachMember = request('DELETE', "$base/boards/$boardId/members/$verifyMemberId");
record($results, "DELETE /api/boards/$boardId/members/$verifyMemberId", $detachMember);

$providers = request('GET', "$base/ai/providers");
record($results, 'GET /api/ai/providers', $providers);

$aiSummarize = request('POST', "$base/cards/$cardId/ai/summarize", ['provider' => 'gemini']);
record($results, "POST /api/cards/$cardId/ai/summarize", $aiSummarize, ['status' => 503]);

$aiPlan = request('POST', "$base/boards/$boardId/ai/plan", [
    'goal' => 'Ship qualifier verification',
    'provider' => 'gemini',
]);
record($results, "POST /api/boards/$boardId/ai/plan", $aiPlan, ['status' => 503]);

$slackStatus = request('GET', "$base/slack/status");
record($results, 'GET /api/slack/status', $slackStatus);

$slackNotify = request('POST', "$base/slack/notify", ['message' => 'Forge verification ping']);
record($results, 'POST /api/slack/notify', $slackNotify);

$slackDigest = request('POST', "$base/boards/$boardId/slack/digest");
record($results, "POST /api/boards/$boardId/slack/digest", $slackDigest);

$manifest = request('GET', "$base/agent/manifest");
record($results, 'GET /api/agent/manifest', $manifest);

$agentBoards = request('GET', "$base/agent/boards");
record($results, 'GET /api/agent/boards', $agentBoards);

$agentShow = request('GET', "$base/agent/boards/$boardId");
record($results, "GET /api/agent/boards/$boardId", $agentShow);

$agentCreate = request('POST', "$base/agent/cards", [
    'board_list_id' => $listId,
    'title' => 'Agent Verification Card',
]);
record($results, 'POST /api/agent/cards', $agentCreate, ['status' => 201]);
$agentCardId = $agentCreate['body']['data']['id'] ?? null;

$agentMove = request('PATCH', "$base/agent/cards/$agentCardId/move", [
    'board_list_id' => $verifyListId,
]);
record($results, "PATCH /api/agent/cards/$agentCardId/move", $agentMove);

$statusReport = request('GET', "$base/agent/boards/$boardId/status-report");
record($results, "GET /api/agent/boards/$boardId/status-report", $statusReport);

$health = request('GET', "$base/health");
record($results, 'GET /api/health', $health);

if ($verifyCardId) {
    $deleteCard = request('DELETE', "$base/cards/$verifyCardId");
    record($results, "DELETE /api/cards/$verifyCardId", $deleteCard);
}

if ($agentCardId) {
    record($results, "DELETE /api/cards/$agentCardId", request('DELETE', "$base/cards/$agentCardId"));
}

if ($verifyTagId) {
    record($results, "DELETE /api/tags/$verifyTagId", request('DELETE', "$base/tags/$verifyTagId"));
}

if ($verifyListId) {
    record($results, "DELETE /api/lists/$verifyListId", request('DELETE', "$base/lists/$verifyListId"));
}

if ($createdBoardId) {
    record($results, "DELETE /api/boards/$createdBoardId", request('DELETE', "$base/boards/$createdBoardId"));
}

if ($verifyMemberId) {
    // no delete endpoint for members; left in DB intentionally
}

$passed = count(array_filter($results, fn ($r) => $r['ok']));
$failed = array_values(array_filter($results, fn ($r) => ! $r['ok']));

echo json_encode([
    'summary' => [
        'total' => count($results),
        'passed' => $passed,
        'failed' => count($failed),
    ],
    'failed' => $failed,
    'results' => $results,
], JSON_PRETTY_PRINT);
