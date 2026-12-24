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
     * Return URL aman — delegasi ke helper global safe_return_url()
     * (path internal saja, tolak eksternal/javascript/traversal/loop).
     */
    private function parkirReturnUrl(?string $candidate, string $fallback): string
    {
        return safe_return_url($candidate, $fallback);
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
        $foto = trim((string) $request->input($field, ''));
        if ($foto === '') {
            return ['attempted' => false, 'name' => null, 'error' => false];
        }
        if (!preg_match('~^https?://~i', $foto)) {
            return ['attempted' => true, 'name' => null, 'error' => true];
        }
        return ['attempted' => true, 'name' => $foto, 'error' => false];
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
