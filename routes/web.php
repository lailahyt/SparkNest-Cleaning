<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\ServiceController;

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

        // Kelola layanan: tanpa rute hapus (layanan hanya dinonaktifkan).
        Route::get('services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('services/{service}/edit', [ServiceController::class, 'edit'])
            ->whereNumber('service')->name('services.edit');
        Route::put('services/{service}', [ServiceController::class, 'update'])
            ->whereNumber('service')->name('services.update');
        Route::patch('services/{service}/toggle', [ServiceController::class, 'toggle'])
            ->whereNumber('service')->name('services.toggle');

        Route::post('logout', [AdminAuthController::class, 'destroy'])->name('logout');
    });
});
