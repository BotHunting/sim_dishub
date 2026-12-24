<?php
/**
 * Layout Admin Workspace Terpadu — header + sidebar accordion.
 *
 * Variabel opsional sebelum include:
 *   $page_title  : string, judul halaman di topbar
 *   $active_menu : string, kunci menu aktif (opsional — auto-detect dari URL)
 *
 * Guard login menjadi tanggung jawab halaman pemanggil (sim_require_login()).
 */
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../../assets/config.php';

// --- Identitas & role user ---
$au_nama  = $_SESSION['username'] ?? $_SESSION['nama'] ?? 'Petugas';
$au_rules = $_SESSION['rules'] ?? $_SESSION['role'] ?? '';
if ($au_rules === '' && $au_nama !== '') {
    $stmt_r = $koneksi->prepare("SELECT rules FROM admin WHERE username = ? LIMIT 1");
    if ($stmt_r) {
        $stmt_r->bind_param('s', $au_nama);
        $stmt_r->execute();
        $stmt_r->bind_result($au_rules);
        $stmt_r->fetch();
        $stmt_r->close();
        $_SESSION['rules'] = $au_rules;
    }
}
$au_role_label = ['kepala' => 'Kepala', 'admin' => 'Admin', 'staff' => 'Staff'][strtolower((string)$au_rules)] ?? 'Petugas';
$au_is_admin   = in_array(strtolower((string)$au_rules), ['kepala', 'admin'], true);

// --- Deteksi menu aktif otomatis dari URL ---
$aw_self = strtolower(str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? ''));
$aw_file = basename($aw_self);
$aw_dir  = dirname($aw_self);

// Peta file -> kunci sub-menu (untuk modul/umum/admin)
$aw_sub_map = [
    'pelayanan.php' => 'tu-pelayanan', 'riwayat_pelayanan.php' => 'tu-pelayanan',
    'disposisi.php' => 'tu-surat', 'riwayat_disposisi.php' => 'tu-surat',
    'surat_menyurat.php' => 'tu-surat', 'riwayat_surat.php' => 'tu-surat',
    'tambah_surat.php' => 'tu-surat', 'edit_surat.php' => 'tu-surat', 'hapus_surat.php' => 'tu-surat',
    'proses_tambah_surat.php' => 'tu-surat', 'proses_edit_surat.php' => 'tu-surat',
    'pengawasan.php' => 'tu-spt', 'riwayat_spt.php' => 'tu-spt',
    'tambah_pengawasan.php' => 'tu-spt', 'edit_pengawasan.php' => 'tu-spt',
    'pegawai.php' => 'tu-kepegawaian', 'tambah_pegawai.php' => 'tu-kepegawaian',
    'edit_pegawai.php' => 'tu-kepegawaian', 'hapus_pegawai.php' => 'tu-kepegawaian',
    'jabatan.php' => 'tu-kepegawaian', 'tambah_jabatan.php' => 'tu-kepegawaian',
    'edit_jabatan.php' => 'tu-kepegawaian', 'hapus_jabatan.php' => 'tu-kepegawaian',
    'absensi.php' => 'tu-kepegawaian', 'absensi_form.php' => 'tu-kepegawaian',
    'riwayat_absensi.php' => 'tu-kepegawaian', 'cetak_absensi.php' => 'tu-kepegawaian',
    'bidang.php' => 'tu-kepegawaian', 'seksi.php' => 'tu-kepegawaian',
    'pengelolaan.php' => 'tu-inventaris', 'peminjaman.php' => 'tu-inventaris',
    'riwayat_pinjam.php' => 'tu-inventaris', 'pinjam_barang.php' => 'tu-inventaris',
    'aksi_pinjam.php' => 'tu-inventaris', 'proses_kembalikan.php' => 'tu-inventaris',
    'tambah_barang.php' => 'tu-inventaris', 'edit_barang.php' => 'tu-inventaris',
    'hapus_barang.php' => 'tu-inventaris',
    'laporan.php' => 'tu-laporan', 'sdm.php' => 'tu-laporan',
    'laporan_absensi.php' => 'tu-laporan', 'cetak_laporan_absensi.php' => 'tu-laporan',
    'laporan_inventaris.php' => 'tu-laporan', 'cetak_inventaris.php' => 'tu-laporan',
    'riwayat_laporan.php' => 'tu-laporan', 'tambah_laporan.php' => 'tu-laporan',
    'edit_laporan.php' => 'tu-laporan', 'hapus_laporan.php' => 'tu-laporan',
];

