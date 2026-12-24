<?php

use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\PublikController;
use Illuminate\Support\Facades\Route;

// ── Halaman Publik (port dari modules/publik/) ──────────
Route::get('/publik/tentang', [PublikController::class, 'tentang'])->name('publik.tentang');
Route::get('/publik/pegawai', [PublikController::class, 'pegawai'])->name('publik.pegawai');
Route::get('/publik/courses', [PublikController::class, 'courses'])->name('publik.courses');
Route::get('/publik/events', [PublikController::class, 'events'])->name('publik.events');
Route::get('/publik/kontak', [PublikController::class, 'kontak'])->name('publik.kontak');
Route::get('/publik/transparansi', [PublikController::class, 'transparansi'])->name('publik.transparansi');

// Endpoint AJAX jabatan — di kode lama wajib login (sim_require_login)
Route::post('/publik/get_jabatan', [PublikController::class, 'getJabatan'])
    ->middleware('auth')
    ->name('publik.get_jabatan');

// ── Form Kontak (port dari modules/forms/contact.php) ────
Route::post('/forms/contact', [ContactController::class, 'send'])->name('forms.contact');
