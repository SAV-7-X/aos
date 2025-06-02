<?php

use App\Livewire\Dashboard;
use App\Livewire\Auth\Login;
use App\Livewire\Users;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Guest routes (only accessible when not logged in)
Route::get('login', Login::class)->name('login');


// Logout route (accessible when logged in)
Route::post('logout', function() {
    Auth::logout();
    return redirect()->route('login');
})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
*/

// Regular user dashboard routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Dashboard home
    Route::get('dashboard', Dashboard::class)->name('dashboard');
});

// Admin-only routes
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->group(function () {
    // User management (admin only)
    Route::get('users', Users::class)->name('users');
});

// Redirect root to dashboard if authenticated, otherwise to login
Route::get('/', function () {
    return Auth::check() 
        ? redirect()->route('dashboard') 
        : redirect()->route('login');
});