// Default grup per direktori modul
$aw_group = '';
$aw_sub   = '';
if (str_contains($aw_dir, 'modules/umum/admin')) {
    $aw_group = 'tu';
    $aw_sub   = $aw_sub_map[$aw_file] ?? ($aw_file === 'index.php' ? 'tu' : 'tu-pelayanan');
} elseif (str_contains($aw_dir, 'modules/pkb')) {
    $aw_group = 'pkb';
    $aw_sub   = match (true) {
        str_contains($aw_file, 'dashboard') => match ($_GET['layanan'] ?? '') {
            'mutasi' => 'pkb-mutasi',
            'numpang', 'numpanguji' => 'pkb-numpang',
            'rubah', 'rubah_bentuk', 'rubah_sifat' => 'pkb-rubah',
            default => 'pkb',
        },
        str_contains($aw_file, 'trainers') || str_contains($aw_file, 'pegawai') => 'pkb-pegawai',
        default => 'pkb',
    };
} elseif (str_contains($aw_dir, 'modules/terminal')) {
    $aw_group = 'terminal';
    $aw_sub   = str_contains($aw_file, 'petugas') || str_contains($aw_file, 'laporan') ? 'terminal-laporan'
        : (str_contains($aw_file, 'pengaturan_biaya') ? 'terminal-pengaturan'
        : (str_contains($aw_file, 'kendaraan') ? 'terminal-armada' : 'terminal-data'));
} elseif (str_contains($aw_dir, 'modules/parkir')) {
    $aw_group = 'parkir';
    $aw_sub   = str_contains($aw_file, 'laporan') ? 'parkir-laporan'
        : (str_contains($aw_file, 'pengaturan_biaya') ? 'parkir-pengaturan' : 'parkir-data');
} elseif (str_contains($aw_dir, 'modules/lalin')) {
    $aw_group = 'lalin';
    $aw_sub   = in_array($aw_file, ['tambah_video.php', 'edit_video.php'], true) ? 'lalin-kelola' : 'lalin-live';
} elseif (str_contains($aw_dir, 'modules/pengaturan')) {
    $aw_group = 'sistem';
    $aw_sub   = str_contains($aw_file, 'panel') ? 'sistem-akun'
        : (str_contains($aw_file, 'audit_log') ? 'sistem-audit' : 'sistem-layanan');
} elseif (str_contains($aw_dir, 'modules/dashboard')) {
    $aw_group = 'dashboard';
}

// Variabel eksplisit dari halaman pemanggil menimpa auto-detect
$au_active = $active_menu ?? $aw_sub;
if ($au_active === '') { $au_active = $aw_group; }
// Grup dianggap aktif bila salah satu sub-nya aktif
$aw_grp_active = static function (string $grp, string $active): bool {
    return $active === $grp || str_starts_with($active, $grp . '-') || str_starts_with($active, $grp . '_');
};
$aw_is_active = static function (string $key, string $active): string {
    return $active === $key ? ' active' : '';
};
$aw_grp_open = static function (string $grp, string $active): string {
    return ($active === $grp || str_starts_with($active, $grp . '-')) ? ' show' : '';
};

