<?php

use App\Http\Controllers\FacebookLeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// CSRF বাইপাস করে webhook রাউট
Route::withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->group(function () {
        Route::get('/facebook/webhook', [FacebookLeadController::class, 'verify']);
        Route::post('/facebook/webhook', [FacebookLeadController::class, 'webhook']);
    });
