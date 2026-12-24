<?php

use App\Http\Controllers\Pengaturan\AuditLogController;
use App\Http\Controllers\Pengaturan\IdentitasController;
use App\Http\Controllers\Pengaturan\LayananController;
use App\Http\Controllers\Pengaturan\PanelController;
use App\Http\Controllers\Pengaturan\PengaturanController;
use Illuminate\Support\Facades\Route;

$jenisLayanan = 'testimoni-home|testimoni-sistem|testimoni-pegawai|pelayanan|pelayanan-kantor';

// ── Menu Pengaturan & Layanan/Testimoni (login) ─────────
Route::middleware('auth')->group(function () use ($jenisLayanan) {
    // setting.php → Menu Pengaturan
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');

    // /pengaturan/layanan → menu layanan; slug: testimoni-home|testimoni-sistem|testimoni-pegawai|pelayanan|pelayanan-kantor
    Route::get('/pengaturan/layanan', [LayananController::class, 'menu'])->name('pengaturan.layanan');
    Route::get('/pengaturan/layanan/{jenis}', [LayananController::class, 'index'])
        ->name('pengaturan.layanan.index')
        ->where('jenis', $jenisLayanan);
    Route::get('/pengaturan/layanan/{jenis}/{id}/edit', [LayananController::class, 'edit'])
        ->name('pengaturan.layanan.edit')
        ->where(['jenis' => $jenisLayanan, 'id' => '[0-9]+']);
    Route::post('/pengaturan/layanan/{jenis}', [LayananController::class, 'store'])
        ->name('pengaturan.layanan.store')
        ->where('jenis', $jenisLayanan);
    Route::put('/pengaturan/layanan/{jenis}/{id}', [LayananController::class, 'update'])
        ->name('pengaturan.layanan.update')
        ->where(['jenis' => $jenisLayanan, 'id' => '[0-9]+']);
    Route::delete('/pengaturan/layanan/{jenis}/{id}', [LayananController::class, 'destroy'])
        ->name('pengaturan.layanan.destroy')
        ->where(['jenis' => $jenisLayanan, 'id' => '[0-9]+']);
});

// ── Manajemen Akun & Audit Log (khusus Kepala) ──────────
Route::middleware(['auth', 'kepala'])->group(function () {
    // panel.php → Manajemen Akun Admin
    Route::get('/pengaturan/akun', [PanelController::class, 'index'])->name('pengaturan.akun');
    Route::post('/pengaturan/akun', [PanelController::class, 'store'])->name('pengaturan.akun.store');
    Route::get('/pengaturan/akun/{username}/edit', [PanelController::class, 'edit'])->name('pengaturan.akun.edit');
    Route::put('/pengaturan/akun/{username}', [PanelController::class, 'update'])->name('pengaturan.akun.update');
    Route::get('/pengaturan/akun/{username}/hapus', [PanelController::class, 'confirmDelete'])->name('pengaturan.akun.hapus');
    Route::delete('/pengaturan/akun/{username}', [PanelController::class, 'destroy'])->name('pengaturan.akun.destroy');

    // audit_log.php → Audit Log Aktivitas
    Route::get('/pengaturan/audit-log', [AuditLogController::class, 'index'])->name('pengaturan.audit-log');

    // identitas.php - Identitas Website & Instansi (white-label)
    Route::get('/pengaturan/identitas', [IdentitasController::class, 'edit'])->name('pengaturan.identitas');
    Route::post('/pengaturan/identitas', [IdentitasController::class, 'update'])->name('pengaturan.identitas.update');
    Route::post('/pengaturan/identitas/reset', [IdentitasController::class, 'reset'])->name('pengaturan.identitas.reset');
});
