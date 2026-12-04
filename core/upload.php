<?php
/**
 * Helper upload file aman untuk SIM Dishub.
 *
 * sim_save_upload(): validasi ekstensi whitelist + MIME via getimagesize +
 * ukuran maks, lalu simpan dengan nama acak. Mengembalikan nama file
 * (bukan path lengkap) atau null bila gagal.
 */

if (!function_exists('sim_save_upload')) {
    /**
     * @param array  $file       Entry $_FILES['field']
     * @param string $dir        Direktori tujuan (relatif ke root proyek,
     *                           tanpa leading slash). Dibuat bila belum ada.
     * @param array  $exts       Whitelist ekstensi lowercase.
     * @param int    $maxBytes   Ukuran maksimum (default 5MB).
     */
    function sim_save_upload(array $file, string $dir, array $exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'], int $maxBytes = 5242880): ?string
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        if ($file['size'] <= 0 || $file['size'] > $maxBytes) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $exts, true)) {
            return null;
        }

        // Verifikasi konten benar-benar gambar
        if (@getimagesize($file['tmp_name']) === false) {
            return null;
        }

        $dir = rtrim($dir, '/\\/') . '/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = bin2hex(random_bytes(8)) . '../core/' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            return null;
        }

        return $filename;
    }
}

if (!function_exists('sim_safe_redirect')) {
    /**
     * Redirect ke Referer hanya bila satu host dengan request; selain itu
     * fallback ke $fallback. Mencegah open redirect.
     */
    function sim_safe_redirect(string $fallback = 'index.php'): void
    {
        $target = $fallback;
        if (!empty($_SERVER['HTTP_REFERER'])) {
            $ref = parse_url($_SERVER['HTTP_REFERER']);
            $host = parse_url($_SERVER['HTTP_HOST'] ?? '', PHP_URL_HOST);
            if (isset($ref['host']) && isset($host) && strcasecmp($ref['host'], $host) === 0) {
                $target = $_SERVER['HTTP_REFERER'];
            }
        }
        header('Location: ' . $target);
        exit;
    }
}
