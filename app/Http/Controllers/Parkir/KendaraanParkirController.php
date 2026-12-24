<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Parkir;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Port modules/parkir/tambah_kendaraan.php dan hapus_kendaraan.php.
 */
class KendaraanParkirController extends Controller
{
    /** tambah_kendaraan.php — form input kendaraan masuk. */
    public function create(Request $request)
    {
        $daftarLokasi = Parkir::orderBy('lokasi')->pluck('lokasi')->all();
        $riwayat = Kendaraan::whereRaw('DATE(waktu_masuk) = CURDATE()')
            ->orderByDesc('waktu_masuk')
            ->limit(5)
            ->get();

        return view('parkir.crud-tambah-kendaraan', [
            'daftar_lokasi'   => $daftarLokasi,
            'riwayat'         => $riwayat,
            'nomor_kendaraan' => '',
            'jenis_kendaraan' => '',
            'last_lokasi'     => $request->session()->get('last_parkir_lokasi', ''),
            'nomor_err'       => '',
            'jenis_err'       => '',
            'lokasi_err'      => '',
        ]);
    }

    /** tambah_kendaraan.php — simpan kendaraan (redirect PRG ke halaman yang sama). */
    public function store(Request $request)
    {
        $nomorKendaraan = '';
        $jenisKendaraan = '';
        $lokasiParkir   = trim((string) $request->input('lokasi_parkir'));
        $nomorErr = $jenisErr = $lokasiErr = '';

        if (trim((string) $request->input('nomor_kendaraan')) === '') {
            $nomorErr = 'Masukkan nomor plat kendaraan.';
        } else {
            // Port sim_clean_vehicle_code(): uppercase + hapus spasi
            $nomorKendaraan = preg_replace('/\s+/', '', mb_strtoupper(trim((string) $request->input('nomor_kendaraan')), 'UTF-8'));
        }
        if (trim((string) $request->input('jenis_kendaraan')) === '') {
            $jenisErr = 'Pilih jenis kendaraan.';
        } else {
            $jenisKendaraan = trim((string) $request->input('jenis_kendaraan'));
        }

        $lastLokasi = $request->session()->get('last_parkir_lokasi', '');

        if ($nomorErr === '' && $jenisErr === '' && $lokasiParkir !== '') {
            try {
                $lokasiUc = mb_strtoupper($lokasiParkir, 'UTF-8');
                DB::table('kendaraan')->insert([
                    'nomor_kendaraan' => $nomorKendaraan,
                    'jenis_kendaraan' => $jenisKendaraan,
                    'waktu_masuk'     => DB::raw('NOW()'),
                    'lokasi_parkir'   => $lokasiUc,
                    'status'          => 'Masuk',
                ]);
                AuditService::log('parkir', 'tambah_kendaraan', 'kendaraan', null, 'Nopol: ' . $nomorKendaraan);
                $request->session()->put('last_parkir_lokasi', $lokasiUc);
                return redirect('/parkir/tambah-kendaraan')
                    ->with('flash_success', 'Kendaraan ' . $nomorKendaraan . ' berhasil dicatat. Silakan lanjut input berikutnya.');
            } catch (\Throwable $e) {
                report($e);
                return redirect('/parkir/tambah-kendaraan')->with('flash_error', 'Gagal menyimpan data kendaraan.');
            }
        }

        if ($lokasiParkir === '') {
            $lokasiErr = 'Pilih lokasi parkir.';
        }
        $lastLokasi = $lokasiParkir !== '' ? mb_strtoupper($lokasiParkir, 'UTF-8') : $lastLokasi;

        $daftarLokasi = Parkir::orderBy('lokasi')->pluck('lokasi')->all();
        $riwayat = Kendaraan::whereRaw('DATE(waktu_masuk) = CURDATE()')
            ->orderByDesc('waktu_masuk')
            ->limit(5)
            ->get();

        return view('parkir.crud-tambah-kendaraan', [
            'daftar_lokasi'   => $daftarLokasi,
            'riwayat'         => $riwayat,
            'nomor_kendaraan' => $nomorKendaraan,
            'jenis_kendaraan' => $jenisKendaraan,
            'last_lokasi'     => $lastLokasi,
            'nomor_err'       => $nomorErr,
            'jenis_err'       => $jenisErr,
            'lokasi_err'      => $lokasiErr,
        ]);
    }

    /** hapus_kendaraan.php — hapus data kendaraan. */
    public function destroy(int $id)
    {
        try {
            DB::table('kendaraan')->where('id', $id)->delete();
            AuditService::log('parkir', 'hapus_kendaraan', 'kendaraan', $id);
        } catch (\Throwable $e) {
            report($e);
        }
        return redirect('/parkir/info')->with('flash_success', 'Data kendaraan berhasil dihapus.');
    }
}
