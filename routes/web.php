<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\InboxController;

Route::get('/', HomeController::class)->name('home');

Route::post('/quote-requests', [QuoteRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('quote-requests.store');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
| Semua rute admin berikutnya (requests, services) ditaruh di grup "auth".
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('login', [AdminAuthController::class, 'store'])
            ->middleware('throttle:10,1') // lapisan kedua: batas per IP
            ->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', fn() => redirect()->route('admin.requests.index'))->name('home');

        Route::get('requests', [InboxController::class, 'index'])->name('requests.index');
        Route::patch('requests/bulk-status', [InboxController::class, 'bulkStatus'])
            ->name('requests.bulk-status');
        Route::get('requests/{quoteRequest}', [InboxController::class, 'show'])
            ->whereNumber('quoteRequest')->name('requests.show');
        Route::patch('requests/{quoteRequest}/status', [InboxController::class, 'updateStatus'])
            ->whereNumber('quoteRequest')->name('requests.status');

        Route::post('logout', [AdminAuthController::class, 'destroy'])->name('logout');
    });
});
