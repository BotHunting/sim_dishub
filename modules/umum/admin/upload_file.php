<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../core/Csrf.php';
require_once '../../../core/upload.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

// Mulai sesi
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Sertakan file koneksi ke database
require_once '../../../assets/config.php';

// Inisialisasi variabel untuk menyimpan pesan error
$error = '';

// Periksa apakah ID jabatan telah diterima melalui POST
if (!isset($_POST['id'])) {
    header("Location: jabatan.php");
    exit;
}

$id = ctype_digit((string) ($_POST['id'] ?? '')) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
    header("Location: jabatan.php");
    exit;
}

// Query untuk mengambil data jabatan berdasarkan ID
$stmt = $koneksi->prepare("SELECT * FROM jabatan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// Periksa apakah query berhasil dijalankan dan data ditemukan
if ($result && $result->num_rows > 0) {
    $jabatan = $result->fetch_assoc();
} else {
    // Redirect ke halaman daftar jabatan jika data tidak ditemukan
    header("Location: jabatan.php");
    exit;
}

// Periksa apakah file PDF telah dipilih untuk diunggah
if (isset($_FILES["file_pdf"]) && $_FILES["file_pdf"]["error"] == UPLOAD_ERR_OK) {
    // Gunakan helper upload aman: validasi ekstensi, MIME, ukuran, nama acak
    // Hanya izinkan PDF, max 5MB
    $saved = sim_save_upload($_FILES["file_pdf"], '../templates/anjab/', ['pdf'], 5242880);

    if ($saved !== null) {
        // Simpan nama file (random) dalam kolom 'anjab' dalam tabel 'jabatan'
        $query_update = "UPDATE jabatan SET anjab = ? WHERE id = ?";
        $stmt = $koneksi->prepare($query_update);
        $stmt->bind_param('si', $saved, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'File berhasil diunggah.';
        } else {
            error_log("upload_file error: " . $stmt->error);
            $error = "Gagal menyimpan ke database.";
        }
        $stmt->close();
    } else {
        $error = "Upload gagal. Pastikan file PDF (maks 5MB) dan tidak korup.";
    }
} else {
    $error = "Tidak ada file yang diunggah atau terjadi kesalahan upload.";
}

// Jika terdapat error, kembalikan ke halaman edit jabatan dengan pesan error
if ($error) {
    $_SESSION['error'] = $error;
}

// Redirect ke halaman edit jabatan
header("Location: edit_jabatan.php?id=" . $id);
exit;