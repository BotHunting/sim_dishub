<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
include_once '../../../assets/config.php'; // This file includes config.php, so no direct change here.

// Inisialisasi variabel
$id_disposisi = $tanggal = $pengirim = $penerima = $judul = $isi = $file_upload = $status = "";
$error = "";

// Cek apakah parameter id_disposisi disertakan dalam URL
if (isset($_POST['id_disposisi']) && !empty(trim($_POST['id_disposisi']))) {
    // Mendapatkan nilai id_disposisi dari form
    $id_disposisi = $_POST['id_disposisi'];

    // Validasi input
    $input_error = false;
    if (empty(trim($_POST['tanggal'])) || empty(trim($_POST['pengirim'])) || empty(trim($_POST['penerima'])) || empty(trim($_POST['judul'])) || empty(trim($_POST['isi'])) || empty(trim($_POST['status']))) {
        $error = "Semua kolom harus diisi";
        $input_error = true;
    } else {
        // Ambil nilai dari form
        $tanggal = $_POST['tanggal'];
        $pengirim = $_POST['pengirim'];
        $penerima = $_POST['penerima'];
        $judul = $_POST['judul'];
        $isi = $_POST['isi'];
        $status = $_POST['status'];

        // Cek apakah ada file yang diupload
        if ($_FILES["file"]["name"] != '') {
            // Mendapatkan informasi file yang diupload
            $file_name = basename($_FILES["file"]["name"]);
            $file_temp = $_FILES["file"]["tmp_name"];
            $file_type = $_FILES["file"]["type"];

            // Direktori tujuan untuk menyimpan file
            $target_dir = "lib/disposisi/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            // Membuat nama file baru dengan tambahan "ACC" (sanitasi pengirim agar aman untuk nama file)
            $pengirim_safe = preg_replace('/[^\w\-]/', '_', $pengirim);
            $new_file_name = $pengirim_safe . "_" . $id_disposisi . "_ACC." . pathinfo($file_name, PATHINFO_EXTENSION);
            $target_file = $target_dir . $new_file_name;

            // Hapus file sebelumnya jika ada (ambil nama file lama dari database)
            $stmt_old = $koneksi->prepare("SELECT file_google_drive FROM disposisi WHERE id = ?");
            $stmt_old->bind_param("i", $id_disposisi);
            $stmt_old->execute();
            $stmt_old->bind_result($file_lama_db);
            $stmt_old->fetch();
            $stmt_old->close();

            if (!empty($file_lama_db)) {
                $path_lama = "lib/disposisi/" . basename($file_lama_db);
                if (is_file($path_lama)) {
                    unlink($path_lama);
                }
            }

            // Update data disposisi tanpa file lama
            $stmt_clear = $koneksi->prepare("UPDATE disposisi SET file_google_drive = NULL WHERE id = ?");
            $stmt_clear->bind_param("i", $id_disposisi);
            $stmt_clear->execute();
            $stmt_clear->close();

            // Batasi ekstensi file yang diizinkan
            $ext_izin = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'];
            $ext_file = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if (!in_array($ext_file, $ext_izin, true)) {
                $error = "Ekstensi file tidak diizinkan.";
            } elseif (move_uploaded_file($file_temp, $target_file)) {
                // Persiapkan statement SQL untuk mengupdate informasi barang dalam database, termasuk foto baru
                $query = "UPDATE disposisi SET tanggal=?, pengirim=?, penerima=?, judul=?, isi=?, file_google_drive=?, status=? WHERE id=?";
                $stmt = $koneksi->prepare($query);
                $stmt->bind_param("sssssssi", $tanggal, $pengirim, $penerima, $judul, $isi, $new_file_name, $status, $id_disposisi);
                if ($stmt->execute()) {
                    // Redirect ke halaman disposisi setelah berhasil update
                    header("Location: disposisi.php");
                    exit();
                } else {
                    $error = "Oops! Terjadi kesalahan. Silakan coba lagi nanti.";
                }
            } else {
                $error = "Terjadi kesalahan saat mengupload file.";
            }
        } else {
            // Update data ke database tanpa mengubah file
            $query = "UPDATE disposisi SET tanggal=?, pengirim=?, penerima=?, judul=?, isi=?, status=? WHERE id=?";
            $stmt = $koneksi->prepare($query);
            $stmt->bind_param("ssssssi", $tanggal, $pengirim, $penerima, $judul, $isi, $status, $id_disposisi);
            if ($stmt->execute()) {
                // Redirect ke halaman disposisi setelah berhasil update
                header("Location: disposisi.php");
                exit();
            } else {
                $error = "Oops! Terjadi kesalahan. Silakan coba lagi nanti.";
            }
        }
    }
} else {
    $error = "ID disposisi tidak valid";
}

// Tampilkan pesan error jika ada
if (!empty($error)) {
    echo $error;
}
