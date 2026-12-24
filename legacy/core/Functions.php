<?php
/**
 * SIM DISHUB - Helper global (Fase 4).
 * Include setelah config/database.php bila butuh $koneksi.
 */

if (!function_exists('e')) {
    /** Escape output HTML — wajib dipakai untuk semua echo data dinamis. */
    function e(?string $s): string
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('old')) {
    /** Ambil input POST/GET dengan fallback, sudah di-trim. */
    function old(string $key, string $default = ''): string
    {
        return trim((string) ($_POST[$key] ?? $_GET[$key] ?? $default));
    }
}

if (!function_exists('flash')) {
    /** Simpan pesan flash ke session. */
    function flash(string $type, string $msg): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'msg' => $msg];
    }
}

if (!function_exists('flash_render')) {
    /** Tampilkan & hapus flash messages (Bootstrap alert). */
    function flash_render(): string
    {
        $out = '';
        foreach ($_SESSION['_flash'] ?? [] as $f) {
            $cls = $f['type'] === 'error' ? 'danger' : $f['type'];
            $out .= '<div class="alert alert-' . e($cls) . ' alert-dismissible fade show">'
                  . e($f['msg']) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        unset($_SESSION['_flash']);
        return $out;
    }
}

if (!function_exists('sim_clean_vehicle_code')) {
    /**
     * Normalisasi kode identitas kendaraan (plat/nomor uji/rangka/mesin):
     * HURUF KAPITAL dan TANPA SPASI. Contoh: "l 1401 zf" -> "L1401ZF".
     */
    function sim_clean_vehicle_code(?string $val): string
    {
        return preg_replace('/\s+/', '', mb_strtoupper(trim((string) $val), 'UTF-8'));
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah($n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }
}

if (!function_exists('format_tanggal')) {
    /** Format tanggal Indonesia: "12 Januari 2026" */
    function format_tanggal(?string $tanggal): string
    {
        if (empty($tanggal)) return '-';
        $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $ts = strtotime($tanggal);
        if ($ts === false) return e($tanggal);
        return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}

if (!function_exists('sim_safe_return_url')) {
    /**
     * Kembalikan URL aman berdasarkan input yang diberikan.
     *
     * @param string $candidate Kandidat URL (dapat berupa `?return=` POST/GET atau referer).
     * @param string $fallback URL default bila kandidat tidak valid.
     * @return string URL aman untuk kembali.
     *
     * Logika:
     * - Gunakan kandidat bila berupa path relatif internal (mulai dengan '/' atau '?', URI yang sama host dengan host aplikasi saat ini).
     * - Abaikan URL eksternal (`http:`/`https:`), `//`, `javascript:`, dan path traversal berbahaya.
     * - Bila tidak ada kandidat valid, kembalikan `$fallback`.
     */
    function sim_safe_return_url(string $candidate, string $fallback = 'index.php'): string
    {
        // Kosong atau hanya whitespace
        if (trim($candidate) === '') {
            return $fallback;
        }

        // Jika kandidat mengandung skema URL absolut, protocol-relative, atau javascript:, abaikan
        $lower = strtolower($candidate);
        if (strpos($lower, '://') !== false || strpos($lower, '//') === 0 || strpos($lower, 'javascript:') === 0) {
            return $fallback;
        }

        // Jika path traversal (.. atau .), abaikan
        if (strpos($candidate, '..') !== false) {
            return $fallback;
        }

        // Jika mengandung karakter tidak aman (spasi, newline, tab)
        if (preg_match('/[\s\x00-\x1f\x7f]/', $candidate)) {
            return $fallback;
        }

        // Jika path relatif valid (mulai dengan / atau ? atau karakter alfanumerik/underscore/hyphen/til/titik)
        if (preg_match('~^[/?a-zA-Z0-9_.\-/]+$~', $candidate)) {
            return $candidate;
        }

        return $fallback;
    }
}
