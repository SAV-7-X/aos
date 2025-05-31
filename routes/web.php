<?php

use App\Livewire\Dashboard;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;


Route::get('dashboard' , Dashboard::class);
Route::get('login' , Login::class);