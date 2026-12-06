<?php
/**
 * Handler terpusat modul Sistem & Pengaturan.
 *
 * GET/POST: ?aksi=simpan|update|hapus&jenis=home|pelayanan|pegawai|sistem|kantor
 * - simpan  : POST multipart (insert + upload opsional)
 * - update  : POST multipart (update + ganti upload, hapus file lama)
 * - hapus   : GET ?id=N (wajib csrf_token)
 */
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
require_once '../../core/upload.php';
require_once '../../assets/config.php';

$aksi  = $_REQUEST['aksi'] ?? '';
$jenis = $_REQUEST['jenis'] ?? '';

// Konfigurasi per jenis konten: tabel, halaman daftar, folder upload.
$CFG = [
    'home'      => ['tabel' => 'testimoni_home',      'redirect' => 'testi_home.php',             'foto_dir' => '../../assets/img/testihome/'],
    'pelayanan' => ['tabel' => 'testimoni_pelayanan', 'redirect' => 'setting_pelayanan.php',      'foto_dir' => '../../assets/img/trainers/', 'gambar_dir' => '../../assets/img/pelayanan/'],
    'pegawai'   => ['tabel' => 'testimoni_pegawai',   'redirect' => 'testi_pegawai.php',          'foto_dir' => '../../assets/img/team/'],
    'sistem'    => ['tabel' => 'testimoni_sistem',    'redirect' => 'testi_sistem.php',           'foto_dir' => '../../assets/img/testimonials/'],
    'kantor'    => ['tabel' => 'pelayanan_kantor',    'redirect' => 'setting_pelayanan_kantor.php','foto_dir' => '../../assets/img/servis/'],
];

if (!isset($CFG[$jenis])) {
    http_response_code(400);
    exit('Parameter jenis tidak valid.');
}
$cfg = $CFG[$jenis];

/** Upload file bila ada; kembalikan null bila tidak ada file / gagal. */
function sp_upload(string $field, string $dir): ?string
{
    if (empty($_FILES[$field]['name'])) {
        return null;
    }
    $name = sim_save_upload($_FILES[$field], $dir);
    if ($name === null) {
        echo "Upload {$field} gagal. Pastikan file gambar (JPG/PNG/WebP/GIF) maksimal 5MB.";
        exit;
    }
    return $name;
}

