<?php
/**
 * Bootstrap bersama modul PKB (Dishub Fakfak).
 *
 * Memuat Single Source of Truth:
 *   - config/database.php  -> $koneksi (mysqli)
 *   - core/Functions.php   -> helper global (e(), dll.)
 *   - core/Csrf.php        -> csrf_token(), csrf_field(), csrf_verify()
 *   - core/auth.php        -> sim_require_login(), sim_is_logged_in()
 *
 * File di root modul  : require_once __DIR__ . '/_init.php';
 * File di sub-modul   : require_once __DIR__ . '/../_init.php';
 */

require_once __DIR__ . '/../../assets/config.php';
require_once __DIR__ . '/../../core/auth.php';
require_once __DIR__ . '/../../core/Csrf.php';

if (!function_exists('pkb_count')) {
    /**
     * COUNT(*) aman untuk tabel PKB (nama tabel di-whitelist,
     * bukan input user). Mengembalikan 0 bila query gagal.
     */
    function pkb_count(mysqli $koneksi, string $tabel): int
    {
        static $allowed = [
            'pegawai_pkb', 'mutasi_masuk', 'mutasi_keluar',
            'numpanguji_masuk', 'numpanguji_keluar',
            'rubah_bentuk', 'rubah_sifat', 'kendaraan',
        ];
        if (!in_array($tabel, $allowed, true)) {
            return 0;
        }
        $stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM `$tabel`");
        if (!$stmt) {
            error_log("pkb_count prepare gagal [$tabel]: " . $koneksi->error);
            return 0;
        }
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (int) ($row['total'] ?? 0);
    }
}

if (!function_exists('pkb_tabel_pengajuan')) {
    /** Whitelist tabel permohonan PKB. */
    function pkb_tabel_pengajuan(): array
    {
        return [
            'mutasi_masuk'      => 'Mutasi Masuk',
            'mutasi_keluar'     => 'Mutasi Keluar',
            'numpanguji_masuk'  => 'Numpang Uji Masuk',
            'numpanguji_keluar' => 'Numpang Uji Keluar',
            'rubah_bentuk'      => 'Rubah Bentuk',
            'rubah_sifat'       => 'Rubah Sifat',
        ];
    }
}

if (!function_exists('pkb_ensure_verifikasi')) {
    /**
     * Auto-migrasi idempotent: tambah kolom status verifikasi
     * pada seluruh tabel permohonan PKB bila belum ada.
     */
    function pkb_ensure_verifikasi(mysqli $koneksi): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        $kolom = [
            'status_verifikasi' => "ALTER TABLE `%s` ADD COLUMN status_verifikasi VARCHAR(20) NOT NULL DEFAULT 'pending'",
            'alasan_status'     => "ALTER TABLE `%s` ADD COLUMN alasan_status TEXT NULL",
            'updated_status_at' => "ALTER TABLE `%s` ADD COLUMN updated_status_at DATETIME NULL",
            'verified_by'       => "ALTER TABLE `%s` ADD COLUMN verified_by VARCHAR(100) NULL",
            'ditandatangani'    => "ALTER TABLE `%s` ADD COLUMN ditandatangani TINYINT(1) NOT NULL DEFAULT 0",
            'penandatangan'     => "ALTER TABLE `%s` ADD COLUMN penandatangan VARCHAR(150) NULL",
        ];
        foreach (pkb_tabel_pengajuan() as $tabel => $_) {
            foreach ($kolom as $nama_kolom => $sql_tmpl) {
                // Gunakan prepared statement untuk nama kolom (kolom tidak bisa diparagraf, tapi ini lebih aman)
                $chk = $koneksi->prepare("SHOW COLUMNS FROM ? LIKE ?");
                if ($chk) {
                    $chk->bind_param("ss", $tabel, $nama_kolom);
                    $chk->execute();
                    $result = $chk->get_result();
                    if ($result && $result->num_rows === 0) {
                        // Gunakan sprintf yang aman untuk membuat ALTER TABLE dengan nama tabel yang diketahui
                        $sql_alter = sprintf($sql_tmpl, $tabel);
                        $koneksi->query($sql_alter);
                    }
                    $chk->close();
                }
            }
        }
    }
}

