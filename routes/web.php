<?php

use App\Http\Controllers\BossController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WeaknessController;
use App\Http\Controllers\BossJournalController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Homapage
Route::get('/', function () {
    if (auth::check()) {
        return redirect('/dashboard');
    }
    return redirect('/login');
});


// login/logout
Route::middleware('guest')->group(function () { 
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout']);

// register
Route::post('/register', [AuthController::class, 'register']);

// ---------------
// Public pages
// ---------------

// weaknesses
Route::get('/weaknesses', [WeaknessController::class, 'weaknessesIndex']);
Route::get('/weaknesses/{id}', [WeaknessController::class, 'weaknessesShow']);

// about page
Route::get('/about', [PageController::class, 'about']);

// Bosses (authenticated users only)
Route::middleware('auth.message')->group(function () {
    Route::get('/bosses', [BossController::class, 'index'])->name('bosses.index');
    Route::get('/bosses/{boss}', [BossController::class, 'show'])->whereNumber('boss');
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);
    Route::post('/bosses/{boss}/journal', [BossJournalController::class, 'storeOrUpdate'])->whereNumber('boss');
});

// Admin routes for managing bosses
Route::middleware(['auth.message', 'can:admin-only'])->group(function () {
    Route::get('/bosses/create', [BossController::class, 'create']);
    Route::post('/bosses', [BossController::class, 'store']);
    Route::get('/bosses/{boss}/edit', [BossController::class, 'edit'])->whereNumber('boss');
    Route::patch('/bosses/{boss}', [BossController::class, 'update'])->whereNumber('boss');
    Route::delete('/bosses/{boss}', [BossController::class, 'delete'])->whereNumber('boss');
});


