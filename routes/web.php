<?php

use App\Http\Controllers\BossController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// login
Route::get('/login', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);
// Homapage
Route::get('/', [BossController::class, 'index']);
// about page
Route::get('/about', [PageController::class, 'about']);

// Bosses
Route::get('/bosses', [BossController::class, 'index']);
Route::get('/bosses/create', [BossController::class, 'create']);
Route::post('/bosses', [BossController::class, 'store']);
Route::get('/bosses/{id}', [BossController::class, 'show']);
Route::get('/bosses/{id}/edit', [BossController::class, 'edit']);
Route::patch('/bosses/{id}', [BossController::class, 'update']);
Route::delete('/bosses/{id}', [BossController::class, 'delete']);


