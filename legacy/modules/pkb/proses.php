<?php
/**
 * Handler terpusat Data Pegawai PKB.
 *
 * ?aksi=simpan  — POST multipart (insert + foto wajib)
 * ?aksi=update  — POST multipart (update + ganti foto opsional)
 * ?aksi=hapus   — GET ?id=N (wajib csrf_token)
 */
require_once __DIR__ . '/_init.php';
require_once __DIR__ . '/../../core/upload.php';

sim_require_login('../auth/login.php');

$aksi = $_REQUEST['aksi'] ?? '';
$dir  = 'assets/img/trainers/';

/** Upload foto; kembalikan null bila tidak ada file. */
function pkb_upload_foto(array $file, string $dir): ?string
{
    if (empty($file['name'])) {
        return null;
    }
    $name = sim_save_upload($file, $dir, ['jpg', 'jpeg', 'png', 'gif'], 2097152);
    if ($name === null) {
        $_SESSION['flash_error'] = 'Upload foto gagal. Gunakan JPG/PNG/GIF, maks 2MB.';
    }
    return $name;
}

/** Hapus file foto lama di disk. */
function pkb_hapus_foto(?string $nama_file, string $dir): void
{
    if (!empty($nama_file)) {
        $path = $dir . basename($nama_file);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

$kembali = 'trainers.php';

if ($aksi === 'simpan') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $kembali);
        exit;
    }
    csrf_verify();

    $nama       = trim((string)($_POST['nama'] ?? ''));
    $jabatan    = trim((string)($_POST['jabatan'] ?? ''));
    $deskripsi  = trim((string)($_POST['deskripsi'] ?? ''));
    $twitter    = trim((string)($_POST['twitter'] ?? ''));
    $facebook   = trim((string)($_POST['facebook'] ?? ''));
    $instagram  = trim((string)($_POST['instagram'] ?? ''));
    $linkedin   = trim((string)($_POST['linkedin'] ?? ''));

    $foto = pkb_upload_foto($_FILES['foto'] ?? [], $dir);
    if ($foto === null) {
        header('Location: tambah_pegawai.php');
        exit;
    }

    $stmt = $koneksi->prepare(
        "INSERT INTO pegawai_pkb (nama, jabatan, deskripsi, foto, twitter, facebook, instagram, linkedin)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('ssssssss', $nama, $jabatan, $deskripsi, $foto, $twitter, $facebook, $instagram, $linkedin);

    if ($stmt->execute()) {
        sim_audit_log($koneksi, 'pkb', 'tambah_pegawai', 'pegawai_pkb', $stmt->insert_id, "Tambah pegawai PKB: {$nama}");
        $_SESSION['flash_success'] = 'Data pegawai berhasil ditambahkan.';
    } else {
        pkb_hapus_foto($foto, $dir);
        $_SESSION['flash_error'] = 'Gagal menyimpan data pegawai.';
    }
    $stmt->close();
    header('Location: ' . $kembali);
    exit;
}

if ($aksi === 'update') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $kembali);
        exit;
    }
    csrf_verify();

    $id         = (int)($_POST['id'] ?? 0);
    $nama       = trim((string)($_POST['nama'] ?? ''));
    $jabatan    = trim((string)($_POST['jabatan'] ?? ''));
    $deskripsi  = trim((string)($_POST['deskripsi'] ?? ''));
    $twitter    = trim((string)($_POST['twitter'] ?? ''));
    $facebook   = trim((string)($_POST['facebook'] ?? ''));
    $instagram  = trim((string)($_POST['instagram'] ?? ''));
    $linkedin   = trim((string)($_POST['linkedin'] ?? ''));

    if ($id <= 0) {
        header('Location: ' . $kembali);
        exit;
    }

    $stmt_lama = $koneksi->prepare("SELECT foto FROM pegawai_pkb WHERE id = ? LIMIT 1");
    $stmt_lama->bind_param('i', $id);
    $stmt_lama->execute();
    $stmt_lama->bind_result($foto_lama);
    $stmt_lama->fetch();
    $stmt_lama->close();

    $foto = $foto_lama;
    if (($baru = pkb_upload_foto($_FILES['foto'] ?? [], $dir)) !== null) {
        pkb_hapus_foto($foto_lama, $dir);
        $foto = $baru;
    }

    $stmt = $koneksi->prepare(
        "UPDATE pegawai_pkb SET nama=?, jabatan=?, deskripsi=?, foto=?, twitter=?, facebook=?, instagram=?, linkedin=? WHERE id=?"
    );
    $stmt->bind_param('ssssssssi', $nama, $jabatan, $deskripsi, $foto, $twitter, $facebook, $instagram, $linkedin, $id);

    if ($stmt->execute()) {
        sim_audit_log($koneksi, 'pkb', 'edit_pegawai', 'pegawai_pkb', $id, "Edit pegawai PKB: {$nama}");
        $_SESSION['flash_success'] = 'Data pegawai berhasil diperbarui.';
    } else {
        $_SESSION['flash_error'] = 'Gagal memperbarui data pegawai.';
    }
    $stmt->close();
    header('Location: ' . $kembali);
    exit;
}

if ($aksi === 'hapus') {
    csrf_verify_request();
    $id = (int)($_REQUEST['id'] ?? 0);

    if ($id > 0) {
        $stmt_lama = $koneksi->prepare("SELECT foto FROM pegawai_pkb WHERE id = ? LIMIT 1");
        $stmt_lama->bind_param('i', $id);
        $stmt_lama->execute();
        $stmt_lama->bind_result($foto_lama);
        $stmt_lama->fetch();
        $stmt_lama->close();

        $stmt = $koneksi->prepare("DELETE FROM pegawai_pkb WHERE id = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            pkb_hapus_foto($foto_lama, $dir);
            sim_audit_log($koneksi, 'pkb', 'hapus_pegawai', 'pegawai_pkb', $id, 'Hapus pegawai PKB');
            $_SESSION['flash_success'] = 'Data pegawai berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus data pegawai.';
        }
        $stmt->close();
    } else {
        $_SESSION['flash_error'] = 'Parameter tidak valid.';
    }
    header('Location: ' . $kembali);
    exit;
}

http_response_code(400);
exit('Aksi tidak valid.');
