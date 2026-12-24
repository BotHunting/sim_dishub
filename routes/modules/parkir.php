<?php

use App\Http\Controllers\Parkir\DaftarKendaraanController;
use App\Http\Controllers\Parkir\DaftarParkirController;
use App\Http\Controllers\Parkir\GetPegawaiController;
use App\Http\Controllers\Parkir\KendaraanParkirController;
use App\Http\Controllers\Parkir\LokasiParkirController;
use App\Http\Controllers\Parkir\ParkirController;
use App\Http\Controllers\Parkir\ParkirIndexController;
use App\Http\Controllers\Parkir\ParkirInfoController;
use App\Http\Controllers\Parkir\ParkirLaporanController;
use App\Http\Controllers\Parkir\ParkirPengaturanBiayaController;
use App\Http\Controllers\Parkir\PembayaranController;
use App\Http\Controllers\Parkir\PetugasParkirController;
use App\Http\Controllers\Parkir\TampilParkirController;
use App\Http\Controllers\Parkir\TampilPetugasController;
use Illuminate\Support\Facades\Route;

// ── Publik (agent P1) ──

Route::get('/parkir/daftar-kendaraan', [DaftarKendaraanController::class, 'index'])->name('parkir.daftar-kendaraan');
Route::get('/parkir/tampil-parkir', [TampilParkirController::class, 'index'])->name('parkir.tampil-parkir');
Route::get('/parkir/daftar-parkir', [DaftarParkirController::class, 'index'])->name('parkir.daftar-parkir');
Route::get('/parkir/tampil-petugas', [TampilPetugasController::class, 'index'])->name('parkir.tampil-petugas');

// index.php → landing page publik modul parkir
Route::get('/parkir', [ParkirIndexController::class, 'index'])->name('parkir.index');

Route::middleware('auth')->group(function () {
    // ── CRUD & Pembayaran (agent P1) ──

    // daftar_lokasi.php — self-post GET+POST
    Route::match(['GET', 'POST'], '/parkir/daftar-lokasi', [LokasiParkirController::class, 'index'])->name('parkir.daftar-lokasi');
    Route::post('/parkir/proses-tambah-lokasi', [LokasiParkirController::class, 'storeRedirect'])->name('parkir.proses-tambah-lokasi');
    Route::get('/parkir/edit-lokasi', [LokasiParkirController::class, 'edit'])->name('parkir.edit-lokasi');
    Route::post('/parkir/edit-lokasi', [LokasiParkirController::class, 'update'])->name('parkir.edit-lokasi.update');
    Route::delete('/parkir/hapus-lokasi/{id}', [LokasiParkirController::class, 'destroy'])->name('parkir.hapus-lokasi');

    // tambah/edit/hapus parkir (lokasi lengkap)
    Route::get('/parkir/tambah-parkir', [ParkirController::class, 'create'])->name('parkir.tambah-parkir');
    Route::post('/parkir/tambah-parkir', [ParkirController::class, 'store'])->name('parkir.tambah-parkir.store');
    Route::get('/parkir/edit-parkir', [ParkirController::class, 'edit'])->name('parkir.edit-parkir');
    Route::post('/parkir/edit-parkir', [ParkirController::class, 'update'])->name('parkir.edit-parkir.update');
    Route::delete('/parkir/hapus-parkir/{id}', [ParkirController::class, 'destroy'])->name('parkir.hapus-parkir');

    // tambah/hapus kendaraan parkir
    Route::get('/parkir/tambah-kendaraan', [KendaraanParkirController::class, 'create'])->name('parkir.tambah-kendaraan');
    Route::post('/parkir/tambah-kendaraan', [KendaraanParkirController::class, 'store'])->name('parkir.tambah-kendaraan.store');
    Route::delete('/parkir/hapus-kendaraan/{id}', [KendaraanParkirController::class, 'destroy'])->name('parkir.hapus-kendaraan');

    // daftar/tambah/edit/hapus petugas parkir
    Route::get('/parkir/daftar-petugas', [PetugasParkirController::class, 'index'])->name('parkir.daftar-petugas');
    Route::post('/parkir/daftar-petugas', [PetugasParkirController::class, 'storeDariDaftar'])->name('parkir.daftar-petugas.store');
    Route::get('/parkir/tambah-petugas', [PetugasParkirController::class, 'create'])->name('parkir.tambah-petugas');
    Route::post('/parkir/tambah-petugas', [PetugasParkirController::class, 'store'])->name('parkir.tambah-petugas.store');
    Route::get('/parkir/edit-petugas', [PetugasParkirController::class, 'edit'])->name('parkir.edit-petugas');
    Route::post('/parkir/edit-petugas', [PetugasParkirController::class, 'update'])->name('parkir.edit-petugas.update');
    Route::delete('/parkir/hapus-petugas/{id}', [PetugasParkirController::class, 'destroy'])->name('parkir.hapus-petugas');

    // pembayaran.php + proses_pembayaran.php
    Route::get('/parkir/pembayaran', [PembayaranController::class, 'create'])->name('parkir.pembayaran');
    Route::post('/parkir/proses-pembayaran', [PembayaranController::class, 'store'])->name('parkir.proses-pembayaran');

    // get_pegawai.php → JSON lookup pegawai
    Route::post('/parkir/get-pegawai', GetPegawaiController::class)->name('parkir.get-pegawai');

    // ── Info, Laporan & Pengaturan (agent P2) ──

    // info_parkir.php → Lokasi & Data Parkir (admin)
    Route::get('/parkir/info', [ParkirInfoController::class, 'index'])->name('parkir.info');

    // laporan.php → rekapitulasi retribusi parkir
    Route::get('/parkir/laporan', [ParkirLaporanController::class, 'index'])->name('parkir.laporan');

    // cetak_laporan.php → cetak A4 landscape laporan resmi
    Route::get('/parkir/cetak-laporan', [ParkirLaporanController::class, 'cetak'])->name('parkir.cetak-laporan');

    // pengaturan_biaya.php → tarif retribusi parkir
    Route::get('/parkir/pengaturan-biaya', [ParkirPengaturanBiayaController::class, 'index'])->name('parkir.pengaturan-biaya');
    Route::post('/parkir/pengaturan-biaya', [ParkirPengaturanBiayaController::class, 'update'])->name('parkir.pengaturan-biaya.update');
});
