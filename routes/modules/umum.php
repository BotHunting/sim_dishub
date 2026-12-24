<?php

// ── Umum Admin Inventaris, Absensi & Laporan (agent U3) ──
use App\Http\Controllers\Umum\Admin\AbsensiController;
use App\Http\Controllers\Umum\Admin\BidangController;
use App\Http\Controllers\Umum\Admin\DashboardController as TuDashboardController;
use App\Http\Controllers\Umum\Admin\DisposisiController;
use App\Http\Controllers\Umum\Admin\FileController;
use App\Http\Controllers\Umum\Admin\InventarisController;
use App\Http\Controllers\Umum\Admin\JabatanController;
use App\Http\Controllers\Umum\Admin\LaporanTuController;
use App\Http\Controllers\Umum\Admin\PegawaiController;
use App\Http\Controllers\Umum\Admin\PelayananController;
use App\Http\Controllers\Umum\Admin\PengawasanController;
use App\Http\Controllers\Umum\Admin\SdmController;
use App\Http\Controllers\Umum\Admin\SeksiController;
use App\Http\Controllers\Umum\Admin\SuratController;

Route::middleware('auth')->prefix('umum/admin')->group(function () {
    // Inventaris & Peminjaman
    Route::match(['GET', 'POST'], '/pengelolaan', [InventarisController::class, 'pengelolaan'])->name('umum.admin.pengelolaan');
    Route::delete('/pengelolaan/{id}', [InventarisController::class, 'destroy'])->whereNumber('id')->name('umum.admin.pengelolaan.hapus');
    Route::match(['GET', 'POST'], '/tambah-barang', [InventarisController::class, 'tambahBarang'])->name('umum.admin.tambah-barang');
    Route::match(['GET', 'POST'], '/edit-barang', [InventarisController::class, 'editBarang'])->name('umum.admin.edit-barang');
    Route::match(['GET', 'POST'], '/pinjam-barang', [InventarisController::class, 'pinjamBarang'])->name('umum.admin.pinjam-barang');
    Route::match(['GET', 'POST'], '/peminjaman', [InventarisController::class, 'peminjaman'])->name('umum.admin.peminjaman');
    Route::patch('/peminjaman/{id}/kembalikan', [InventarisController::class, 'kembalikan'])->whereNumber('id')->name('umum.admin.peminjaman.kembalikan');
    Route::match(['GET', 'POST'], '/riwayat-pinjam', [InventarisController::class, 'riwayatPinjam'])->name('umum.admin.riwayat-pinjam');

    // Laporan Tata Usaha
    Route::match(['GET', 'POST'], '/laporan', [LaporanTuController::class, 'laporan'])->name('umum.admin.laporan');
    Route::delete('/laporan/{id}', [LaporanTuController::class, 'destroy'])->whereNumber('id')->name('umum.admin.laporan.hapus');
    Route::match(['GET', 'POST'], '/tambah-laporan', [LaporanTuController::class, 'tambahLaporan'])->name('umum.admin.tambah-laporan');
    Route::match(['GET', 'POST'], '/edit-laporan', [LaporanTuController::class, 'editLaporan'])->name('umum.admin.edit-laporan');
    Route::match(['GET', 'POST'], '/laporan-inventaris', [LaporanTuController::class, 'laporanInventaris'])->name('umum.admin.laporan-inventaris');
    Route::get('/riwayat-laporan', [LaporanTuController::class, 'riwayatLaporan'])->name('umum.admin.riwayat-laporan');

    // Lembar Absen — khusus cetak cadangan (aplikasi BKD error)
    Route::match(['GET', 'POST'], '/absensi-form', [AbsensiController::class, 'absensiForm'])->name('umum.admin.absensi-form');

    // Cetak (POST-driven, halaman mandiri)
    Route::match(['GET', 'POST'], '/cetak-absensi', [AbsensiController::class, 'cetakAbsensi'])->name('umum.admin.cetak-absensi');
    Route::match(['GET', 'POST'], '/cetak-inventaris', [LaporanTuController::class, 'cetakInventaris'])->name('umum.admin.cetak-inventaris');

    // File (upload anjab jabatan & serve PDF)
    Route::post('/upload-file', [FileController::class, 'uploadFile'])->name('umum.admin.upload-file');
    Route::get('/view-file', [FileController::class, 'viewFile'])->name('umum.admin.view-file');
});

