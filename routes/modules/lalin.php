<?php

use App\Http\Controllers\Lalin\ContactController;
use App\Http\Controllers\Lalin\PageController;
use App\Http\Controllers\Lalin\VideoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modul Lalu Lintas & CCTV (lalin)
|--------------------------------------------------------------------------
| Port dari modules/lalin/* (PHP native) ke Laravel.
| Pemetaan URL: modules/lalin/x.php -> /lalin/x
*/

Route::prefix('lalin')->name('lalin.')->group(function () {

    // ── Halaman Publik ──────────────────────────────────────────────
    Route::get('/', [PageController::class, 'index'])->name('index');
    Route::get('/live', [PageController::class, 'live'])->name('live');
    Route::get('/layanan', [PageController::class, 'layanan'])->name('layanan');
    Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
    Route::post('/kontak', [ContactController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('kontak.store');
    Route::get('/tentang_atcs', [PageController::class, 'tentangAtcs'])->name('tentang');

    // ── Admin (wajib login) ─────────────────────────────────────────
    Route::middleware('auth')->group(function () {
        // Halaman manajemen kamera CCTV (padanan tambah_video.php;
        // sidebar admin mengarah ke /lalin/cctv)
        Route::get('/cctv', [VideoController::class, 'index'])->name('cctv');
        Route::get('/tambah_video', fn () => redirect()->route('lalin.cctv'));
        Route::post('/tambah_video', [VideoController::class, 'store'])->name('video.store');
        Route::get('/edit_video', [VideoController::class, 'edit'])->name('video.edit');
        Route::post('/edit_video', [VideoController::class, 'update'])->name('video.update');
        Route::delete('/hapus_video', [VideoController::class, 'destroy'])->name('video.destroy');
        Route::post('/proses_edit_embed', [VideoController::class, 'updateEmbed'])->name('video.embed');
    });
});
