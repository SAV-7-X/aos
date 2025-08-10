<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Portfolio\VisitorController;

Route::prefix('portfolio')->group(function () {
    Route::post('/check-visitor', [VisitorController::class, 'checkVisitor']);
    Route::post('/add-visitor', [VisitorController::class, 'addVisitor']);
    Route::post('/send-mail' , [VisitorController::class , 'mail' ]);
});
