<?php

use App\Http\Controllers\BossController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WeaknessController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Homapage
Route::get('/', function () {
    if (auth::check()) {
        return redirect('/bosses');
    }
    return redirect('/login');
});


// login/logout
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// register
Route::get('/register', [AuthController::class, 'registerIndex']);
Route::post('/register', [AuthController::class, 'register']);

// home



// weaknesses
Route::get('/weaknesses', [WeaknessController::class, 'weaknessesIndex']);
Route::get('/weaknesses/{id}', [WeaknessController::class, 'weaknessesShow']);

// about page
Route::get('/about', [PageController::class, 'about']);

// Bosses
Route::middleware('auth.message')->group(function () {
    Route::get('/bosses', [BossController::class, 'index']);
    Route::get('/bosses/create', [BossController::class, 'create']);
    Route::post('/bosses', [BossController::class, 'store']);
    Route::get('/bosses/{id}', [BossController::class, 'show']);
    Route::get('/bosses/{id}/edit', [BossController::class, 'edit']);
    Route::patch('/bosses/{id}', [BossController::class, 'update']);
    Route::delete('/bosses/{id}', [BossController::class, 'delete']);
});



