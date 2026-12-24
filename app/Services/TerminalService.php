<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Logika bersama modul Terminal — port dari modules/terminal/_kendaraan_lib.php
 * dan helper core (sim_clean_vehicle_code, sim_safe_return_url, sim_save_upload).
 */
class TerminalService
{
    /**
     * Normalisasi kode kendaraan: HURUF KAPITAL dan TANPA SPASI.
     * Contoh: "l 1401 zf" -> "L1401ZF".
     */
    public static function cleanVehicleCode(?string $val): string
    {
        return (string) preg_replace('/\s+/', '', mb_strtoupper(trim((string) $val), 'UTF-8'));
    }

    /** Huruf kapital, spasi tetap dipertahankan (untuk trayek/tujuan/terminal). */
    public static function upper(?string $val): string
    {
        return mb_strtoupper(trim((string) $val), 'UTF-8');
    }

    /**
     * Konversi datetime-local (YYYY-MM-DDTHH:MM) -> MySQL datetime (Y-m-d H:i:s).
     */
    public static function dt(?string $val): ?string
    {
        $val = trim((string) $val);
        if ($val === '') {
            return null;
        }
        $val = str_replace('T', ' ', $val);
        if (strlen($val) === 16) {
            $val .= ':00';
        }

        return $val;
    }

    /**
     * URL kembali yang aman — hanya path internal (mulai '/').
     * Port dari sim_safe_return_url(), disederhanakan untuk routing Laravel.
     */
    public static function safeReturnUrl(?string $candidate, string $fallback): string
    {
        $candidate = trim((string) $candidate);
        if ($candidate === '') {
            return $fallback;
        }
        $lower = strtolower($candidate);
        if (str_contains($lower, '://') || str_starts_with($candidate, '//')
            || str_starts_with($lower, 'javascript:') || str_contains($candidate, '..')) {
            return $fallback;
        }
        if (preg_match('/[\s\x00-\x1f\x7f]/', $candidate)) {
            return $fallback;
        }
        // Hanya path absolut internal
        if (preg_match('~^/[a-zA-Z0-9_.\-/?&=%]*$~', $candidate)) {
            return $candidate;
        }

        return $fallback;
    }

    /**
     * Simpan upload gambar ke public/assets/img/<subdir>/.
     * Port dari sim_save_upload(): whitelist ekstensi + getimagesize + maks 5MB,
     * nama file acak. Mengembalikan nama file atau null bila gagal.
     */
    public static function saveUpload(UploadedFile $file, string $subdir, array $exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'], int $maxBytes = 5242880): ?string
    {
        if (!$file->isValid() || $file->getSize() <= 0 || $file->getSize() > $maxBytes) {
            return null;
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION));
        if (!in_array($ext, $exts, true)) {
            return null;
        }

        // Verifikasi konten benar-benar gambar
        if (@getimagesize($file->getRealPath()) === false) {
            return null;
        }

        $dir = public_path('assets/img/' . trim($subdir, '/'));
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = bin2hex(random_bytes(8)) . '.' . $ext;
        if (!$file->move($dir, $filename)) {
            return null;
        }

        return $filename;
    }

    /**
     * Jenis angkutan terakhir untuk nomor kendaraan (untuk auto-fill form keluar).
     * Prioritas kendaraan_masuk terbaru, fallback kendaraan_keluar.
     */
    public static function jenisAngkutanTerakhir(string $nomor): ?string
    {
        if ($nomor === '') {
            return null;
        }
        $j = DB::table('kendaraan_masuk')
            ->where('nomor_kendaraan', $nomor)
            ->whereNotNull('jenis_angkutan')
            ->where('jenis_angkutan', '<>', '')
            ->orderByDesc('waktu_kedatangan')
            ->value('jenis_angkutan');
        if ($j !== null && trim((string) $j) !== '') {
            return self::upper($j);
        }
        $j = DB::table('kendaraan_keluar')
            ->where('nomor_kendaraan', $nomor)
            ->whereNotNull('jenis_angkutan')
            ->where('jenis_angkutan', '<>', '')
            ->orderByDesc('waktu_keberangkatan')
            ->value('jenis_angkutan');

        return $j !== null && trim((string) $j) !== '' ? self::upper($j) : null;
    }

    /**
     * Waktu input armada (kedatangan/keberangkatan): hanya Kepala yang boleh
     * mengisi manual — selain itu dipaksa now() server. Nilai manual Kepala yang
     * selisihnya >60 detik dari now() dicatat ke audit_log.
     */
    private static function resolveWaktu(?string $submitted, string $field, string $tabel): string
    {
        $now = Carbon::now('Asia/Jayapura');
        if (auth()->user()?->rules !== 'Kepala' || $submitted === null || $submitted === '') {
            return $now->format('Y-m-d H:i:s');
        }
        try {
            $parsed = Carbon::parse($submitted, 'Asia/Jayapura');
            if (abs($parsed->getTimestamp() - $now->getTimestamp()) > 60) {
                AuditService::log('terminal', 'ubah-waktu-manual', $tabel, null,
                    "$field diisi manual: $submitted (server now: {$now->format('Y-m-d H:i:s')})");
            }

            return $parsed->format('Y-m-d H:i:s');
        } catch (\Throwable) {
            return $now->format('Y-m-d H:i:s');
        }
    }

