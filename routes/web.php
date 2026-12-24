<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

// ── Publik ──────────────────────────────────────────────
Route::get('/', [HomeController::class, 'home'])->name('home');

// Alias URL informasional modul → halaman publik masing-masing
Route::redirect('/info/terminal', '/terminal')->name('info.terminal');
Route::redirect('/info/parkir', '/parkir')->name('info.parkir');
Route::redirect('/info/lalin', '/lalin')->name('info.lalin');
Route::redirect('/transparansi', '/publik/transparansi')->name('transparansi');

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');

// ── Admin (wajib login) ─────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
});

// ── Modul (file per modul di routes/modules/) ────────────
foreach (glob(__DIR__ . '/modules/*.php') as $moduleRoutes) {
    require $moduleRoutes;
}
