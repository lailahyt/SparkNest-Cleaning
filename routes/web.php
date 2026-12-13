<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteRequestController;
use Illuminate\Support\Facades\Route;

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

        // Halaman sementara, diganti controller sungguhan di langkah berikutnya.
        Route::get('requests', fn() => view('admin.requests.index'))->name('requests.index');

        Route::post('logout', [AdminAuthController::class, 'destroy'])->name('logout');
    });
});
