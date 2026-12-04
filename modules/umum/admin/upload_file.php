<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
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
if ($_FILES["file_pdf"]["error"] == UPLOAD_ERR_OK) {
    // Upload file PDF
    $target_dir = "../templates/anjab/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    $file_name = $_FILES["file_pdf"]["name"];
    $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
    $nama_jabatan_safe = preg_replace('/[^\w\-]/', '_', $jabatan['nama_jabatan']);
    $new_file_name = $nama_jabatan_safe . "." . $file_extension;
    $target_file = $target_dir . basename($new_file_name);
    $uploadOk = 1;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Periksa apakah file sudah ada
    if (file_exists($target_file)) {
        $error = "File sudah ada.";
        $uploadOk = 0;
    }

    // Periksa ekstensi file
    if ($file_type != "pdf") {
        $error = "Hanya file PDF yang diizinkan.";
        $uploadOk = 0;
    }

    // Periksa ukuran file
    if ($_FILES["file_pdf"]["size"] > 500000) {
        $error = "Ukuran file terlalu besar.";
        $uploadOk = 0;
    }

    // Jika semua valid, upload file
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["file_pdf"]["tmp_name"], $target_file)) {
            // Simpan nama file dalam kolom 'anjab' dalam tabel 'jabatan'
            $query_update = "UPDATE jabatan SET anjab = ? WHERE id = ?";

            // Persiapkan statement
            $stmt = $koneksi->prepare($query_update);
            $stmt->bind_param('si', $new_file_name, $id);

            // Jalankan query
            if ($stmt->execute()) {
                // Notifikasi sukses
                $_SESSION['success'] = 'File berhasil diunggah.';
            } else {
                $error = "Error: " . $koneksi->error;
            }
        } else {
            $error = "Terjadi kesalahan saat mengupload file.";
        }
    }
} else {
    $error = "Terjadi kesalahan saat mengupload file.";
}

// Jika terdapat error, kembalikan ke halaman edit jabatan dengan pesan error
if ($error) {
    $_SESSION['error'] = $error;
}

// Redirect ke halaman edit jabatan
header("Location: edit_jabatan.php?id=" . $id);
exit;
