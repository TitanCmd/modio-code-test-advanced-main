<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ModController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [AuthController::class, 'token']);

Route::get('/health', fn () => response()->json(['ok' => true]));

Route::get('games', [GameController::class, 'browse']);
Route::get('games/{game}', [GameController::class, 'read']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('games', [GameController::class, 'create']);
    Route::put('games/{game}', [GameController::class, 'update']);
    Route::delete('games/{game}', [GameController::class, 'delete']);

    Route::post('games/{game}/mods', [ModController::class, 'create']);
    Route::put('games/{game}/mods/{mod}', [ModController::class, 'update'])->middleware('mod.belongs.to.game');
    Route::delete('games/{game}/mods/{mod}', [ModController::class, 'delete'])->middleware('mod.belongs.to.game');
});

Route::get('games/{game}/mods', [ModController::class, 'browse']);
Route::get('games/{game}/mods/{mod}', [ModController::class, 'read'])->middleware('mod.belongs.to.game');
