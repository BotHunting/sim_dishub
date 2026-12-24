<?php

namespace App\Http\Controllers\Parkir;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Helper bersama untuk CRUD parkir — port dari core/upload.php
 * (sim_save_upload) dan core/Functions.php (sim_safe_return_url).
 */
trait ParkirCrudHelpers
{
    /**
     * Return URL aman: hanya path internal yang diawali '/' (bukan '//').
     */
    private function parkirReturnUrl(?string $candidate, string $fallback): string
    {
        if (is_string($candidate) && $candidate !== ''
            && str_starts_with($candidate, '/')
            && !str_starts_with($candidate, '//')) {
            return $candidate;
        }
        return $fallback;
    }

    /**
     * Port sim_save_upload(): validasi ekstensi + MIME gambar + maks 5MB,
     * simpan dengan nama acak ke public/assets/img/<subdir>/.
     *
     * @return array{attempted: bool, name: ?string, error: bool}
     *   attempted=false → tidak ada file yang diunggah
     *   error=true      → file diunggah tetapi tidak valid/gagal simpan
     */
    private function parkirHandleUpload(Request $request, string $field, string $subdir): array
    {
        $file = $request->file($field);
        if (!$file instanceof UploadedFile || !$file->isValid()) {
            return ['attempted' => false, 'name' => null, 'error' => false];
        }

        $exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower($file->getClientOriginalExtension());
        if ($file->getSize() <= 0 || $file->getSize() > 5242880
            || !in_array($ext, $exts, true)
            || @getimagesize($file->getRealPath()) === false) {
            return ['attempted' => true, 'name' => null, 'error' => true];
        }

        $dir = public_path('assets/img/' . trim($subdir, '/'));
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = bin2hex(random_bytes(8)) . '.' . $ext;
        try {
            $file->move($dir, $filename);
        } catch (\Throwable $e) {
            report($e);
            return ['attempted' => true, 'name' => null, 'error' => true];
        }

        return ['attempted' => true, 'name' => $filename, 'error' => false];
    }

    /**
     * URL foto dari kolom `foto` (berisi nama file atau path relatif lama).
     */
    private function parkirFotoUrl($foto, string $subdir): string
    {
        $foto = trim((string) $foto);
        if ($foto === '') {
            return '';
        }
        return asset('assets/img/' . trim($subdir, '/') . '/' . basename($foto));
    }
}