if (!function_exists('pkb_cari_anti_duplikat')) {
    /**
     * Aturan 1 permohonan per nomor uji dalam 3 bulan terakhir,
     * kecuali permohonan sebelumnya berstatus 'reject'.
     * Mengembalikan ['layanan'=>label,'status'=>..,'created_at'=>..] atau null.
     */
    function pkb_cari_anti_duplikat(mysqli $koneksi, string $nomor_uji_bersih, string $kecuali_tabel = '', int $kecuali_id = 0): ?array
    {
        pkb_ensure_verifikasi($koneksi);
        $cari = null;
        foreach (pkb_tabel_pengajuan() as $tabel => $label) {
            $skip = ($kecuali_tabel === $tabel && $kecuali_id > 0)
                ? " AND id <> {$kecuali_id} " : '';
            $stmt = $koneksi->prepare(
                "SELECT '{$label}' AS layanan, status_verifikasi, created_at
                 FROM `$tabel`
                 WHERE REPLACE(UPPER(nomor_uji), ' ', '') = ?
                   AND created_at >= DATE_SUB(NOW(), INTERVAL 3 MONTH)
                   AND status_verifikasi <> 'reject'{$skip}
                 ORDER BY created_at DESC LIMIT 1"
            );
            if (!$stmt) {
                continue;
            }
            $stmt->bind_param('s', $nomor_uji_bersih);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($row) {
                if ($cari === null || strcmp($row['created_at'], $cari['created_at']) > 0) {
                    $cari = $row;
                }
            }
        }
        return $cari;
    }
}

if (!function_exists('pkb_daftar_penandatangan')) {
    /**
     * Daftar calon penandatangan: pegawai_pkb (nama + jabatan),
     * fallback ke tabel pegawai (nama + jabatan + nip) bila kosong.
     * Mengembalikan array ['nama'=>..,'jabatan'=>..,'nip'=>..].
     */
    function pkb_daftar_penandatangan(mysqli $koneksi): array
    {
        $daftar = [];
        if ($res = $koneksi->query("SELECT nama, jabatan FROM pegawai_pkb ORDER BY jabatan, nama")) {
            while ($r = $res->fetch_assoc()) {
                $daftar[] = ['nama' => $r['nama'], 'jabatan' => $r['jabatan'], 'nip' => ''];
            }
        }
        if (!$daftar && ($res = $koneksi->query("SELECT nama, jabatan, nip FROM pegawai ORDER BY nama"))) {
            while ($r = $res->fetch_assoc()) {
                $daftar[] = ['nama' => $r['nama'], 'jabatan' => $r['jabatan'], 'nip' => $r['nip']];
            }
        }
        return $daftar;
    }
}

if (!function_exists('pkb_riwayat_nomor_uji')) {
    /**
     * Riwayat kronologis SELURUH permohonan untuk satu nomor uji
     * (dinormalisasi kapital tanpa spasi), lintas 6 tabel PKB.
     * Mengembalikan array baris terurut created_at ASC.
     */
    function pkb_riwayat_nomor_uji(mysqli $koneksi, string $nomor_uji): array
    {
        pkb_ensure_verifikasi($koneksi);
        $bersih = sim_clean_vehicle_code($nomor_uji);
        if ($bersih === '') {
            return [];
        }
        $parts = [];
        foreach (pkb_tabel_pengajuan() as $tabel => $label) {
            $parts[] = "SELECT '{$label}' AS layanan, '{$tabel}' AS layanan_key, id,
                        nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
                        status_verifikasi, alasan_status, updated_status_at, verified_by,
                        ditandatangani, penandatangan
                        FROM `{$tabel}`
                        WHERE REPLACE(UPPER(nomor_uji), ' ', '') = ?";
        }
        $sql = implode(' UNION ALL ', $parts) . ' ORDER BY created_at ASC, id ASC';
        $stmt = $koneksi->prepare($sql);
        if (!$stmt) {
            return [];
        }
        // 6 placeholder '?' — bind satu per tabel
        $stmt->bind_param(str_repeat('s', count($parts)), ...array_fill(0, count($parts), $bersih));
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
        $stmt->close();
        return $rows;
    }
}

if (!function_exists('pkb_badge_status')) {
    /** Badge Bootstrap untuk status verifikasi PKB. */
    function pkb_badge_status(?string $status): string
    {
        return match ($status) {
            'approve' => '<span class="badge bg-success">Approve</span>',
            'reject'  => '<span class="badge bg-danger">Reject</span>',
            default   => '<span class="badge bg-warning text-dark">Pending</span>',
        };
    }
}
