<?php

use App\Http\Controllers\Api\AgentController;
use App\Http\Controllers\Api\AiController;
use App\Http\Controllers\Api\BoardController;
use App\Http\Controllers\Api\CardController;
use App\Http\Controllers\Api\ListController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\SlackController;
use App\Http\Controllers\Api\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok', 'service' => 'nmg-forge-kanban']));

Route::apiResource('boards', BoardController::class);
Route::post('boards/{board}/lists', [ListController::class, 'store']);
Route::patch('lists/{list}', [ListController::class, 'update']);
Route::delete('lists/{list}', [ListController::class, 'destroy']);

Route::post('lists/{list}/cards', [CardController::class, 'store']);
Route::patch('cards/{card}', [CardController::class, 'update']);
Route::delete('cards/{card}', [CardController::class, 'destroy']);

Route::get('boards/{board}/tags', [TagController::class, 'index']);
Route::post('boards/{board}/tags', [TagController::class, 'store']);
Route::patch('tags/{tag}', [TagController::class, 'update']);
Route::delete('tags/{tag}', [TagController::class, 'destroy']);

Route::get('members', [MemberController::class, 'index']);
Route::post('members', [MemberController::class, 'store']);
Route::post('boards/{board}/members/{member}', [MemberController::class, 'attach']);
Route::delete('boards/{board}/members/{member}', [MemberController::class, 'detach']);

Route::get('ai/providers', [AiController::class, 'providers']);
Route::post('cards/{card}/ai/summarize', [AiController::class, 'summarizeCard']);
Route::post('boards/{board}/ai/plan', [AiController::class, 'generateBoardPlan']);

Route::get('slack/status', [SlackController::class, 'status']);
Route::post('slack/notify', [SlackController::class, 'notify']);
Route::post('boards/{board}/slack/digest', [SlackController::class, 'boardDigest']);

Route::prefix('agent')->group(function () {
    Route::get('manifest', [AgentController::class, 'manifest']);
    Route::get('boards', [AgentController::class, 'listBoards']);
    Route::get('boards/{board}', [AgentController::class, 'showBoard']);
    Route::post('cards', [AgentController::class, 'createCard']);
    Route::patch('cards/{card}/move', [AgentController::class, 'moveCard']);
    Route::get('boards/{board}/status-report', [AgentController::class, 'statusReport']);
});