// --- Judul halaman & breadcrumb otomatis ---
$au_title = $page_title ?? '';
if ($au_title === '') {
    $peta_judul = [
        'index.php' => 'Dashboard', 'dashboard.php' => 'Dashboard',
        'pelayanan.php' => 'Pelayanan Masyarakat', 'disposisi.php' => 'Disposisi',
        'surat_menyurat.php' => 'Surat Menyurat', 'pengawasan.php' => 'SPT / Pengawasan',
        'pegawai.php' => 'Data Pegawai', 'jabatan.php' => 'Jabatan & Anjab',
        'absensi.php' => 'Absensi', 'pengelolaan.php' => 'Pengelolaan Barang',
        'peminjaman.php' => 'Peminjaman Inventaris', 'laporan.php' => 'Laporan',
        'panel.php' => 'Manajemen Akun', 'live.php' => 'Live CCTV',
    ];
    $au_title = $peta_judul[$aw_file] ?? preg_replace('/(_|\.)/', ' ', pathinfo($aw_file, PATHINFO_FILENAME));
    $au_title = ucwords(trim($au_title));
}

// Label bidang untuk breadcrumb
$aw_bidang_label = [
    'tu' => 'Tata Usaha', 'pkb' => 'PKB', 'terminal' => 'Terminal',
    'parkir' => 'Parkir', 'lalin' => 'Lalu Lintas', 'sistem' => 'Pengaturan',
    'dashboard' => 'Command Center',
][$aw_group] ?? '';

