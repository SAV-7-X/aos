<?php

use App\Livewire\Dashboard;
use App\Livewire\Auth\Login;
use App\Livewire\Users;
use App\Livewire\UserProfile;
use App\Livewire\Games;
use App\Http\Middleware\AdminMiddleware;
use App\Livewire\Visitor;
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
    
    // User profile page
    Route::get("user-profile/{id}", UserProfile::class)->name('user.profile');
});

// Admin-only routes
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->group(function () {
    // User management (admin only)
    Route::get('users', Users::class)->name('users');
    Route::get('visitors', Visitor::class)->name('visitors');
    
    // Games management
    Route::get('games', Games::class)->name('games');
});

// Redirect root to dashboard if authenticated, otherwise to login
Route::get('/', function () {
    return Auth::check() 
        ? redirect()->route('dashboard') 
        : redirect()->route('login');
});