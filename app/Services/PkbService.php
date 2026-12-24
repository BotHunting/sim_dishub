<?php

namespace App\Services;

use App\Models\Pegawai;
use App\Models\PegawaiPkb;
use Illuminate\Support\Facades\DB;

/**
 * Logika bersama modul PKB — port dari modules/pkb/_init.php
 * (pkb_count, pkb_tabel_pengajuan, pkb_cari_anti_duplikat,
 *  pkb_daftar_penandatangan, pkb_riwayat_nomor_uji, pkb_badge_status)
 * plus helper CSV (sim_csv_cell/sim_csv_export) dan
 * sim_clean_vehicle_code.
 *
 * Catatan: pkb_ensure_verifikasi() (auto-ALTER TABLE) tidak diport —
 * kolom verifikasi sudah ada di skema dishub_sim.
 */
class PkbService
{
    /** Whitelist tabel permohonan PKB: key => label tampilan. */
    public const LAYANAN = [
        'mutasi_masuk'      => 'Mutasi Masuk',
        'mutasi_keluar'     => 'Mutasi Keluar',
        'numpanguji_masuk'  => 'Numpang Uji Masuk',
        'numpanguji_keluar' => 'Numpang Uji Keluar',
        'rubah_bentuk'      => 'Rubah Bentuk',
        'rubah_sifat'       => 'Rubah Sifat',
    ];

    /**
     * Konfigurasi per layanan untuk form pengajuan/edit.
     * kolom = kolom tambahan (tujuan / rubah_bentuk_ke / rubah_sifat),
     * butuh_tujuan = form memakai field "tujuan", selain itu "keterangan".
     */
    public const LAYANAN_DETAIL = [
        'mutasi_masuk'      => ['label' => 'Mutasi Masuk',       'kolom' => 'tujuan',          'butuh_tujuan' => true],
        'mutasi_keluar'     => ['label' => 'Mutasi Keluar',      'kolom' => 'tujuan',          'butuh_tujuan' => true],
        'numpanguji_masuk'  => ['label' => 'Numpang Uji Masuk',  'kolom' => 'tujuan',          'butuh_tujuan' => true],
        'numpanguji_keluar' => ['label' => 'Numpang Uji Keluar', 'kolom' => 'tujuan',          'butuh_tujuan' => true],
        'rubah_bentuk'      => ['label' => 'Rubah Bentuk',       'kolom' => 'rubah_bentuk_ke', 'butuh_tujuan' => false],
        'rubah_sifat'       => ['label' => 'Rubah Sifat',        'kolom' => 'rubah_sifat',     'butuh_tujuan' => false],
    ];

    /** Filter ?layanan= dashboard → daftar tabel. */
    public const LAYANAN_GROUP = [
        'mutasi'       => ['mutasi_masuk', 'mutasi_keluar'],
        'numpang'      => ['numpanguji_masuk', 'numpanguji_keluar'],
        'numpanguji'   => ['numpanguji_masuk', 'numpanguji_keluar'],
        'rubah'        => ['rubah_bentuk', 'rubah_sifat'],
        'rubah_bentuk' => ['rubah_bentuk'],
        'rubah_sifat'  => ['rubah_sifat'],
    ];

    /** Tabel yang boleh dihitung/dikelola (whitelist pkb_count). */
    private const TABEL_COUNT = [
        'pegawai_pkb', 'mutasi_masuk', 'mutasi_keluar',
        'numpanguji_masuk', 'numpanguji_keluar',
        'rubah_bentuk', 'rubah_sifat', 'kendaraan',
    ];

    /** Normalisasi kode kendaraan: HURUF KAPITAL tanpa spasi. */
    public static function cleanVehicleCode(?string $val): string
    {
        return preg_replace('/\s+/', '', mb_strtoupper(trim((string) $val), 'UTF-8'));
    }

    /** COUNT(*) aman untuk tabel PKB (nama tabel di-whitelist). */
    public static function count(string $tabel): int
    {
        if (!in_array($tabel, self::TABEL_COUNT, true)) {
            return 0;
        }
        return (int) DB::table($tabel)->count();
    }

    /**
     * Aturan 1 permohonan per nomor uji dalam 3 bulan terakhir,
     * kecuali permohonan sebelumnya berstatus 'reject'.
     * Mengembalikan ['layanan'=>label,'status_verifikasi'=>..,'created_at'=>..] atau null.
     */
    public static function cariAntiDuplikat(string $nomorUjiBersih, string $kecualiTabel = '', int $kecualiId = 0): ?array
    {
        if ($nomorUjiBersih === '') {
            return null;
        }
        $cari = null;
        foreach (self::LAYANAN as $tabel => $label) {
            $q = DB::table($tabel)
                ->selectRaw("'{$label}' AS layanan, status_verifikasi, created_at")
                ->whereRaw("REPLACE(UPPER(nomor_uji), ' ', '') = ?", [$nomorUjiBersih])
                ->where('created_at', '>=', now()->subMonths(3))
                ->where('status_verifikasi', '<>', 'reject')
                ->orderByDesc('created_at');
            if ($kecualiTabel === $tabel && $kecualiId > 0) {
                $q->where('id', '<>', $kecualiId);
            }
            $row = $q->first();
            if ($row && ($cari === null || strcmp((string) $row->created_at, (string) $cari['created_at']) > 0)) {
                $cari = (array) $row;
            }
        }
        return $cari;
    }