// ── Umum Publik (agent U1) ──────────────────────────────────────────
// Padanan modules/umum/*.php (root, bukan admin/). Guard mengikuti file
// lama: index/pelayanan/tambah_pelayanan/transparansi = publik;
// disposisi/jabatan/laporan/pengawasan/pengelolaan/sdm/surat_menyurat/
// view_file = wajib login (layouts.admin).
// Catatan: /publik/transparansi sudah ditangani routes/modules/publik.php.

Route::get('/umum', [\App\Http\Controllers\Umum\UmumPublicController::class, 'index'])
    ->name('umum.index');
Route::get('/umum/pelayanan', [\App\Http\Controllers\Umum\UmumPublicController::class, 'pelayanan'])
    ->name('umum.pelayanan');
Route::get('/umum/tambah-pelayanan', [\App\Http\Controllers\Umum\UmumPublicController::class, 'tambahPelayanan'])
    ->name('umum.tambah-pelayanan');
Route::post('/umum/tambah-pelayanan', [\App\Http\Controllers\Umum\UmumPublicController::class, 'storePelayanan'])
    ->middleware('throttle:10,1')
    ->name('umum.tambah-pelayanan.store');
Route::get('/umum/transparansi', [\App\Http\Controllers\Umum\UmumPublicController::class, 'transparansi'])
    ->name('umum.transparansi');

// Berkas statis templates/anjab & templates/pengelolaan (dulu terekspos langsung).
Route::get('/umum/templates/{folder}/{file}', [\App\Http\Controllers\Umum\UmumFileController::class, 'templateFile'])
    ->where(['folder' => 'anjab|pengelolaan', 'file' => '[\w.\- ]+'])
    ->name('umum.template-file');

Route::middleware('auth')->group(function () {
    Route::get('/umum/disposisi', [\App\Http\Controllers\Umum\UmumAdminController::class, 'disposisi'])
        ->name('umum.disposisi');
    Route::get('/umum/jabatan', [\App\Http\Controllers\Umum\UmumAdminController::class, 'jabatan'])
        ->name('umum.jabatan');
    Route::get('/umum/laporan', [\App\Http\Controllers\Umum\UmumAdminController::class, 'laporan'])
        ->name('umum.laporan');
    Route::get('/umum/pengawasan', [\App\Http\Controllers\Umum\UmumAdminController::class, 'pengawasan'])
        ->name('umum.pengawasan');
    Route::get('/umum/pengelolaan', [\App\Http\Controllers\Umum\UmumAdminController::class, 'pengelolaan'])
        ->name('umum.pengelolaan');
    Route::get('/umum/sdm', [\App\Http\Controllers\Umum\UmumAdminController::class, 'sdm'])
        ->name('umum.sdm');
    Route::get('/umum/surat-menyurat', [\App\Http\Controllers\Umum\UmumAdminController::class, 'suratMenyurat'])
        ->name('umum.surat-menyurat');
    // Padanan view_file.php — PDF anjab, wajib login.
    Route::get('/umum/view-file', [\App\Http\Controllers\Umum\UmumFileController::class, 'viewFile'])
        ->name('umum.view-file');
});

// ── Umum Admin Kepegawaian & Surat (agent U2) ──────────────────────
// Padanan modules/umum/admin/*.php: index, pelayanan, disposisi,
// surat_menyurat, pengawasan, pegawai, jabatan, seksi, bidang, sdm,
// tambah_*/edit_* form, riwayat_*, dan endpoint get_*.
// Hapus port dari ?aksi=hapus → DELETE + CSRF.

