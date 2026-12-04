<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
include_once '../../../assets/config.php';

// Statistik ringkas Command Center Tata Usaha
$cc_stats = ['pelayanan_pending' => 0, 'disposisi_pending' => 0, 'pinjaman_aktif' => 0, 'pegawai' => 0, 'inventaris' => 0, 'surat' => 0];
$cc_queries = [
    'pelayanan_pending' => "SELECT COUNT(*) FROM pelayananumum WHERE status = 'Pending'",
    'disposisi_pending' => "SELECT COUNT(*) FROM disposisi WHERE status = 'Pending'",
    'pinjaman_aktif'   => "SELECT COUNT(*) FROM pinjaman WHERE status = 'Belum Dikembalikan'",
    'pegawai'          => "SELECT COUNT(*) FROM pegawai",
    'inventaris'       => "SELECT COUNT(*) FROM pengelolaan",
    'surat'            => "SELECT COUNT(*) FROM suratmenyurat",
];
foreach ($cc_queries as $k => $q) {
    if ($r = $koneksi->query($q)) {
        $cc_stats[$k] = (int)$r->fetch_row()[0];
        $r->free();
    }
}

include_once 'header.php';
?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 fw-bold text-dark">Dashboard Tata Usaha</h1>
            <p class="text-muted mb-0">Command Center administrasi — pelayanan, persuratan, kepegawaian, aset, dan laporan.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2"><div class="card text-center p-3 h-100"><h4 class="mb-0 text-primary"><?php echo $cc_stats['pelayanan_pending']; ?></h4><small class="text-muted">Pelayanan Pending</small></div></div>
        <div class="col-6 col-md-4 col-lg-2"><div class="card text-center p-3 h-100"><h4 class="mb-0 text-primary"><?php echo $cc_stats['disposisi_pending']; ?></h4><small class="text-muted">Disposisi Pending</small></div></div>
        <div class="col-6 col-md-4 col-lg-2"><div class="card text-center p-3 h-100"><h4 class="mb-0 text-primary"><?php echo $cc_stats['pinjaman_aktif']; ?></h4><small class="text-muted">Peminjaman Aktif</small></div></div>
        <div class="col-6 col-md-4 col-lg-2"><div class="card text-center p-3 h-100"><h4 class="mb-0 text-primary"><?php echo $cc_stats['pegawai']; ?></h4><small class="text-muted">Pegawai</small></div></div>
        <div class="col-6 col-md-4 col-lg-2"><div class="card text-center p-3 h-100"><h4 class="mb-0 text-primary"><?php echo $cc_stats['inventaris']; ?></h4><small class="text-muted">Item Inventaris</small></div></div>
        <div class="col-6 col-md-4 col-lg-2"><div class="card text-center p-3 h-100"><h4 class="mb-0 text-primary"><?php echo $cc_stats['surat']; ?></h4><small class="text-muted">Surat Menyurat</small></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><a href="pelayanan.php" class="btn btn-outline-primary w-100 py-2"><i class="bi bi-clipboard-list me-1"></i> Pelayanan &amp; Persuratan</a></div>
        <div class="col-md-3"><a href="pegawai.php" class="btn btn-outline-primary w-100 py-2"><i class="bi bi-people me-1"></i> Kepegawaian &amp; Organisasi</a></div>
        <div class="col-md-3"><a href="pengelolaan.php" class="btn btn-outline-primary w-100 py-2"><i class="bi bi-boxes me-1"></i> Aset &amp; Inventaris</a></div>
        <div class="col-md-3"><a href="laporan.php" class="btn btn-outline-primary w-100 py-2"><i class="bi bi-bar-chart me-1"></i> Laporan &amp; Rekapitulasi</a></div>
    </div>

    <div class="row g-4">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-clipboard-check fs-1 text-primary mb-3"></i>
                    <h5 class="card-title">Kelola Pelayanan Masyarakat</h5>
                    <p class="card-text text-muted">Verifikasi &amp; tindak lanjut pengajuan layanan publik.</p>
                    <a href="pelayanan.php" class="btn btn-primary">Kelola</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-send-check fs-1 text-primary mb-3"></i>
                    <h5 class="card-title">Kelola Disposisi</h5>
                    <p class="card-text text-muted">Buat, setujui, atau tindak lanjuti disposisi surat.</p>
                    <a href="disposisi.php" class="btn btn-primary">Kelola</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-envelope-open fs-1 text-primary mb-3"></i>
                    <h5 class="card-title">Kelola Surat Menyurat</h5>
                    <p class="card-text text-muted">Kelola surat masuk/keluar &amp; korespondensi dinas.</p>
                    <a href="surat_menyurat.php" class="btn btn-primary">Kelola</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-boxes fs-1 text-primary mb-3"></i>
                    <h5 class="card-title">Kelola Inventaris</h5>
                    <p class="card-text text-muted">Data barang, kondisi aset &amp; peminjaman.</p>
                    <a href="pengelolaan.php" class="btn btn-primary">Kelola</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-badge fs-1 text-primary mb-3"></i>
                    <h5 class="card-title">Surat Perintah Tugas</h5>
                    <p class="card-text text-muted">Pengawasan &amp; SPT pegawai.</p>
                    <a href="pengawasan.php" class="btn btn-primary">SPT</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-bar-chart-line fs-1 text-primary mb-3"></i>
                    <h5 class="card-title">Laporan</h5>
                    <p class="card-text text-muted">Rekapitulasi &amp; laporan kepegawaian/inventaris.</p>
                    <a href="laporan.php" class="btn btn-primary">Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
