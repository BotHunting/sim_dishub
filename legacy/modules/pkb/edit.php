<?php
require_once __DIR__ . '/_init.php';

// ============================================================
// Edit data PKB terpusat â€” menangani 6 layanan
// GET  ?layanan=<key>&id=<id>  -> form edit
// POST ?layanan=<key>&id=<id>  -> update (csrf_verify)
// ============================================================

sim_require_login('../auth/login.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

$LAYANAN = [
    'mutasi_masuk'      => ['label' => 'Mutasi Masuk',       'kolom' => 'tujuan'],
    'mutasi_keluar'     => ['label' => 'Mutasi Keluar',      'kolom' => 'tujuan'],
    'numpanguji_masuk'  => ['label' => 'Numpang Uji Masuk',  'kolom' => 'tujuan'],
    'numpanguji_keluar' => ['label' => 'Numpang Uji Keluar', 'kolom' => 'tujuan'],
    'rubah_bentuk'      => ['label' => 'Rubah Bentuk',       'kolom' => 'rubah_bentuk_ke'],
    'rubah_sifat'       => ['label' => 'Rubah Sifat',        'kolom' => 'rubah_sifat'],
];

$layanan = (string)($_REQUEST['layanan'] ?? '');
$id      = (int)($_REQUEST['id'] ?? 0);
if (!isset($LAYANAN[$layanan]) || $id <= 0) {
    header('Location: dashboard.php');
    exit;
}
$tabel = $layanan;
$kolom = $LAYANAN[$layanan]['kolom'];
$label = $LAYANAN[$layanan]['label'];

// Ambil data existing
$stmt = $koneksi->prepare("SELECT * FROM `$tabel` WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    header('Location: dashboard.php');
    exit;
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $nomor_kendaraan = sim_clean_vehicle_code($_POST['nomor_kendaraan'] ?? '');
    $nomor_uji       = sim_clean_vehicle_code($_POST['nomor_uji'] ?? '');

    // Aturan 1 permohonan per nomor uji dalam 3 bulan (kecuali reject)
    $dup = pkb_cari_anti_duplikat($koneksi, $nomor_uji, $tabel, $id);
    if ($dup !== null) {
        $tgl = date('d-m-Y', strtotime($dup['created_at']));
        $error = "Nomor uji {$nomor_uji} sudah memiliki permohonan {$dup['layanan']} berstatus " . strtoupper($dup['status_verifikasi']) . " pada {$tgl}. Data tidak dapat diubah ke nomor uji tersebut (kecuali status sebelumnya REJECT).";
    } else {
    $nama_pemilik    = strtoupper(trim((string)$_POST['nama_pemilik']));
    $kolom_val       = strtoupper(trim((string)$_POST[$kolom]));
    $nomor_surat     = strtoupper(trim((string)$_POST['nomor_surat']));
    $link_gdrive     = trim((string)$_POST['link_file_gdrive']);

    $sql = "UPDATE `$tabel` SET nomor_kendaraan=?, nomor_uji=?, nama_pemilik=?, `$kolom`=?, nomor_surat=?, link_file_gdrive=? WHERE id=?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param('ssssssi', $nomor_kendaraan, $nomor_uji, $nama_pemilik, $kolom_val, $nomor_surat, $link_gdrive, $id);
    if ($stmt->execute()) {
        sim_audit_log($koneksi, 'pkb', 'edit', $tabel, $id,
            "Edit {$label} — nomor uji {$nomor_uji}");
        header('Location: dashboard.php?status=updated');
        exit;
    }
    error_log("edit PKB gagal [$layanan#$id]: " . $stmt->error);
    $error = 'Gagal menyimpan perubahan. Coba lagi.';
    $stmt->close();
    }
}
?>
<?php include '../../views/layouts/admin_header.php'; ?>

<main class="main">
    <section class="section">
        <div class="container" style="max-width: 760px;">
            <h3 class="mb-3">Edit <?= e($label) ?></h3>
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <div class="card shadow-sm"><div class="card-body">
                <form method="POST" action="edit.php?layanan=<?= e($layanan) ?>&id=<?= $id ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Nomor Kendaraan</label>
                        <input type="text" class="form-control" name="nomor_kendaraan" style="text-transform:uppercase" placeholder="Contoh: L1401ZF" value="<?= e($row['nomor_kendaraan']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Uji</label>
                        <input type="text" class="form-control" name="nomor_uji" style="text-transform:uppercase" placeholder="Contoh: 123456789012" value="<?= e($row['nomor_uji']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Pemilik</label>
                        <input type="text" class="form-control" name="nama_pemilik" value="<?= e($row['nama_pemilik']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= $kolom === 'tujuan' ? 'Daerah Tujuan / Asal' : ($kolom === 'rubah_bentuk_ke' ? 'Rubah Bentuk Ke' : 'Rubah Sifat Ke') ?></label>
                        <input type="text" class="form-control" name="<?= e($kolom) ?>" value="<?= e($row[$kolom]) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Surat</label>
                        <input type="text" class="form-control" name="nomor_surat" value="<?= e($row['nomor_surat']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link File Google Drive</label>
                        <input type="url" class="form-control" name="link_file_gdrive" value="<?= e($row['link_file_gdrive']) ?>">
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary">Kembali</a>
                </form>
            </div></div>
        </div>
    </section>
</main>

<?php include '../../views/layouts/admin_footer.php'; ?>