Route::middleware('auth')->prefix('umum/admin')->group(function () {
    // Dashboard Tata Usaha (index.php)
    Route::get('/', [TuDashboardController::class, 'index'])->name('umum.admin.tu-dashboard');

    // Pelayanan Masyarakat (pelayanan.php, edit_layanan.php, riwayat_pelayanan.php)
    Route::get('/pelayanan', [PelayananController::class, 'index'])->name('umum.admin.pelayanan');
    Route::get('/riwayat-pelayanan', [PelayananController::class, 'riwayat'])->name('umum.admin.riwayat-pelayanan');
    Route::get('/edit-layanan/{id}', [PelayananController::class, 'edit'])->whereNumber('id')->name('umum.admin.edit-layanan');
    Route::put('/edit-layanan/{id}', [PelayananController::class, 'update'])->whereNumber('id')->name('umum.admin.edit-layanan.update');
    Route::delete('/pelayanan/{id}', [PelayananController::class, 'destroy'])->whereNumber('id')->name('umum.admin.pelayanan.hapus');

    // Disposisi & Surat (disposisi.php, tambah/edit_disposisi.php, riwayat_disposisi.php)
    Route::get('/disposisi', [DisposisiController::class, 'index'])->name('umum.admin.disposisi');
    Route::get('/riwayat-disposisi', [DisposisiController::class, 'riwayat'])->name('umum.admin.riwayat-disposisi');
    Route::get('/tambah-disposisi', [DisposisiController::class, 'create'])->name('umum.admin.tambah-disposisi');
    Route::post('/tambah-disposisi', [DisposisiController::class, 'store'])->name('umum.admin.tambah-disposisi.store');
    Route::get('/edit-disposisi/{id}', [DisposisiController::class, 'edit'])->whereNumber('id')->name('umum.admin.edit-disposisi');
    Route::put('/edit-disposisi/{id}', [DisposisiController::class, 'update'])->whereNumber('id')->name('umum.admin.edit-disposisi.update');
    Route::delete('/disposisi/{id}', [DisposisiController::class, 'destroy'])->whereNumber('id')->name('umum.admin.disposisi.hapus');

    // Surat Menyurat (surat_menyurat.php, tambah/edit_surat.php, riwayat_surat.php)
    Route::get('/surat-menyurat', [SuratController::class, 'index'])->name('umum.admin.surat-menyurat');
    Route::get('/riwayat-surat', [SuratController::class, 'riwayat'])->name('umum.admin.riwayat-surat');
    Route::get('/tambah-surat', [SuratController::class, 'create'])->name('umum.admin.tambah-surat');
    Route::post('/tambah-surat', [SuratController::class, 'store'])->name('umum.admin.tambah-surat.store');
    Route::get('/edit-surat/{id}', [SuratController::class, 'edit'])->whereNumber('id')->name('umum.admin.edit-surat');
    Route::put('/edit-surat/{id}', [SuratController::class, 'update'])->whereNumber('id')->name('umum.admin.edit-surat.update');
    Route::delete('/surat/{id}', [SuratController::class, 'destroy'])->whereNumber('id')->name('umum.admin.surat.hapus');

    // SPT / Pengawasan (pengawasan.php, tambah/edit_pengawasan.php, riwayat_spt.php)
    Route::get('/pengawasan', [PengawasanController::class, 'index'])->name('umum.admin.pengawasan');
    Route::get('/riwayat-spt', [PengawasanController::class, 'riwayat'])->name('umum.admin.riwayat-spt');
    Route::get('/tambah-pengawasan', [PengawasanController::class, 'create'])->name('umum.admin.tambah-pengawasan');
    Route::post('/tambah-pengawasan', [PengawasanController::class, 'store'])->name('umum.admin.tambah-pengawasan.store');
    Route::get('/edit-pengawasan/{id}', [PengawasanController::class, 'edit'])->whereNumber('id')->name('umum.admin.edit-pengawasan');
    Route::put('/edit-pengawasan/{id}', [PengawasanController::class, 'update'])->whereNumber('id')->name('umum.admin.edit-pengawasan.update');
    Route::delete('/pengawasan/{id}', [PengawasanController::class, 'destroy'])->whereNumber('id')->name('umum.admin.pengawasan.hapus');

    // Kepegawaian (pegawai.php, tambah/edit_pegawai.php + endpoint get_*)
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('umum.admin.pegawai');
    Route::get('/tambah-pegawai', [PegawaiController::class, 'create'])->name('umum.admin.tambah-pegawai');
    Route::post('/tambah-pegawai', [PegawaiController::class, 'store'])->name('umum.admin.tambah-pegawai.store');
    Route::get('/edit-pegawai/{id}', [PegawaiController::class, 'edit'])->whereNumber('id')->name('umum.admin.edit-pegawai');
    Route::put('/edit-pegawai/{id}', [PegawaiController::class, 'update'])->whereNumber('id')->name('umum.admin.edit-pegawai.update');
    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->whereNumber('id')->name('umum.admin.pegawai.hapus');
    Route::get('/get-bidang', [PegawaiController::class, 'getBidang'])->name('umum.admin.get-bidang');
    Route::get('/get-seksi', [PegawaiController::class, 'getSeksi'])->name('umum.admin.get-seksi');

    // Jabatan / Seksi / Bidang
    Route::get('/jabatan', [JabatanController::class, 'index'])->name('umum.admin.jabatan');
    Route::get('/tambah-jabatan', [JabatanController::class, 'create'])->name('umum.admin.tambah-jabatan');
    Route::post('/tambah-jabatan', [JabatanController::class, 'store'])->name('umum.admin.tambah-jabatan.store');
    Route::get('/edit-jabatan/{id?}', [JabatanController::class, 'edit'])->whereNumber('id')->name('umum.admin.edit-jabatan');
    Route::put('/edit-jabatan/{id?}', [JabatanController::class, 'update'])->whereNumber('id')->name('umum.admin.edit-jabatan.update');
    Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy'])->whereNumber('id')->name('umum.admin.jabatan.hapus');
    Route::match(['GET', 'POST'], '/get-bidang-jabatan', [JabatanController::class, 'getBidangJabatan'])->name('umum.admin.get-bidang-jabatan');

    Route::get('/seksi', [SeksiController::class, 'index'])->name('umum.admin.seksi');
    Route::get('/tambah-seksi', [SeksiController::class, 'create'])->name('umum.admin.tambah-seksi');
    Route::post('/tambah-seksi', [SeksiController::class, 'store'])->name('umum.admin.tambah-seksi.store');
    Route::get('/edit-seksi/{id}', [SeksiController::class, 'edit'])->whereNumber('id')->name('umum.admin.edit-seksi');
    Route::put('/edit-seksi/{id}', [SeksiController::class, 'update'])->whereNumber('id')->name('umum.admin.edit-seksi.update');
    Route::delete('/seksi/{id}', [SeksiController::class, 'destroy'])->whereNumber('id')->name('umum.admin.seksi.hapus');

    Route::get('/bidang', [BidangController::class, 'index'])->name('umum.admin.bidang');
    Route::get('/tambah-bidang', [BidangController::class, 'create'])->name('umum.admin.tambah-bidang');
    Route::post('/tambah-bidang', [BidangController::class, 'store'])->name('umum.admin.tambah-bidang.store');
    Route::get('/edit-bidang/{id}', [BidangController::class, 'edit'])->whereNumber('id')->name('umum.admin.edit-bidang');
    Route::put('/edit-bidang/{id}', [BidangController::class, 'update'])->whereNumber('id')->name('umum.admin.edit-bidang.update');
    Route::delete('/bidang/{id}', [BidangController::class, 'destroy'])->whereNumber('id')->name('umum.admin.bidang.hapus');

    // Laporan SDM (sdm.php)
    Route::get('/sdm', [SdmController::class, 'index'])->name('umum.admin.sdm');
});
