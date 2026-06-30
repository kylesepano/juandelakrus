<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BattleController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\QuestController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/game', [GameController::class, 'index']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/player', [GameController::class, 'player']);
    Route::post('/shop/buy', [GameController::class, 'buy']);
    Route::post('/battles', [BattleController::class, 'start']);
    Route::post('/battles/{battle}/act', [BattleController::class, 'act']);
    Route::post('/quests/{quest}/accept', [QuestController::class, 'accept']);
    Route::post('/quests/{quest}/complete', [QuestController::class, 'complete']);
});

Route::middleware(['auth:sanctum', 'can:admin'])->prefix('admin')->group(function () {
    Route::get('/{type}', [AdminController::class, 'index']);
    Route::post('/{type}', [AdminController::class, 'store']);
    Route::patch('/{type}/{id}', [AdminController::class, 'update']);
    Route::delete('/{type}/{id}', [AdminController::class, 'destroy']);
});
