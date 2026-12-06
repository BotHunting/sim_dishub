<?php
/**
 * Library bersama input armada terminal (masuk/keluar).
 * Dipakai oleh form_tambah_kendaraan_*.php dan tambah_kendaraan.php.
 */

if (!function_exists('armada_dt')) {
    /** Konversi datetime-local (YYYY-MM-DDTHH:MM) -> MySQL datetime. */
    function armada_dt(?string $val): ?string
    {
        $val = trim((string)$val);
        if ($val === '') return null;
        $val = str_replace('T', ' ', $val);
        if (strlen($val) === 16) $val .= ':00';
        return $val;
    }
}

if (!function_exists('armada_uc')) {
    /** Huruf kapital, spasi tetap dipertahankan (untuk trayek/tujuan/terminal). */
    function armada_uc(?string $val): string
    {
        return mb_strtoupper(trim((string)$val), 'UTF-8');
    }
}

if (!function_exists('armada_ensure_jenis')) {
    /**
     * Auto-migration ringan: pastikan kolom jenis_angkutan ada di
     * kendaraan_masuk & kendaraan_keluar. Aman dipanggil berulang kali.
     */
    function armada_ensure_jenis(mysqli $koneksi): void
    {
        static $done = false;
        if ($done) return;
        $done = true;
        foreach (['kendaraan_masuk', 'kendaraan_keluar'] as $t) {
            // Gunakan prepared statement yang aman untuk memeriksa kolom
            $stmt = $koneksi->prepare("SHOW COLUMNS FROM ? LIKE ?");
            if ($stmt) {
                $stmt->bind_param("ss", $t, 'jenis_angkutan');
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result && $result->num_rows === 0) {
                    // Gunakan backticks secara manual dengan hati-hati - nama tabel telah di-whitelist
                    $sql_alter = "ALTER TABLE `$t` ADD COLUMN jenis_angkutan VARCHAR(100) NULL AFTER nomor_kendaraan";
                    $koneksi->query($sql_alter);
                }
                $stmt->close();
            }
        }
    }
}

if (!function_exists('armada_simpan_masuk')) {
    /**
     * Simpan armada masuk. Mengembalikan ['ok'=>bool, 'err'=>string, 'nomor'=>string].
     */
    function armada_simpan_masuk(mysqli $koneksi, array $post): array
    {
        armada_ensure_jenis($koneksi);
        $nomor    = sim_clean_vehicle_code($post['nomor_kendaraan'] ?? '');
        $jenis    = ($j = armada_uc($post['jenis_angkutan'] ?? '')) === '' ? null : $j;
        $trayek   = armada_uc($post['trayek'] ?? '');
        $waktu    = armada_dt($post['waktu_kedatangan'] ?? '');
        $penumpang = filter_var($post['jumlah_penumpang_masuk'] ?? null, FILTER_VALIDATE_INT);
        $asal     = armada_uc($post['asal_terminal'] ?? '');

        if ($nomor === '' || $trayek === '' || !$waktu || $penumpang === null || $penumpang < 0 || $asal === '') {
            return ['ok' => false, 'err' => 'Data form tidak lengkap atau tidak valid. Periksa kembali isian.', 'nomor' => $nomor];
        }

        $stmt = $koneksi->prepare(
            "INSERT INTO kendaraan_masuk (nomor_kendaraan, jenis_angkutan, trayek, waktu_kedatangan, jumlah_penumpang_masuk, asal_terminal)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            error_log('armada_masuk prepare: ' . $koneksi->error);
            return ['ok' => false, 'err' => 'Terjadi kesalahan sistem. Silakan coba lagi.', 'nomor' => $nomor];
        }
        $stmt->bind_param("ssssis", $nomor, $jenis, $trayek, $waktu, $penumpang, $asal);
        if (!$stmt->execute()) {
            error_log('armada_masuk execute: ' . $stmt->error);
            $stmt->close();
            return ['ok' => false, 'err' => 'Gagal menyimpan data armada masuk.', 'nomor' => $nomor];
        }
        $stmt->close();
        return ['ok' => true, 'err' => '', 'nomor' => $nomor, 'asal' => $asal];
    }
}

