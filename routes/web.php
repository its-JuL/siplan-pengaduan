<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Pelapor;
use App\Http\Controllers\Petugas;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Struktur route
|--------------------------------------------------------------------------
| - guest        : login & registrasi pelapor
| - auth         : logout, /dashboard (redirect sesuai role)
| - role:admin   : /admin/...
| - role:petugas : /petugas/...
| - role:pelapor : /pelapor/...
| Pembatasan akses per-data (mis. kepemilikan pengaduan) ada di ComplaintPolicy.
*/

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // ------------------------------------------------------------ Administrator
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');

        Route::resource('users', Admin\UserController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->except('show');

        Route::get('/complaints', [Admin\ComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [Admin\ComplaintController::class, 'show'])->name('complaints.show');
        Route::patch('/complaints/{complaint}/assign', [Admin\ComplaintController::class, 'assign'])->name('complaints.assign');
    });

    // ------------------------------------------------------------ Petugas
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', Petugas\DashboardController::class)->name('dashboard');
        Route::get('/complaints', [Petugas\ComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [Petugas\ComplaintController::class, 'show'])->name('complaints.show');
        Route::post('/complaints/{complaint}/updates', [Petugas\ComplaintController::class, 'storeUpdate'])->name('complaints.updates.store');
    });

    // ------------------------------------------------------------ Pelapor
    Route::middleware('role:pelapor')->prefix('pelapor')->name('pelapor.')->group(function () {
        Route::get('/dashboard', Pelapor\DashboardController::class)->name('dashboard');
        Route::get('/complaints', [Pelapor\ComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [Pelapor\ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [Pelapor\ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/{complaint}', [Pelapor\ComplaintController::class, 'show'])->name('complaints.show');
    });
});