/** Hapus file lama di disk bila diganti upload baru. */
function sp_hapus_file_lama(?string $nama_file, string $dir): void
{
    if (!empty($nama_file)) {
        $path = $dir . basename($nama_file);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

if ($aksi === 'simpan') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $cfg['redirect']);
        exit;
    }
    csrf_verify();

    if ($jenis === 'pelayanan') {
        $sebutan    = trim($_POST['sebutan'] ?? '');
        $harga      = $_POST['harga'] ?? 0;
        $nama       = trim($_POST['nama'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');
        $pejabat    = trim($_POST['pejabat'] ?? '');
        $foto       = sp_upload('foto', $cfg['foto_dir']);
        $gambar     = sp_upload('gambar', $cfg['gambar_dir']);
        $sql = "INSERT INTO {$cfg['tabel']} (sebutan, harga, nama, keterangan, pejabat, foto, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param('sdsssss', $sebutan, $harga, $nama, $keterangan, $pejabat, $foto, $gambar);
    } elseif ($jenis === 'kantor') {
        $nama       = trim($_POST['nama'] ?? '');
        $jadwal     = trim($_POST['jadwal'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');
        $foto       = sp_upload('foto', $cfg['foto_dir']);
        $sql = "INSERT INTO {$cfg['tabel']} (nama, jadwal, keterangan, foto) VALUES (?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param('ssss', $nama, $jadwal, $keterangan, $foto);
    } else {
        $nama       = trim($_POST['nama'] ?? '');
        $jabatan    = trim($_POST['jabatan'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');
        $foto       = sp_upload('foto', $cfg['foto_dir']);
        $sql = "INSERT INTO {$cfg['tabel']} (nama, jabatan, keterangan, foto) VALUES (?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param('ssss', $nama, $jabatan, $keterangan, $foto);
    }

    if ($stmt && $stmt->execute()) {
        $new_id = $stmt->insert_id;
        $stmt->close();
        sim_audit_log($koneksi, 'sistem', 'tambah_konten', $cfg['tabel'], $new_id,
            "Tambah konten {$jenis}: " . trim((string)($_POST['nama'] ?? $_POST['sebutan'] ?? '')));
        $_SESSION['flash_success'] = 'Data berhasil disimpan.';
        header('Location: ' . $cfg['redirect']);
        exit;
    }
    echo 'Gagal menyimpan data.';
    $koneksi->close();
    exit;
}

if ($aksi === 'update') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $cfg['redirect']);
        exit;
    }
    csrf_verify();

    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        header('Location: ' . $cfg['redirect']);
        exit;
    }

    if ($jenis === 'pelayanan') {
        $sebutan    = trim($_POST['sebutan'] ?? '');
        $harga      = $_POST['harga'] ?? 0;
        $nama       = trim($_POST['nama'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');
        $pejabat    = trim($_POST['pejabat'] ?? '');

        $stmt_lama = $koneksi->prepare("SELECT foto, gambar FROM {$cfg['tabel']} WHERE id = ?");
        $stmt_lama->bind_param('i', $id);
        $stmt_lama->execute();
        $stmt_lama->bind_result($foto_lama, $gambar_lama);
        $stmt_lama->fetch();
        $stmt_lama->close();

        $foto = $foto_lama;
        if (($baru = sp_upload('foto', $cfg['foto_dir'])) !== null) {
            sp_hapus_file_lama($foto_lama, $cfg['foto_dir']);
            $foto = $baru;
        }
        $gambar = $gambar_lama;
        if (($baru = sp_upload('gambar', $cfg['gambar_dir'])) !== null) {
            sp_hapus_file_lama($gambar_lama, $cfg['gambar_dir']);
            $gambar = $baru;
        }

        $sql = "UPDATE {$cfg['tabel']} SET sebutan=?, harga=?, nama=?, keterangan=?, pejabat=?, foto=?, gambar=? WHERE id=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param('sdsssssi', $sebutan, $harga, $nama, $keterangan, $pejabat, $foto, $gambar, $id);
    } else {
        $nama       = trim($_POST['nama'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');
        $field2     = trim($_POST['jabatan'] ?? ($_POST['jadwal'] ?? ''));
        $kolom2     = isset($_POST['jabatan']) ? 'jabatan' : 'jadwal';

        $stmt_lama = $koneksi->prepare("SELECT foto FROM {$cfg['tabel']} WHERE id = ?");
        $stmt_lama->bind_param('i', $id);
        $stmt_lama->execute();
        $stmt_lama->bind_result($foto_lama);
        $stmt_lama->fetch();
        $stmt_lama->close();

        $foto = $foto_lama;
        if (($baru = sp_upload('foto', $cfg['foto_dir'])) !== null) {
            sp_hapus_file_lama($foto_lama, $cfg['foto_dir']);
            $foto = $baru;
        }

        $sql = "UPDATE {$cfg['tabel']} SET nama=?, {$kolom2}=?, keterangan=?, foto=? WHERE id=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param('ssssi', $nama, $field2, $keterangan, $foto, $id);
    }

    if ($stmt && $stmt->execute()) {
        $stmt->close();
        sim_audit_log($koneksi, 'sistem', 'edit_konten', $cfg['tabel'], $id,
            "Edit konten {$jenis} #{$id}");
        $_SESSION['flash_success'] = 'Data berhasil diperbarui.';
        header('Location: ' . $cfg['redirect']);
        exit;
    }
    echo 'Terjadi kesalahan. Silakan coba lagi.';
    $koneksi->close();
    exit;
}

if ($aksi === 'hapus') {
    csrf_verify_request();
    $id = (int) ($_REQUEST['id'] ?? 0);
    if ($id <= 0) {
        header('Location: ' . $cfg['redirect']);
        exit;
    }
    $stmt = $koneksi->prepare("DELETE FROM {$cfg['tabel']} WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $stmt->close();
        sim_audit_log($koneksi, 'sistem', 'hapus_konten', $cfg['tabel'], $id,
            "Hapus konten {$jenis} #{$id}");
        $_SESSION['flash_success'] = 'Data berhasil dihapus.';
        header('Location: ' . $cfg['redirect']);
        exit;
    }
    echo 'Terjadi kesalahan saat menghapus data.';
    $koneksi->close();
    exit;
}

http_response_code(400);
exit('Aksi tidak valid.');
