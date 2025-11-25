<?php

use App\Http\Controllers\BossController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BossController::class, 'index']);
Route::get('/bosses', [BossController::class, 'index']);
Route::get('/bosses/create', [BossController::class, 'create']);
Route::get('/bosses/about', [BossController::class, 'about']);
Route::post('/bosses', [BossController::class, 'store']);
Route::get('/bosses/{id}', [BossController::class, 'show']);
Route::get('/bosses/{id}/edit', [BossController::class, 'edit']);
Route::patch('/bosses/{id}', [BossController::class, 'update']);
Route::delete('/bosses/{id}', [BossController::class, 'delete']);
