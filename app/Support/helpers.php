<?php

use App\Services\TataUsahaService;

if (! function_exists('safe_return_url')) {
    /**
     * URL "kembali" yang aman untuk tautan/button Kembali.
     *
     * Aturan:
     *  - Hanya path internal (diteruskan ke TataUsahaService::safeReturnUrl:
     *    menolak URL eksternal, protocol-relative, javascript:, traversal).
     *  - Menolak URL yang sama persis dengan halaman saat ini (anti redirect loop).
     *  - Fallback harus berupa path/route internal yang valid.
     */
    function safe_return_url(?string $candidate, string $fallback): string
    {
        $url = TataUsahaService::safeReturnUrl($candidate, $fallback);

        if (! app()->runningInConsole() && $url !== '' && $url !== $fallback) {
            $request = request();
            $currentPath = '/' . ltrim($request->path(), '/');
            $targetPath  = parse_url($url, PHP_URL_PATH) ?: '/';

            // Tolak bila target = halaman aktif (dengan/tanpa query).
            if ($targetPath === $currentPath || $url === $request->fullUrl()) {
                return $fallback;
            }
        }

        return $url;
    }
}
