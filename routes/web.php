<?php

use App\Http\Controllers\Admin\ApplicationManagerController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Rumah Inovasi BPS Kabupaten Kolaka Utara
|--------------------------------------------------------------------------
*/

// Halaman Utama Dashboard Rumah Inovasi
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/app/{application}/go', [PortalController::class, 'track'])->name('portal.track');

// Rute Autentikasi Super Admin (Tautan Rahasia Tersembunyi di Logo BPS)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Panel Pengelolaan Aplikasi Khusus Super Admin
Route::prefix('admin/applications')
    ->name('admin.applications.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [ApplicationManagerController::class, 'index'])->name('index');
        Route::post('/', [ApplicationManagerController::class, 'store'])->name('store');
        Route::put('/{application}', [ApplicationManagerController::class, 'update'])->name('update');
        Route::patch('/{application}/toggle', [ApplicationManagerController::class, 'toggle'])->name('toggle');
        Route::delete('/{application}', [ApplicationManagerController::class, 'destroy'])->name('destroy');
    });
