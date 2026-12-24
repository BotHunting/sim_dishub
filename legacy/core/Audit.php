<?php
/**
 * SIM DISHUB - Audit Log & helper ekspor CSV.
 * Auto-load via assets/config.php.
 */

if (!function_exists('sim_audit_ensure')) {
    /** Buat tabel audit_log bila belum ada (idempotent, sekali per request). */
    function sim_audit_ensure(mysqli $koneksi): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        $koneksi->query(
            "CREATE TABLE IF NOT EXISTS audit_log (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NULL,
                username VARCHAR(100) NULL,
                role VARCHAR(50) NULL,
                modul VARCHAR(50) NOT NULL,
                aksi VARCHAR(50) NOT NULL,
                target_tabel VARCHAR(100) NULL,
                target_id VARCHAR(50) NULL,
                ringkasan TEXT NULL,
                ip_address VARCHAR(45) NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_modul (modul),
                INDEX idx_aksi (aksi),
                INDEX idx_created (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }
}

if (!function_exists('sim_audit_log')) {
    /**
     * Catat aksi penting ke audit_log. Tidak pernah mengganggu alur utama —
     * kegagalan insert hanya dicatat ke error_log.
     *
     * @param mysqli      $koneksi
     * @param string      $modul       mis. 'pkb', 'umum', 'sistem'
     * @param string      $aksi        mis. 'status', 'ttd', 'hapus', 'input', 'edit', 'pinjam'
     * @param string|null $targetTabel nama tabel target
     * @param mixed       $targetId    id record target
     * @param string|null $ringkasan   deskripsi singkat aman (jangan isi password)
     */
    function sim_audit_log(mysqli $koneksi, string $modul, string $aksi, ?string $targetTabel = null, $targetId = null, ?string $ringkasan = null): void
    {
        sim_audit_ensure($koneksi);

        $username = (string)($_SESSION['username'] ?? $_SESSION['nama'] ?? '');
        $role     = (string)($_SESSION['rules'] ?? $_SESSION['role'] ?? '');
        $userId   = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
        $targetId = $targetId === null ? null : (string)$targetId;
        $ip       = substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);

        $stmt = $koneksi->prepare(
            "INSERT INTO audit_log (user_id, username, role, modul, aksi, target_tabel, target_id, ringkasan, ip_address)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            error_log('sim_audit_log prepare gagal: ' . $koneksi->error);
            return;
        }
        $stmt->bind_param('issssssss', $userId, $username, $role, $modul, $aksi, $targetTabel, $targetId, $ringkasan, $ip);
        if (!$stmt->execute()) {
            error_log('sim_audit_log insert gagal: ' . $stmt->error);
        }
        $stmt->close();
    }
}

if (!function_exists('sim_csv_cell')) {
    /**
     * Anti formula injection untuk sel CSV: nilai yang diawali
     * = + - @ (atau tab/CR) diberi prefix apostrof. Pengutipan
     * FIELD diserahkan ke fputcsv.
     */
    function sim_csv_cell($value): string
    {
        $s = (string)$value;
        if ($s !== '' && preg_match('/^[=+\-@\t\r]/', $s)) {
            $s = "'" . $s;
        }
        return $s;
    }
}

if (!function_exists('sim_csv_export')) {
    /**
     * Kirim array baris sebagai file CSV unduhan (UTF-8 BOM untuk Excel).
     * Tidak pernah return — selalu exit.
     *
     * @param string $filename nama file (tanpa path)
     * @param array  $header   label kolom
     * @param array  $rows     array of array (nilai per kolom)
     */
    function sim_csv_export(string $filename, array $header, array $rows): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $filename) . '"');
        header('Cache-Control: no-store');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar
        fputcsv($out, array_map('sim_csv_cell', $header), ',', '"', '', "\n");
        foreach ($rows as $r) {
            fputcsv($out, array_map('sim_csv_cell', (array)$r), ',', '"', '', "\n");
        }
        fclose($out);
        exit;
    }
}