    /**
     * Simpan armada masuk. Mengembalikan ['ok'=>bool, 'err'=>string, 'nomor'=>string, 'asal'=>string].
     */
    public static function simpanMasuk(array $post): array
    {
        $nomor     = self::cleanVehicleCode($post['nomor_kendaraan'] ?? '');
        $jenis     = ($j = self::upper($post['jenis_angkutan'] ?? '')) === '' ? null : $j;
        $trayek    = self::upper($post['trayek'] ?? '');
        $waktu     = self::resolveWaktu(self::dt($post['waktu_kedatangan'] ?? ''), 'waktu_kedatangan', 'kendaraan_masuk');
        $penumpang = filter_var($post['jumlah_penumpang_masuk'] ?? null, FILTER_VALIDATE_INT);
        $asal      = self::upper($post['asal_terminal'] ?? '');

        if ($nomor === '' || $trayek === '' || !$waktu || $penumpang === null || $penumpang < 0 || $asal === '') {
            return ['ok' => false, 'err' => 'Data form tidak lengkap atau tidak valid. Periksa kembali isian.', 'nomor' => $nomor];
        }

        try {
            DB::table('kendaraan_masuk')->insert([
                'nomor_kendaraan'         => $nomor,
                'jenis_angkutan'          => $jenis,
                'trayek'                  => $trayek,
                'waktu_kedatangan'        => $waktu,
                'jumlah_penumpang_masuk'  => $penumpang,
                'asal_terminal'           => $asal,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return ['ok' => false, 'err' => 'Gagal menyimpan data armada masuk.', 'nomor' => $nomor];
        }

        return ['ok' => true, 'err' => '', 'nomor' => $nomor, 'asal' => $asal];
    }

    /**
     * Simpan armada keluar. Mengembalikan ['ok'=>bool, 'err'=>string, 'nomor'=>string, 'asal'=>string].
     */
    public static function simpanKeluar(array $post): array
    {
        $nomor      = self::cleanVehicleCode($post['nomor_kendaraan'] ?? '');
        $jenis      = ($j = self::upper($post['jenis_angkutan'] ?? '')) === '' ? null : $j;

        // Fallback: jika jenis angkutan kosong, ambil dari riwayat kendaraan_masuk/kendaraan_keluar
        if ($jenis === null && $nomor !== '') {
            $jenis = self::jenisAngkutanTerakhir($nomor);
        }

        $trayek      = self::upper($post['trayek'] ?? '');
        $kedatangan  = self::dt($post['waktu_kedatangan'] ?? '');
        $masuk       = filter_var($post['jumlah_penumpang_masuk'] ?? null, FILTER_VALIDATE_INT);
        $asal        = self::upper($post['asal_terminal'] ?? '');
        $berangkat   = self::resolveWaktu(self::dt($post['waktu_keberangkatan'] ?? ''), 'waktu_keberangkatan', 'kendaraan_keluar');
        $keluar      = filter_var($post['jumlah_penumpang_keluar'] ?? null, FILTER_VALIDATE_INT);
        $tujuan      = self::upper($post['tujuan_terminal'] ?? '');
        $retribusi   = filter_var($post['retribusi'] ?? null, FILTER_VALIDATE_FLOAT);

        if ($nomor === '' || $trayek === '' || !$kedatangan || $masuk === null || $masuk < 0 || $asal === ''
            || !$berangkat || $keluar === null || $keluar < 0 || $tujuan === '' || $retribusi === null || $retribusi < 0) {
            return ['ok' => false, 'err' => 'Data form tidak lengkap atau tidak valid. Periksa kembali isian.', 'nomor' => $nomor];
        }

        try {
            DB::table('kendaraan_keluar')->insert([
                'nomor_kendaraan'          => $nomor,
                'jenis_angkutan'           => $jenis,
                'trayek'                   => $trayek,
                'waktu_keberangkatan'      => $berangkat,
                'jumlah_penumpang_keluar'  => $keluar,
                'tujuan_terminal'          => $tujuan,
                'retribusi'                => $retribusi,
                'waktu_kedatangan'         => $kedatangan,
                'jumlah_penumpang_masuk'   => $masuk,
                'asal_terminal'            => $asal,
            ]);

            // Hapus armada dari antrean masuk (nomor kendaraan yang sama)
            DB::table('kendaraan_masuk')->where('nomor_kendaraan', $nomor)->delete();
        } catch (\Throwable $e) {
            report($e);

            return ['ok' => false, 'err' => 'Gagal menyimpan data armada keluar.', 'nomor' => $nomor];
        }

        return ['ok' => true, 'err' => '', 'nomor' => $nomor, 'asal' => $asal];
    }
}