    /**
     * Daftar calon penandatangan: pegawai_pkb (nama + jabatan),
     * fallback ke tabel pegawai (nama + jabatan + nip) bila kosong.
     */
    public static function daftarPenandatangan(): array
    {
        $daftar = PegawaiPkb::orderBy('jabatan')->orderBy('nama')
            ->get(['nama', 'jabatan'])
            ->map(fn ($r) => ['nama' => $r->nama, 'jabatan' => $r->jabatan, 'nip' => ''])
            ->all();

        if (!$daftar) {
            $daftar = Pegawai::orderBy('nama')
                ->get(['nama', 'jabatan', 'nip'])
                ->map(fn ($r) => ['nama' => $r->nama, 'jabatan' => $r->jabatan, 'nip' => $r->nip])
                ->all();
        }
        return $daftar;
    }

    /**
     * Riwayat kronologis SELURUH permohonan untuk satu nomor uji
     * (dinormalisasi kapital tanpa spasi), lintas 6 tabel PKB.
     */
    public static function riwayatNomorUji(string $nomorUji): array
    {
        $bersih = self::cleanVehicleCode($nomorUji);
        if ($bersih === '') {
            return [];
        }
        $parts = [];
        $bindings = [];
        foreach (self::LAYANAN as $tabel => $label) {
            $parts[] = "SELECT '{$label}' AS layanan, '{$tabel}' AS layanan_key, id,
                        nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
                        status_verifikasi, alasan_status, updated_status_at, verified_by,
                        ditandatangani, penandatangan
                        FROM `{$tabel}`
                        WHERE REPLACE(UPPER(nomor_uji), ' ', '') = ?";
            $bindings[] = $bersih;
        }
        $sql = implode(' UNION ALL ', $parts) . ' ORDER BY created_at ASC, id ASC';
        return DB::select($sql, $bindings);
    }

    /**
     * Antrean pengajuan lintas 6 tabel (UNION), opsional difilter
     * layanan & mode ttd. $limit: 50 untuk tampilan, 10000 untuk CSV.
     */
    public static function antrean(?array $filterKeys, string $mode, int $limit = 50): array
    {
        $conds = [];
        $bindings = [];
        if ($filterKeys !== null) {
            $in = implode(',', array_fill(0, count($filterKeys), '?'));
            $conds[] = "t.layanan_key IN ($in)";
            foreach ($filterKeys as $k) {
                $bindings[] = $k;
            }
        }
        if ($mode === 'ttd') {
            $conds[] = "t.status_verifikasi = 'approve' AND t.ditandatangani = 0";
        } elseif ($mode === 'selesai') {
            $conds[] = "t.status_verifikasi = 'approve' AND t.ditandatangani = 1";
        }
        $where = $conds ? ' WHERE ' . implode(' AND ', $conds) : '';

        $union = '';
        $first = true;
        foreach (self::LAYANAN as $tabel => $label) {
            $union .= ($first ? '' : ' UNION ALL ')
                . "SELECT '{$tabel}' AS layanan_key, '{$label}' AS layanan, id,
                   nomor_kendaraan, nomor_uji, nama_pemilik, nomor_surat, created_at,
                   status_verifikasi, alasan_status, updated_status_at, verified_by,
                   ditandatangani, penandatangan FROM `{$tabel}`";
            $first = false;
        }

        $sql = "SELECT * FROM ($union) t {$where} ORDER BY created_at DESC LIMIT {$limit}";
        return array_map(fn ($r) => (array) $r, DB::select($sql, $bindings));
    }

    /** Ringkasan mode tanda tangan: approve belum ttd / sudah ttd. */
    public static function statTtd(): array
    {
        $stat = ['siap' => 0, 'selesai' => 0];
        $union = implode(' UNION ALL ', array_map(
            fn ($t) => "SELECT status_verifikasi, ditandatangani FROM `{$t}`",
            array_keys(self::LAYANAN)
        ));
        foreach (DB::select("SELECT status_verifikasi, ditandatangani FROM ($union) u") as $r) {
            if (($r->status_verifikasi ?? null) === 'approve') {
                $r->ditandatangani ? $stat['selesai']++ : $stat['siap']++;
            }
        }
        return $stat;
    }

    /** Badge Bootstrap untuk status verifikasi PKB (HTML aman, tanpa input user). */
    public static function badgeStatus(?string $status): string
    {
        return match ($status) {
            'approve' => '<span class="badge bg-success">Approve</span>',
            'reject'  => '<span class="badge bg-danger">Reject</span>',
            default   => '<span class="badge bg-warning text-dark">Pending</span>',
        };
    }

    /**
     * Anti formula injection untuk sel CSV: nilai yang diawali
     * = + - @ (atau tab/CR) diberi prefix apostrof.
     */
    public static function csvCell($value): string
    {
        $s = (string) $value;
        if ($s !== '' && preg_match('/^[=+\-@\t\r]/', $s)) {
            $s = "'" . $s;
        }
        return $s;
    }

    /**
     * Bangun konten CSV (UTF-8 BOM + baris) — padanan sim_csv_export
     * yang return string agar bisa dikirim sebagai download response.
     */
    public static function csvContent(string $filename, array $header, array $rows): array
    {
        $out = fopen('php://temp', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar
        fputcsv($out, array_map([self::class, 'csvCell'], $header), ',', '"', '', "\n");
        foreach ($rows as $r) {
            fputcsv($out, array_map([self::class, 'csvCell'], (array) $r), ',', '"', '', "\n");
        }
        rewind($out);
        $content = stream_get_contents($out);
        fclose($out);

        $safeName = preg_replace('/[^A-Za-z0-9_.-]/', '_', $filename);
        return [
            'content' => $content,
            'headers' => [
                'Content-Type'        => 'text/csv; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $safeName . '"',
                'Cache-Control'       => 'no-store',
            ],
        ];
    }
}
