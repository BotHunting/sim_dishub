<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Helper bersama modul Tata Usaha (admin) — port dari
 * modules/umum/admin/_tu.php (tu_badge, tu_cari_script, tu_aksi_hapus)
 * dan sim_safe_return_url() di core/Functions.php.
 */
class TataUsahaService
{
    /**
     * Badge status konsisten Admin Workspace (port tu_badge()).
     */
    public static function badge(?string $status): string
    {
        $s = strtolower(trim((string) $status));
        $map = [
            'pending' => 'warning', 'draft' => 'warning', 'belum dikembalikan' => 'warning',
            'diproses' => 'info', 'sent' => 'info', 'dalam proses' => 'info', 'progress' => 'info',
            'approved' => 'success', 'selesai' => 'success', 'disetujui' => 'success',
            'dikembalikan' => 'success', 'baik' => 'success', 'hadir' => 'success',
            'rejected' => 'danger', 'ditolak' => 'danger', 'rusak' => 'danger', 'rusak berat' => 'danger',
            'cancelled' => 'secondary', 'batal' => 'secondary',
        ];
        $cls = $map[$s] ?? 'secondary';

        return '<span class="badge bg-' . $cls . '">' . e($status) . '</span>';
    }

    /**
     * URL kembali yang aman (port sim_safe_return_url()).
     * Hanya menerima path internal (diawali '/'), menolak URL eksternal,
     * protocol-relative, javascript:, dan path traversal.
     */
    public static function safeReturnUrl(?string $candidate, string $fallback): string
    {
        $candidate = trim((string) $candidate);
        if ($candidate === '') {
            return $fallback;
        }

        $lower = strtolower($candidate);
        if (str_contains($lower, '://') || str_starts_with($candidate, '//') || str_starts_with($lower, 'javascript:')) {
            return $fallback;
        }
        if (str_contains($candidate, '..')) {
            return $fallback;
        }
        if (preg_match('/[\s\x00-\x1f\x7f]/', $candidate)) {
            return $fallback;
        }
        // Izinkan query string internal (?a=b&c=d) untuk kembali ke daftar
        // terfilter; karakter lain di luar whitelist tetap ditolak.
        if (preg_match('~^[/?a-zA-Z0-9_.\-&%=+,;:@]*$~', $candidate)) {
            return $candidate;
        }

        return $fallback;
    }

    /**
     * Daftar bulan unik (format 'Y-m' => 'F Y') untuk filter riwayat.
     *
     * @param  string  $tabel   nama tabel
     * @param  array   $status  status yang difilter
     */
    public static function bulanUnik(string $tabel, array $status): array
    {
        $rows = DB::table($tabel)
            ->selectRaw('YEAR(tanggal) AS y, MONTH(tanggal) AS m')
            ->whereIn('status', $status)
            ->whereNotNull('tanggal')
            ->groupBy('y', 'm')
            ->orderByDesc('y')
            ->orderByDesc('m')
            ->get();

        $months = [];
        foreach ($rows as $r) {
            $key = sprintf('%04d-%02d', (int) $r->y, (int) $r->m);
            $months[$key] = Carbon::create((int) $r->y, (int) $r->m, 1)->format('F Y');
        }

        return $months;
    }

    /**
     * Filter query builder berdasarkan bulan 'Y-m'.
     */
    public static function applyBulan($query, string $bulan): void
    {
        if (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            [$cy, $cm] = explode('-', $bulan);
            $query->whereYear('tanggal', (int) $cy)->whereMonth('tanggal', (int) $cm);
        }
    }

    /** Ambil bulan terpilih yang valid dari request. */
    public static function bulanAktif(?string $input, array $months): string
    {
        $bulan = trim((string) $input);
        if (! preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = $months ? array_key_first($months) : now()->format('Y-m');
        }

        return $bulan;
    }
}