if (!function_exists('armada_simpan_keluar')) {
    /**
     * Simpan armada keluar. Mengembalikan ['ok'=>bool, 'err'=>string, 'nomor'=>string].
     */
    function armada_simpan_keluar(mysqli $koneksi, array $post): array
    {
        armada_ensure_jenis($koneksi);
        $nomor      = sim_clean_vehicle_code($post['nomor_kendaraan'] ?? '');
        $jenis      = ($j = armada_uc($post['jenis_angkutan'] ?? '')) === '' ? null : $j;

        // Fallback: jika jenis angkutan kosong, ambil dari riwayat kendaraan_masuk/kendaraan_keluar
        if ($jenis === null && $nomor !== '') {
            $stmt_j = $koneksi->prepare("SELECT jenis_angkutan FROM kendaraan_masuk WHERE nomor_kendaraan = ? AND jenis_angkutan IS NOT NULL AND jenis_angkutan <> '' ORDER BY waktu_kedatangan DESC LIMIT 1");
            if ($stmt_j) {
                $stmt_j->bind_param("s", $nomor);
                $stmt_j->execute();
                if ($jr = $stmt_j->get_result()->fetch_assoc()) {
                    $jenis = armada_uc($jr['jenis_angkutan']);
                }
                $stmt_j->close();
            }
            if ($jenis === null) {
                $stmt_j = $koneksi->prepare("SELECT jenis_angkutan FROM kendaraan_keluar WHERE nomor_kendaraan = ? AND jenis_angkutan IS NOT NULL AND jenis_angkutan <> '' ORDER BY waktu_keberangkatan DESC LIMIT 1");
                if ($stmt_j) {
                    $stmt_j->bind_param("s", $nomor);
                    $stmt_j->execute();
                    if ($jr = $stmt_j->get_result()->fetch_assoc()) {
                        $jenis = armada_uc($jr['jenis_angkutan']);
                    }
                    $stmt_j->close();
                }
            }
        }
        $trayek     = armada_uc($post['trayek'] ?? '');
        $kedatangan = armada_dt($post['waktu_kedatangan'] ?? '');
        $masuk      = filter_var($post['jumlah_penumpang_masuk'] ?? null, FILTER_VALIDATE_INT);
        $asal       = armada_uc($post['asal_terminal'] ?? '');
        $berangkat  = armada_dt($post['waktu_keberangkatan'] ?? '');
        $keluar     = filter_var($post['jumlah_penumpang_keluar'] ?? null, FILTER_VALIDATE_INT);
        $tujuan     = armada_uc($post['tujuan_terminal'] ?? '');
        $retribusi  = filter_var($post['retribusi'] ?? null, FILTER_VALIDATE_FLOAT);

        if ($nomor === '' || $trayek === '' || !$kedatangan || $masuk === null || $masuk < 0 || $asal === ''
            || !$berangkat || $keluar === null || $keluar < 0 || $tujuan === '' || $retribusi === null || $retribusi < 0) {
            return ['ok' => false, 'err' => 'Data form tidak lengkap atau tidak valid. Periksa kembali isian.', 'nomor' => $nomor];
        }

        $stmt = $koneksi->prepare(
            "INSERT INTO kendaraan_keluar
             (nomor_kendaraan, jenis_angkutan, trayek, waktu_kedatangan, jumlah_penumpang_masuk, asal_terminal,
              waktu_keberangkatan, jumlah_penumpang_keluar, tujuan_terminal, retribusi)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            error_log('armada_keluar prepare: ' . $koneksi->error);
            return ['ok' => false, 'err' => 'Terjadi kesalahan sistem. Silakan coba lagi.', 'nomor' => $nomor];
        }
        $stmt->bind_param(
            "ssssissisd",
            $nomor, $jenis, $trayek, $kedatangan, $masuk, $asal,
            $berangkat, $keluar, $tujuan, $retribusi
        );
        if (!$stmt->execute()) {
            error_log('armada_keluar execute: ' . $stmt->error);
            $stmt->close();
            return ['ok' => false, 'err' => 'Gagal menyimpan data armada keluar.', 'nomor' => $nomor];
        }
        $stmt->close();

        // Hapus armada dari antrean masuk (nomor kendaraan yang sama)
        if ($stmt = $koneksi->prepare("DELETE FROM kendaraan_masuk WHERE nomor_kendaraan = ?")) {
            $stmt->bind_param("s", $nomor);
            $stmt->execute();
            $stmt->close();
        }
        return ['ok' => true, 'err' => '', 'nomor' => $nomor, 'asal' => $asal];
    }
}
