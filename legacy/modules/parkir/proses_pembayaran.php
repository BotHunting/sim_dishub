<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
// Sertakan file koneksi.php untuk terhubung ke database
require_once('../../assets/config.php');

// Inisialisasi variabel
$id_kendaraan = $waktu_masuk = $waktu_keluar = $biaya = $status = $bulan_laporan = $tahun_laporan = $nama = '';

// Memeriksa apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mendapatkan data dari form
    $id_kendaraan = (int) $_POST["kendaraan"];
    $biaya = (int) $_POST["biaya"];
    $petugas_id = (int) $_POST["petugas"];

    // Mendapatkan nomor kendaraan, jenis kendaraan, dan waktu masuk dari tabel kendaraan
    $sql_kendaraan = "SELECT nomor_kendaraan, jenis_kendaraan, waktu_masuk, lokasi_parkir FROM kendaraan WHERE id = ?";
    if ($stmt_kendaraan = $koneksi->prepare($sql_kendaraan)) {
        // Bind parameter ke query
        $stmt_kendaraan->bind_param("i", $id_kendaraan);
        // Eksekusi query
        $stmt_kendaraan->execute();
        // Ambil hasil query
        $result_kendaraan = $stmt_kendaraan->get_result();
        // Ambil baris data
        $row_kendaraan = $result_kendaraan->fetch_assoc();
        // Set nilai variabel
        $nomor_kendaraan = $row_kendaraan["nomor_kendaraan"];
        $jenis_kendaraan = $row_kendaraan["jenis_kendaraan"];
        $waktu_masuk = $row_kendaraan["waktu_masuk"];
        $lokasi_parkir = $row_kendaraan["lokasi_parkir"];
        // Tutup statement
        $stmt_kendaraan->close();
    }

    // Mendapatkan waktu keluar saat ini (WIT)
    date_default_timezone_set('Asia/Jayapura'); // Set zona waktu WIT (Asia/Jayapura)
    $waktu_keluar = date('Y-m-d H:i:s');

    // Hitung ulang biaya di server berdasarkan tarif_parkir (jangan percaya nilai POST)
    $koneksi->query("CREATE TABLE IF NOT EXISTS tarif_parkir (
        id INT AUTO_INCREMENT PRIMARY KEY,
        jenis_kendaraan VARCHAR(50) NOT NULL UNIQUE,
        tarif_jam_pertama INT NOT NULL DEFAULT 0,
        tarif_per_jam INT NOT NULL DEFAULT 0,
        batas_maksimal_24jam INT NOT NULL DEFAULT 0,
        tarif_lebih_24jam INT NOT NULL DEFAULT 0,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $tarif_default = ['Motor' => [2000,2000,10000,10000], 'Mobil' => [3000,3000,20000,20000], 'Truk/Bus' => [5000,5000,40000,40000]];
    $tarif_row = null;
    if ($stmt_t = $koneksi->prepare("SELECT tarif_jam_pertama, tarif_per_jam, batas_maksimal_24jam, tarif_lebih_24jam FROM tarif_parkir WHERE jenis_kendaraan = ?")) {
        $stmt_t->bind_param("s", $jenis_kendaraan);
        $stmt_t->execute();
        $tarif_row = $stmt_t->get_result()->fetch_assoc();
        $stmt_t->close();
    }
    if (!$tarif_row && isset($tarif_default[$jenis_kendaraan])) {
        [$tarif_row['tarif_jam_pertama'], $tarif_row['tarif_per_jam'], $tarif_row['batas_maksimal_24jam'], $tarif_row['tarif_lebih_24jam']] = $tarif_default[$jenis_kendaraan];
    }
    $durasi_menit = max(1, (int)ceil((strtotime($waktu_keluar) - strtotime($waktu_masuk)) / 60));
    $durasi_jam   = $durasi_menit / 60;
    if ($tarif_row) {
        $jp  = (int)$tarif_row['tarif_jam_pertama'];
        $pj  = (int)$tarif_row['tarif_per_jam'];
        $bm  = (int)$tarif_row['batas_maksimal_24jam'];
        $t24 = (int)$tarif_row['tarif_lebih_24jam'];
        $jam_bulat = max(1, (int)ceil($durasi_jam));
        if ($jam_bulat <= 24) {
            $biaya = $jp + ($jam_bulat - 1) * $pj;
            if ($bm > 0 && $biaya > $bm) $biaya = $bm;
        } else {
            $hari   = intdiv($jam_bulat, 24);
            $sisa   = $jam_bulat % 24;
            $perHari = $t24 > 0 ? $t24 : ($bm > 0 ? $bm : 0);
            $biaya = $hari * $perHari;
            if ($sisa > 0) {
                $biayaSisa = $jp + ($sisa - 1) * $pj;
                if ($bm > 0 && $biayaSisa > $bm) $biayaSisa = $bm;
                $biaya += $biayaSisa;
            }
        }
    } else {
        $biaya = 0;
    }

    // Mendapatkan nama petugas berdasarkan id
    $sql_petugas = "SELECT nama FROM petugas_parkir WHERE id = ?";
    if ($stmt_petugas = $koneksi->prepare($sql_petugas)) {
        // Bind parameter ke query
        $stmt_petugas->bind_param("i", $petugas_id);
        // Eksekusi query
        $stmt_petugas->execute();
        // Ambil hasil query
        $result_petugas = $stmt_petugas->get_result();
        // Ambil baris data
        $row_petugas = $result_petugas->fetch_assoc();
        // Set nilai variabel
        $nama = $row_petugas["nama"];
        // Tutup statement
        $stmt_petugas->close();
    }

    // Mendapatkan bulan dan tahun saat ini
    $bulan_laporan = date('m');
    $tahun_laporan = date('Y');

    // Query untuk menyimpan data pembayaran ke tabel laporan_parkir
    $sql_laporan_parkir = "INSERT INTO laporan_parkir (id_kendaraan, nomor_kendaraan, jenis_kendaraan, waktu_masuk, waktu_keluar, biaya_parkir, status, bulan_laporan, tahun_laporan, nama, lokasi_parkir) VALUES (?, ?, ?, ?, ?, ?, 'Keluar', ?, ?, ?, ?)";
    if ($stmt_laporan_parkir = $koneksi->prepare($sql_laporan_parkir)) {
        // Bind parameter ke query
        $stmt_laporan_parkir->bind_param("isssssdiss", $id_kendaraan, $nomor_kendaraan, $jenis_kendaraan, $waktu_masuk, $waktu_keluar, $biaya, $bulan_laporan, $tahun_laporan, $nama, $lokasi_parkir);
        // Eksekusi query
        $stmt_laporan_parkir->execute();
        // Tutup statement
        $stmt_laporan_parkir->close();
    }

    // Update status kendaraan menjadi Keluar (kolom waktu_keluar tidak ada di tabel kendaraan;
    // waktu keluar tersimpan di laporan_parkir.waktu_keluar)
    $sql_update = "UPDATE kendaraan SET status = 'Keluar' WHERE id = ? AND status = 'Masuk'";
    if ($stmt_update = $koneksi->prepare($sql_update)) {
        $stmt_update->bind_param("i", $id_kendaraan);
        $stmt_update->execute();
        $stmt_update->close();
    }

    $_SESSION['flash_success'] = "Pembayaran retribusi " . $nomor_kendaraan . " berhasil dicatat.";
    header("Location: pembayaran.php");
    exit();
}

// Tutup koneksi database
$koneksi->close();
