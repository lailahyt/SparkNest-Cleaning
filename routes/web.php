<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::post('/quote-requests', [QuoteRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('quote-requests.store');
