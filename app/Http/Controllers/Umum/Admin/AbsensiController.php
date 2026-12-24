<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;

/**
 * Lembar Absen — khusus cetak cadangan (fitur absensi diambil alih BKD).
 * Tidak ada input/riwayat absensi; tabel `riwayat_absensi` tidak disentuh.
 */
class AbsensiController extends Controller
{
    // ── Form cetak absensi (absensi_form.php) ────────────────────────────
    public function absensiForm(Request $request)
    {
        return view('umum.admin.absensi_form', [
            'pegawaiList' => Pegawai::orderBy('nama')->get(['id', 'nama']),
            'activeMenu'  => 'tu-kepegawaian',
            'pageTitle'   => 'Lembar Absen (Cetak)',
        ]);
    }

    // ── Cetak daftar hadir (cetak_absensi.php) ───────────────────────────
    public function cetakAbsensi(Request $request)
    {
        $tanggal    = trim((string) $request->input('tanggal', ''));
        $pegawaiIds = collect((array) $request->input('pegawai', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->values()
            ->all();

        $pegawai = collect();
        if (! empty($pegawaiIds)) {
            // Urutan seksi sesuai cetak_absensi.php lama
            $urutanSeksi = [
                'Kepala Dinas', 'Sekertaris', 'Sub Bagian Umum',
                'Sub Bagian Perencanaan dan Pelaporan', 'Bidang Lalu Lintas dan Angkutan',
                'Seksi Lalu Lintas', 'Seksi Angkutan', 'Seksi Pengujian Sarana',
                'Bidang Prasarana', 'Seksi Perencanaan Prasarana', 'Seksi Pembangunan Prasarana',
                'Seksi Pengoperasian Prasarana', 'Seksi Pengelolan Perparkiran',
                'Bidang Pengembangan dan Keselamatan', 'Seksi Pemanduan Moda dan Teknologi Perhubungan',
                'Seksi Lingkungan Perhubungan', 'Seksi Keselamatan',
                'UPTD Pengujian Kendaraan Bermotor',
                'Sub Bagian Tata Usaha UPTD Pengujian Kendaraan Bermotor',
                'Penguji Kendaraan Bermotor',
            ];
            $field = "FIELD(seksi, '" . implode("','", array_map(fn ($s) => str_replace("'", "''", $s), $urutanSeksi)) . "')";
            $pegawai = Pegawai::whereIn('id', $pegawaiIds)
                ->orderByRaw("{$field} DESC")
                ->orderBy('jabatan')
                ->get();
        }

        return view('umum.admin.cetak_absensi', [
            'tanggal' => $tanggal,
            'pegawai' => $pegawai,
            'inputs'  => $request->input(),
        ]);
    }
}
