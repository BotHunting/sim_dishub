<?php
require_once '../../core/auth.php';
sim_require_kepala('../auth/login.php');
require_once '../../assets/config.php';

// ============================================================
// Audit Log — riwayat aktivitas penting sistem (khusus Kepala)
// Filter: modul, aksi, kata kunci; paginasi 50 baris.
// ============================================================

sim_audit_ensure($koneksi);

$filter_modul  = trim((string)($_GET['modul'] ?? ''));
$filter_aksi   = trim((string)($_GET['aksi'] ?? ''));
$filter_q      = trim((string)($_GET['q'] ?? ''));
$halaman       = max(1, (int)($_GET['hal'] ?? 1));
$per_halaman   = 50;
$offset        = ($halaman - 1) * $per_halaman;

$conds  = [];
$params = [];
$types  = '';
if ($filter_modul !== '') {
    $conds[] = 'modul = ?';
    $params[] = $filter_modul;
    $types .= 's';
}
if ($filter_aksi !== '') {
    $conds[] = 'aksi = ?';
    $params[] = $filter_aksi;
    $types .= 's';
}
if ($filter_q !== '') {
    $conds[] = '(username LIKE ? OR ringkasan LIKE ? OR target_tabel LIKE ?)';
    $like = '%' . $filter_q . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}
$where = $conds ? ' WHERE ' . implode(' AND ', $conds) : '';

// Total untuk paginasi
$total = 0;
$stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM audit_log{$where}");
if ($stmt) {
    if ($types !== '') { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $stmt->bind_result($total);
    $stmt->fetch();
    $stmt->close();
}
$total_halaman = max(1, (int)ceil($total / $per_halaman));
$halaman = min($halaman, $total_halaman);
$offset  = ($halaman - 1) * $per_halaman;

// Data
$rows = [];
$stmt = $koneksi->prepare(
    "SELECT id, username, role, modul, aksi, target_tabel, target_id, ringkasan, ip_address, created_at
     FROM audit_log{$where} ORDER BY created_at DESC, id DESC LIMIT {$per_halaman} OFFSET {$offset}"
);
if ($stmt) {
    if ($types !== '') { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) { $rows[] = $r; }
    $stmt->close();
}

// Opsi filter dari data aktual
$opsi_modul = [];
$opsi_aksi  = [];
if ($r = $koneksi->query("SELECT DISTINCT modul FROM audit_log ORDER BY modul")) {
    while ($row = $r->fetch_assoc()) { $opsi_modul[] = $row['modul']; }
}
if ($r = $koneksi->query("SELECT DISTINCT aksi FROM audit_log ORDER BY aksi")) {
    while ($row = $r->fetch_assoc()) { $opsi_aksi[] = $row['aksi']; }
}

// Badge warna per aksi
$badge_aksi = static function (string $aksi): string {
    $map = [
        'status' => 'info', 'ttd' => 'dark', 'approve' => 'success',
        'hapus' => 'danger', 'tambah' => 'success', 'edit' => 'warning',
        'pinjam' => 'primary', 'kembalikan' => 'success', 'input' => 'primary',
    ];
    foreach ($map as $k => $c) {
        if (str_contains($aksi, $k)) { return $c; }
    }
    return 'secondary';
};
$badge_modul = static function (string $modul): string {
    return ['pkb' => 'primary', 'umum' => 'success', 'sistem' => 'dark'][$modul] ?? 'secondary';
};

// URL paginasi preserving filter
$qs = static function (int $h) use ($filter_modul, $filter_aksi, $filter_q): string {
    $p = array_filter(['modul' => $filter_modul, 'aksi' => $filter_aksi, 'q' => $filter_q, 'hal' => $h > 1 ? $h : null]);
    return 'audit_log.php' . ($p ? '?' . http_build_query($p) : '');
};

$page_title  = 'Audit Log Aktivitas';
$active_menu = 'sistem-audit';
include('../../views/layouts/admin_header.php');
?>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-journal-text me-2"></i>Audit Log Aktivitas Sistem</h5>
                <span class="badge bg-secondary"><?php echo (int)$total; ?> catatan</span>
            </div>
            <form method="get" class="d-flex flex-wrap gap-2 align-items-center">
                <select name="modul" class="form-select form-select-sm" style="width:auto">
                    <option value="">Semua Modul</option>
                    <?php foreach ($opsi_modul as $m): ?>
                        <option value="<?php echo e($m); ?>" <?php echo $filter_modul === $m ? 'selected' : ''; ?>><?php echo e($m); ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="aksi" class="form-select form-select-sm" style="width:auto">
                    <option value="">Semua Aksi</option>
                    <?php foreach ($opsi_aksi as $a): ?>
                        <option value="<?php echo e($a); ?>" <?php echo $filter_aksi === $a ? 'selected' : ''; ?>><?php echo e($a); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="search" name="q" class="form-control form-control-sm" placeholder="Cari user / ringkasan..." value="<?php echo e($filter_q); ?>" style="width:220px">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <?php if ($filter_modul !== '' || $filter_aksi !== '' || $filter_q !== ''): ?>
                    <a href="audit_log.php" class="btn btn-sm btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:14%">Waktu</th>
                            <th style="width:14%">Pengguna</th>
                            <th style="width:9%">Modul</th>
                            <th style="width:11%">Aksi</th>
                            <th style="width:16%">Target</th>
                            <th>Ringkasan</th>
                            <th style="width:10%">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td class="text-nowrap small"><?php echo e(date('d-m-Y H:i:s', strtotime($r['created_at']))); ?></td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($r['username'] !== '' ? $r['username'] : '(publik)'); ?></div>
                                    <div class="text-muted" style="font-size:.72rem"><?php echo e($r['role']); ?></div>
                                </td>
                                <td><span class="badge bg-<?php echo e($badge_modul($r['modul'])); ?>"><?php echo e($r['modul']); ?></span></td>
                                <td><span class="badge bg-<?php echo e($badge_aksi($r['aksi'])); ?>"><?php echo e($r['aksi']); ?></span></td>
                                <td class="small">
                                    <?php echo e($r['target_tabel'] ?? '-'); ?>
                                    <?php if (!empty($r['target_id'])): ?>#<?php echo e($r['target_id']); ?><?php endif; ?>
                                </td>
                                <td class="small"><?php echo e($r['ringkasan'] ?? ''); ?></td>
                                <td class="small text-muted"><?php echo e($r['ip_address']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada catatan audit<?php echo ($filter_modul !== '' || $filter_aksi !== '' || $filter_q !== '') ? ' untuk filter ini' : ''; ?>.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if ($total_halaman > 1): ?>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <span class="text-muted small">Halaman <?php echo $halaman; ?> dari <?php echo $total_halaman; ?></span>
            <nav><ul class="pagination pagination-sm mb-0">
                <?php for ($h = max(1, $halaman - 2); $h <= min($total_halaman, $halaman + 2); $h++): ?>
                    <li class="page-item <?php echo $h === $halaman ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo e($qs($h)); ?>"><?php echo $h; ?></a>
                    </li>
                <?php endfor; ?>
            </ul></nav>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include('../../views/layouts/admin_footer.php'); ?>
