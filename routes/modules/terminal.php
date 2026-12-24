<?php

use App\Http\Controllers\Terminal\AdminController;
use App\Http\Controllers\Terminal\AjaxController;
use App\Http\Controllers\Terminal\InfoController;
use App\Http\Controllers\Terminal\KendaraanController;
use App\Http\Controllers\Terminal\PetugasController;
use App\Http\Controllers\Terminal\PublicController;
use App\Http\Controllers\Terminal\TerminalContactController;
use App\Http\Controllers\Terminal\TerminalController;
use App\Http\Controllers\Terminal\TerminalLaporanController;
use App\Http\Controllers\Terminal\TerminalPengaturanBiayaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modul Terminal — port dari modules/terminal/*.php (legacy SIM Dishub)
|--------------------------------------------------------------------------
| Mapping: modules/terminal/X.php -> /terminal/X (strip prefix + .php).
| Halaman publik (index, tampil_*) tanpa auth — sesuai guard file lama.
| Handler tulis & form admin memakai middleware 'auth' (+ 'kepala' utk hapus-admin).
*/

Route::prefix('terminal')->name('terminal.')->group(function () {

    // ── Publik (tanpa auth, sesuai file lama) ─────────────
    Route::get('/', [PublicController::class, 'index'])->name('index');
    Route::get('/tampil-terminal', [PublicController::class, 'tampilTerminal'])->name('tampil-terminal');
    Route::get('/tampil-kendaraan', [PublicController::class, 'tampilKendaraan'])->name('tampil-kendaraan');
    Route::get('/tampil-petugas', [PublicController::class, 'tampilPetugas'])->name('tampil-petugas');

    // forms/contact.php — form kontak terminal (publik, tanpa auth)
    Route::post('/contact', [TerminalContactController::class, 'store'])->name('contact');

    // Fragment HTML realtime untuk halaman tampil_kendaraan (publik)
    Route::get('/get-kendaraan-masuk', [AjaxController::class, 'kendaraanMasuk'])->name('get-kendaraan-masuk');
    Route::get('/get-kendaraan-keluar', [AjaxController::class, 'kendaraanKeluar'])->name('get-kendaraan-keluar');

    // ── Admin (wajib login) ───────────────────────────────
    Route::middleware('auth')->group(function () {

        // info_terminal.php — dashboard Data Terminal & Armada
        Route::get('/info-terminal', [InfoController::class, 'index'])->name('info');
        Route::get('/info', [InfoController::class, 'index'])->name('info.alias'); // alias sidebar

        // tambah_kendaraan.php — input cepat armada masuk/keluar (self-posting)
        Route::match(['GET', 'POST'], '/tambah-kendaraan', [KendaraanController::class, 'index'])->name('tambah-kendaraan');
        Route::match(['GET', 'POST'], '/armada', [KendaraanController::class, 'index'])->name('armada.alias'); // alias sidebar

        // form_tambah_kendaraan_*.php — form input standalone (self-posting)
        Route::match(['GET', 'POST'], '/form-tambah-kendaraan-masuk', [KendaraanController::class, 'formMasuk'])->name('form-tambah-kendaraan-masuk');
        Route::match(['GET', 'POST'], '/form-tambah-kendaraan-keluar', [KendaraanController::class, 'formKeluar'])->name('form-tambah-kendaraan-keluar');

        // edit_kendaraan_*.php — edit armada (self-posting)
        Route::match(['GET', 'POST'], '/edit-kendaraan-masuk', [KendaraanController::class, 'editMasuk'])->name('edit-kendaraan-masuk');
        Route::match(['GET', 'POST'], '/edit-kendaraan-keluar', [KendaraanController::class, 'editKeluar'])->name('edit-kendaraan-keluar');

        // hapus_kendaraan_*.php — DELETE (form) atau GET + ?csrf_token= (kompat link lama)
        Route::match(['DELETE', 'GET'], '/hapus-kendaraan-masuk', [KendaraanController::class, 'hapusMasuk'])->name('hapus-kendaraan-masuk');
        Route::match(['DELETE', 'GET'], '/hapus-kendaraan-keluar', [KendaraanController::class, 'hapusKeluar'])->name('hapus-kendaraan-keluar');

        // CRUD terminal (self-posting + delete)
        Route::match(['GET', 'POST'], '/tambah-terminal', [TerminalController::class, 'store'])->name('tambah-terminal');
        Route::match(['GET', 'POST'], '/edit-terminal', [TerminalController::class, 'edit'])->name('edit-terminal');
        Route::match(['DELETE', 'GET'], '/hapus-terminal', [TerminalController::class, 'destroy'])->name('hapus-terminal');

        // CRUD petugas terminal (self-posting + delete) — grup laporan
        Route::match(['GET', 'POST'], '/tambah-petugas', [PetugasController::class, 'store'])->name('tambah-petugas');
        Route::match(['GET', 'POST'], '/edit-petugas', [PetugasController::class, 'edit'])->name('edit-petugas');
        Route::match(['DELETE', 'GET'], '/hapus-petugas', [PetugasController::class, 'destroy'])->name('hapus-petugas');

        // get_*.php — endpoint AJAX (plain text / JSON)
        Route::get('/get-asal-terminal', [AjaxController::class, 'asalTerminal'])->name('get-asal-terminal');
        Route::get('/get-trayek', [AjaxController::class, 'trayek'])->name('get-trayek');
        Route::get('/get-waktu-kedatangan', [AjaxController::class, 'waktuKedatangan'])->name('get-waktu-kedatangan');
        Route::get('/get-penumpang-masuk', [AjaxController::class, 'penumpangMasuk'])->name('get-penumpang-masuk');
        Route::post('/get-pegawai', [AjaxController::class, 'pegawai'])->name('get-pegawai');

        // hapus_admin.php — hapus akun admin, wajib Kepala (sim_require_kepala)
        Route::match(['DELETE', 'GET'], '/hapus-admin', [AdminController::class, 'hapusAdmin'])
            ->middleware('kepala')->name('hapus-admin');

        // ── Laporan & Pengaturan (agent T2) ──

        // laporan.php — rekapitulasi retribusi & arus terminal (filter bulan/tahun/terminal/petugas)
        Route::get('/laporan', [TerminalLaporanController::class, 'laporan'])->name('laporan');

        // cetak_laporan.php — cetak A4 landscape + blok tanda tangan petugas
        Route::get('/cetak-laporan', [TerminalLaporanController::class, 'cetak'])->name('cetak-laporan');

        // data_pendapatan.php — JSON rekap pendapatan per bulan (AJAX)
        Route::get('/data-pendapatan', [TerminalLaporanController::class, 'dataPendapatan'])->name('data-pendapatan');

        // pengaturan_biaya.php — tarif retribusi terminal (self-posting + hapus)
        Route::get('/pengaturan-biaya', [TerminalPengaturanBiayaController::class, 'index'])->name('pengaturan-biaya');
        Route::post('/pengaturan-biaya', [TerminalPengaturanBiayaController::class, 'store'])->name('pengaturan-biaya.store');
        Route::get('/pengaturan-biaya/{id}/hapus', [TerminalPengaturanBiayaController::class, 'hapus'])
            ->name('pengaturan-biaya.hapus');
    });
});