$B = BASE_URL;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($au_title); ?> — Admin Workspace | SIM Dishub</title>
    <link rel="icon" href="<?php echo BASE_URL; ?>/assets/img/favicon.png" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --aw-sidebar-w: 264px; --aw-blue: #2980b9; --aw-dark: #17233b; }
        body { background: #f1f5f9; }
        .aw-sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; width: var(--aw-sidebar-w);
            background: var(--aw-dark); color: #cbd5e1; overflow-y: auto; z-index: 1045;
            transition: transform .25s ease; padding-bottom: 2rem;
        }
        .aw-sidebar .aw-brand {
            display: flex; align-items: center; gap: .6rem; padding: 1rem 1.1rem;
            color: #fff; font-weight: 700; font-size: 1rem; text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .aw-sidebar .aw-brand i { color: #6dd5fa; font-size: 1.4rem; }
        .aw-sidebar .nav-link {
            color: #cbd5e1 !important; padding: .5rem 1.1rem; font-size: .9rem;
            display: flex; align-items: center; gap: .6rem; border-radius: 0;
        }
        .aw-sidebar .nav-link:hover { background: rgba(41,128,185,.18); color: #fff !important; }
        .aw-sidebar .nav-link.active {
            background: rgba(41,128,185,.28); color: #fff !important;
            border-left: 3px solid #6dd5fa;
        }
        .aw-sidebar .nav-link i { width: 1.2rem; text-align: center; }
        .aw-sidebar .aw-group {
            padding: .7rem 1.1rem .2rem; font-size: .68rem; letter-spacing: .08em;
            text-transform: uppercase; color: #64748b;
        }
        .aw-sidebar .collapse .nav-link { padding-left: 2.4rem; font-size: .85rem; }
        .aw-topbar {
            position: fixed; top: 0; left: var(--aw-sidebar-w); right: 0; height: 58px;
            background: #fff; border-bottom: 1px solid #e2e8f0; z-index: 1040;
            display: flex; align-items: center; gap: .75rem; padding: 0 1.25rem;
        }
        .aw-content { margin-left: var(--aw-sidebar-w); margin-top: 58px; padding: 1.5rem; min-height: calc(100vh - 58px); }
        .aw-badge-role {
            background: linear-gradient(90deg, var(--aw-blue), #6dd5fa);
            color: #fff; border-radius: 12px; padding: .2rem .7rem; font-size: .78rem; font-weight: 600;
        }
        @media (max-width: 991.98px) {
            .aw-sidebar { transform: translateX(-100%); }
            .aw-sidebar.show { transform: translateX(0); box-shadow: 0 0 40px rgba(0,0,0,.4); }
            .aw-topbar { left: 0; }
            .aw-content { margin-left: 0; }
        }
    </style>
</head>
<body>
<nav class="aw-sidebar" id="awSidebar">
    <a class="aw-brand" href="<?php echo $B; ?>/modules/dashboard/index.php">
        <i class="bi bi-speedometer2"></i> Admin Workspace
    </a>

    <div class="aw-group">Utama</div>
    <a class="nav-link<?php echo $aw_is_active('dashboard', $au_active); ?>" href="<?php echo $B; ?>/modules/dashboard/index.php"><i class="bi bi-grid-1x2"></i> Command Center</a>

    <div class="aw-group">Bidang</div>

    <!-- Tata Usaha -->
    <a class="nav-link<?php echo $aw_grp_active('tu', $au_active) ? ' active' : ''; ?>" data-bs-toggle="collapse" href="#grpTu" role="button" aria-expanded="<?php echo $aw_grp_active('tu', $au_active) ? 'true' : 'false'; ?>">
        <i class="bi bi-briefcase"></i> Tata Usaha <i class="bi bi-chevron-down ms-auto" style="font-size:.7rem"></i>
    </a>
    <div class="collapse<?php echo $aw_grp_open('tu', $au_active); ?>" id="grpTu">
        <a class="nav-link<?php echo $aw_is_active('tu', $au_active); ?>" href="<?php echo $B; ?>/modules/umum/admin/index.php">Dashboard TU</a>
        <a class="nav-link<?php echo $aw_is_active('tu-pelayanan', $au_active); ?>" href="<?php echo $B; ?>/modules/umum/admin/pelayanan.php">Pelayanan Masyarakat</a>
        <a class="nav-link<?php echo $aw_is_active('tu-surat', $au_active); ?>" href="<?php echo $B; ?>/modules/umum/admin/disposisi.php">Disposisi &amp; Surat</a>
        <a class="nav-link<?php echo $aw_is_active('tu-spt', $au_active); ?>" href="<?php echo $B; ?>/modules/umum/admin/pengawasan.php">SPT / Pengawasan</a>
        <a class="nav-link<?php echo $aw_is_active('tu-kepegawaian', $au_active); ?>" href="<?php echo $B; ?>/modules/umum/admin/pegawai.php">Kepegawaian &amp; Jabatan</a>
        <a class="nav-link<?php echo $aw_is_active('tu-inventaris', $au_active); ?>" href="<?php echo $B; ?>/modules/umum/admin/pengelolaan.php">Inventaris &amp; Peminjaman</a>
        <a class="nav-link<?php echo $aw_is_active('tu-laporan', $au_active); ?>" href="<?php echo $B; ?>/modules/umum/admin/laporan.php">Laporan Tata Usaha</a>
    </div>

    <!-- PKB -->
    <a class="nav-link<?php echo $aw_grp_active('pkb', $au_active) ? ' active' : ''; ?>" data-bs-toggle="collapse" href="#grpPkb" role="button" aria-expanded="<?php echo $aw_grp_active('pkb', $au_active) ? 'true' : 'false'; ?>">
        <i class="bi bi-car-front"></i> Pengujian (PKB) <i class="bi bi-chevron-down ms-auto" style="font-size:.7rem"></i>
    </a>
    <div class="collapse<?php echo $aw_grp_open('pkb', $au_active); ?>" id="grpPkb">
        <a class="nav-link<?php echo $aw_is_active('pkb', $au_active); ?>" href="<?php echo $B; ?>/modules/pkb/dashboard.php">Dashboard PKB</a>
        <a class="nav-link<?php echo $aw_is_active('pkb-mutasi', $au_active); ?>" href="<?php echo $B; ?>/modules/pkb/dashboard.php?layanan=mutasi">Rekap Mutasi</a>
        <a class="nav-link<?php echo $aw_is_active('pkb-numpang', $au_active); ?>" href="<?php echo $B; ?>/modules/pkb/dashboard.php?layanan=numpang">Rekap Numpang Uji</a>
        <a class="nav-link<?php echo $aw_is_active('pkb-rubah', $au_active); ?>" href="<?php echo $B; ?>/modules/pkb/dashboard.php?layanan=rubah">Rubah Bentuk &amp; Sifat</a>
        <a class="nav-link<?php echo $aw_is_active('pkb-pegawai', $au_active); ?>" href="<?php echo $B; ?>/modules/pkb/trainers.php">Data Pegawai PKB</a>
    </div>

    <!-- Terminal -->
    <a class="nav-link<?php echo $aw_grp_active('terminal', $au_active) ? ' active' : ''; ?>" data-bs-toggle="collapse" href="#grpTerminal" role="button" aria-expanded="<?php echo $aw_grp_active('terminal', $au_active) ? 'true' : 'false'; ?>">
        <i class="bi bi-bus-front"></i> Terminal &amp; Angkutan <i class="bi bi-chevron-down ms-auto" style="font-size:.7rem"></i>
    </a>
    <div class="collapse<?php echo $aw_grp_open('terminal', $au_active); ?>" id="grpTerminal">
        <a class="nav-link<?php echo $aw_is_active('terminal-data', $au_active); ?>" href="<?php echo $B; ?>/modules/terminal/info_terminal.php">Data Terminal</a>
        <a class="nav-link<?php echo $aw_is_active('terminal-armada', $au_active); ?>" href="<?php echo $B; ?>/modules/terminal/tambah_kendaraan.php">Armada Masuk &amp; Keluar</a>
        <a class="nav-link<?php echo $aw_is_active('terminal-laporan', $au_active); ?>" href="<?php echo $B; ?>/modules/terminal/laporan.php">Petugas &amp; Laporan</a>
        <a class="nav-link<?php echo $aw_is_active('terminal-pengaturan', $au_active); ?>" href="<?php echo $B; ?>/modules/terminal/pengaturan_biaya.php">Pengaturan Biaya Retribusi</a>
    </div>

    <!-- Parkir -->
    <a class="nav-link<?php echo $aw_grp_active('parkir', $au_active) ? ' active' : ''; ?>" data-bs-toggle="collapse" href="#grpParkir" role="button" aria-expanded="<?php echo $aw_grp_active('parkir', $au_active) ? 'true' : 'false'; ?>">
        <i class="bi bi-p-circle"></i> Perparkiran <i class="bi bi-chevron-down ms-auto" style="font-size:.7rem"></i>
    </a>
    <div class="collapse<?php echo $aw_grp_open('parkir', $au_active); ?>" id="grpParkir">
        <a class="nav-link<?php echo $aw_is_active('parkir-data', $au_active); ?>" href="<?php echo $B; ?>/modules/parkir/info_parkir.php">Lokasi &amp; Data Parkir</a>
        <a class="nav-link<?php echo $aw_is_active('parkir-laporan', $au_active); ?>" href="<?php echo $B; ?>/modules/parkir/laporan.php">Laporan Retribusi</a>
 <a class="nav-link<?php echo $aw_is_active('parkir-pengaturan', $au_active); ?>" href="<?php echo $B; ?>/modules/parkir/pengaturan_biaya.php">Pengaturan Biaya Parkir</a>
    </div>

    <!-- Lalu Lintas -->
    <a class="nav-link<?php echo $aw_grp_active('lalin', $au_active) ? ' active' : ''; ?>" data-bs-toggle="collapse" href="#grpLalin" role="button" aria-expanded="<?php echo $aw_grp_active('lalin', $au_active) ? 'true' : 'false'; ?>">
        <i class="bi bi-camera-video"></i> Lalu Lintas &amp; ATCS <i class="bi bi-chevron-down ms-auto" style="font-size:.7rem"></i>
    </a>
    <div class="collapse<?php echo $aw_grp_open('lalin', $au_active); ?>" id="grpLalin">
        <a class="nav-link<?php echo $aw_is_active('lalin-kelola', $au_active); ?>" href="<?php echo $B; ?>/modules/lalin/tambah_video.php">Kelola Kamera / Video CCTV</a>
    </div>

    <?php if ($au_is_admin): ?>
    <!-- Sistem -->
    <a class="nav-link<?php echo $aw_grp_active('sistem', $au_active) ? ' active' : ''; ?>" data-bs-toggle="collapse" href="#grpSistem" role="button" aria-expanded="<?php echo $aw_grp_active('sistem', $au_active) ? 'true' : 'false'; ?>">
        <i class="bi bi-gear"></i> Sistem <i class="bi bi-chevron-down ms-auto" style="font-size:.7rem"></i>
    </a>
    <div class="collapse<?php echo $aw_grp_open('sistem', $au_active); ?>" id="grpSistem">
        <a class="nav-link<?php echo $aw_is_active('sistem-akun', $au_active); ?>" href="<?php echo $B; ?>/modules/pengaturan/panel.php">Manajemen Akun Admin</a>
        <a class="nav-link<?php echo $aw_is_active('sistem-audit', $au_active); ?>" href="<?php echo $B; ?>/modules/pengaturan/audit_log.php">Audit Log Aktivitas</a>
        <a class="nav-link<?php echo $aw_is_active('sistem-menu', $au_active); ?>" href="<?php echo $B; ?>/modules/pengaturan/setting.php">Menu Pengaturan</a>
        <a class="nav-link<?php echo $aw_is_active('sistem-layanan', $au_active); ?>" href="<?php echo $B; ?>/modules/pengaturan/setting_pelayanan.php">Pengaturan Layanan &amp; Testimoni</a>
    </div>
    <?php endif; ?>
</nav>

<header class="aw-topbar">
    <button class="btn btn-sm btn-outline-secondary d-lg-none" id="awToggle" type="button" aria-label="Menu">
        <i class="bi bi-list"></i>
    </button>
    <nav aria-label="breadcrumb" class="flex-grow-1">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="<?php echo $B; ?>/index.php" class="text-decoration-none">Beranda</a></li>
            <?php if ($aw_bidang_label !== ''): ?>
                <li class="breadcrumb-item"><?php echo e($aw_bidang_label); ?></li>
            <?php endif; ?>
            <li class="breadcrumb-item active"><?php echo e($au_title); ?></li>
        </ol>
    </nav>
    <a href="<?php echo $B; ?>/index.php" class="btn btn-sm btn-outline-primary d-none d-md-inline-flex">
        <i class="bi bi-box-arrow-up-right me-1"></i> Portal Publik
    </a>
    <span class="aw-badge-role d-none d-sm-inline"><?php echo e($au_role_label); ?></span>
    <span class="small text-muted d-none d-md-inline"><?php echo e($au_nama); ?></span>
    <a href="<?php echo $B; ?>/modules/auth/logout.php" class="btn btn-sm btn-outline-danger">
        <i class="bi bi-box-arrow-right"></i><span class="d-none d-sm-inline"> Logout</span>
    </a>
</header>

<script>
// Toggle sidebar mobile + filter tabel ringan (client-side, tanpa reload).
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('awToggle');
    var sb = document.getElementById('awSidebar');
    if (btn && sb) btn.addEventListener('click', function () { sb.classList.toggle('show'); });

    document.querySelectorAll('.aw-content table.table').forEach(function (table) {
        if (table.dataset.awFilter) return;
        table.dataset.awFilter = '1';
        var wrap = document.createElement('div');
        wrap.className = 'mb-2';
        var input = document.createElement('input');
        input.type = 'search';
        input.className = 'form-control form-control-sm';
        input.style.maxWidth = '320px';
        input.placeholder = 'Cari di tabel ini...';
        wrap.appendChild(input);
        table.parentNode.insertBefore(wrap, table);
        input.addEventListener('input', function () {
            var q = input.value.toLowerCase();
            table.querySelectorAll('tbody tr').forEach(function (tr) {
                tr.style.display = tr.textContent.toLowerCase().indexOf(q) === -1 ? 'none' : '';
            });
        });
    });
});
</script>

<div class="aw-content">
