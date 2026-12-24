<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\LaporanParkir;
use App\Models\PetugasParkir;

/**
 * Port modules/parkir/laporan.php dan cetak_laporan.php.
 * Filter GET: bulan, tahun, lokasi; cetak resmi dengan param petugas.
 */
class ParkirLaporanController extends Controller
{
    /** laporan.php — rekapitulasi retribusi parkir per periode. */
    public function index()
    {
        [$bulan, $tahun, $lokasi] = $this->filters();

        $query = LaporanParkir::where('bulan_laporan', $bulan)
            ->where('tahun_laporan', $tahun);
        if ($lokasi !== '') {
            $query->where('lokasi_parkir', $lokasi);
        }
        $rows = $query->orderByDesc('waktu_keluar')->get();

        $total_pemasukan = (float) $rows->sum('biaya_parkir');

        $lokasi_distinct = LaporanParkir::select('lokasi_parkir')
            ->distinct()->orderBy('lokasi_parkir')
            ->pluck('lokasi_parkir');

        $daftar_petugas = PetugasParkir::orderBy('nama')->get();

        $nama_bulan = $this->namaBulanId($bulan);
        $thn_sekarang = (int) date('Y');
        $bulan_id = array_combine(range(1, 12), [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ]);

        return view('parkir.laporan', [
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'lokasi'          => $lokasi,
            'rows'            => $rows,
            'total_pemasukan' => $total_pemasukan,
            'lokasi_distinct' => $lokasi_distinct,
            'daftar_petugas'  => $daftar_petugas,
            'nama_bulan'      => $nama_bulan,
            'bulan_id'        => $bulan_id,
            'thn_sekarang'    => $thn_sekarang,
            'activeMenu'      => 'parkir-laporan',
        ]);
    }

    /** cetak_laporan.php — halaman cetak A4 landscape (tanpa layout admin). */
    public function cetak()
    {
        [$bulan, $tahun, $lokasi] = $this->filters();

        $query = LaporanParkir::where('bulan_laporan', $bulan)
            ->where('tahun_laporan', $tahun);
        if ($lokasi !== '') {
            $query->where('lokasi_parkir', $lokasi);
        }
        $rows = $query->orderByDesc('waktu_keluar')->get();

        $petugas = [];
        $petugas_id = (int) request('petugas', 0);
        if ($petugas_id > 0) {
            $petugas = PetugasParkir::whereKey($petugas_id)
                ->first(['nama', 'nip', 'jabatan', 'jadwal_kerja'])?->toArray() ?? [];
        }

        $nama_petugas    = trim((string) ($petugas['nama'] ?? '')) !== '' ? $petugas['nama'] : '____________________';
        $nip_petugas     = trim((string) ($petugas['nip'] ?? '')) !== '' ? $petugas['nip'] : '____________________';
        $jabatan_petugas = trim((string) ($petugas['jabatan'] ?? '')) !== '' ? $petugas['jabatan'] : '____________________';
        $jadwal_petugas  = trim((string) ($petugas['jadwal_kerja'] ?? '')) !== '' ? $petugas['jadwal_kerja'] : '';

        return view('parkir.cetak-laporan', [
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'lokasi'          => $lokasi,
            'rows'            => $rows,
            'total_pemasukan' => (float) $rows->sum('biaya_parkir'),
            'nama_bulan'      => date('F', mktime(0, 0, 0, $bulan, 1)),
            'tanggal_cetak'   => date('d F Y'),
            'nama_petugas'    => $nama_petugas,
            'nip_petugas'     => $nip_petugas,
            'jabatan_petugas' => $jabatan_petugas,
            'jadwal_petugas'  => $jadwal_petugas,
        ]);
    }

    /** Validasi filter GET — bulan/tahun int, lokasi string. */
    private function filters(): array
    {
        $req = request();
        $bulan = $req->query('bulan');
        $tahun = $req->query('tahun');
        $bulan = is_string($bulan) && ctype_digit($bulan) ? (int) $bulan : (int) date('m');
        $tahun = is_string($tahun) && ctype_digit($tahun) ? (int) $tahun : (int) date('Y');
        $lokasi = trim((string) $req->query('lokasi', ''));

        return [$bulan, $tahun, $lokasi];
    }

    private function namaBulanId(int $bulan): string
    {
        $nama = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        return $nama[$bulan] ?? '';
    }
}
