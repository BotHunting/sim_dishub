<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Identitas instansi (white-label multi-daerah) — tabel pengaturan_instansi,
 * selalu single row id = 1.
 */
class PengaturanInstansi extends Model
{
    protected $table = 'pengaturan_instansi';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nama_singkat', 'nama_dinas', 'nama_pemda', 'nama_daerah',
        'tagline_hero', 'visi_singkat', 'alamat', 'kode_pos',
        'telepon', 'email', 'website', 'zona_waktu',
        'logo_path', 'favicon_path', 'nama_kepala', 'nip_kepala',
        'updated_by', 'updated_at',
    ];

    /** Nilai bawaan bila tabel kosong/belum diisi. */
    public const DEFAULTS = [
        'nama_singkat' => 'DISHUB FAKFAK',
        'nama_dinas'   => 'Dinas Perhubungan',
        'nama_pemda'   => 'Pemerintah Kabupaten Fakfak',
        'nama_daerah'  => 'Kabupaten Fakfak',
        'tagline_hero' => 'Menuju Fakfak yang Terhubung dan Nyaman: Bersinergi Mewujudkan Sistem Transportasi yang Aman, Efisien, dan Berkelanjutan',
        'visi_singkat' => 'Menjadi Dinas Perhubungan yang unggul dalam mewujudkan sistem transportasi yang aman, efisien, dan berkelanjutan untuk mendukung pembangunan daerah.',
        'alamat'       => 'Jl. Jenderal Sudirman, Fakfak, Papua Barat',
        'kode_pos'     => '98611',
        'telepon'      => '(0956) 222-000',
        'email'        => 'dishub@fakfakkab.go.id',
        'website'      => 'https://dishub.fakfakkab.go.id',
        'zona_waktu'   => 'Asia/Jayapura',
        'logo_path'    => '',
        'favicon_path' => '',
        'nama_kepala'  => '',
        'nip_kepala'   => '',
    ];

    /**
     * Ambil baris id=1 (di-cache selamanya). Selalu mengembalikan model yang
     * field-nya terisi — fallback DEFAULTS bila tabel belum punya data.
     */
    public static function current()
    {
        try {
            // Cache array atribut (bukan objek model) agar unserialize selalu aman
            $attrs = Cache::rememberForever('pengaturan_instansi', function () {
                $row = static::query()->find(1);

                return array_merge(static::DEFAULTS, $row?->getAttributes() ?? []);
            });

            return static::make(is_array($attrs) ? $attrs : static::DEFAULTS);
        } catch (\Throwable) {
            return static::make(static::DEFAULTS);
        }
    }

    /** Panggil setiap kali pengaturan identitas diubah/direset. */
    public static function clearCache(): void
    {
        try {
            Cache::forget('pengaturan_instansi');
        } catch (\Throwable) {
            // cache driver bermasalah — abaikan
        }
    }
}
