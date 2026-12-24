<?php

use App\Http\Controllers\Pkb\DashboardController;
use App\Http\Controllers\Pkb\PegawaiController;
use App\Http\Controllers\Pkb\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modul PKB — Pengujian Kendaraan Bermotor (port dari modules/pkb/)
|--------------------------------------------------------------------------
| Publik : /pkb, about, contact, courses, events, cek-status, pengajuan,
|          riwayat (fragmen modal).
| Admin  : dashboard, cetak, status, hapus, edit, pegawai CRUD, proses.
*/

// ── Publik ──────────────────────────────────────────────
Route::get('/pkb', [PublicController::class, 'index'])->name('pkb.index');
Route::get('/pkb/about', [PublicController::class, 'about'])->name('pkb.about');
Route::get('/pkb/contact', [PublicController::class, 'contact'])->name('pkb.contact');
Route::post('/pkb/contact', [PublicController::class, 'contactSubmit'])
    ->middleware('throttle:10,1')->name('pkb.contact.submit');
Route::get('/pkb/courses', [PublicController::class, 'courses'])->name('pkb.courses');
Route::get('/pkb/events', [PublicController::class, 'events'])->name('pkb.events');
Route::match(['get', 'post'], '/pkb/cek-status', [PublicController::class, 'cekStatus'])
    ->middleware('throttle:30,1')->name('pkb.cek-status');
Route::get('/pkb/pengajuan', [PublicController::class, 'pengajuan'])->name('pkb.pengajuan');
Route::post('/pkb/pengajuan', [PublicController::class, 'pengajuan'])
    ->middleware('throttle:10,1')->name('pkb.pengajuan.submit');
Route::get('/pkb/riwayat', [PublicController::class, 'riwayat'])
    ->middleware('throttle:60,1')->name('pkb.riwayat');

// ── Admin PKB (wajib login) ─────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/pkb/dashboard', [DashboardController::class, 'dashboard'])->name('pkb.dashboard');
    Route::get('/pkb/cetak', [DashboardController::class, 'cetak'])->name('pkb.cetak');
    Route::post('/pkb/status', [DashboardController::class, 'status'])->name('pkb.status');
    Route::match(['get', 'post', 'delete'], '/pkb/hapus', [DashboardController::class, 'hapus'])->name('pkb.hapus');
    Route::match(['get', 'post'], '/pkb/edit', [DashboardController::class, 'edit'])->name('pkb.edit');

    // Data Pegawai PKB (trainers.php / tambah_pegawai.php / edit_pegawai.php / proses.php)
    Route::get('/pkb/pegawai', [PegawaiController::class, 'index'])->name('pkb.pegawai');
    Route::get('/pkb/tambah-pegawai', [PegawaiController::class, 'create'])->name('pkb.tambah-pegawai');
    Route::get('/pkb/edit-pegawai', [PegawaiController::class, 'edit'])->name('pkb.edit-pegawai');
    Route::match(['get', 'post', 'delete'], '/pkb/proses', [PegawaiController::class, 'proses'])->name('pkb.proses');
});
