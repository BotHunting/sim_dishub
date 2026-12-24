<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\LaporanParkir;
use App\Models\Parkir;
use App\Models\PetugasParkir;
use Illuminate\Support\Facades\DB;

/**
 * Port modules/parkir/info_parkir.php — halaman admin "Lokasi & Data Parkir"
 * (statistik + 3 tab: lokasi, kendaraan & retribusi, petugas).
 * Route dilindungi middleware auth.
 */
class ParkirInfoController extends Controller
{
    public function index()
    {
        // Statistik ringkas (toleran bila tabel belum ada)
        $stat = ['lokasi' => 0, 'petugas' => 0, 'kendaraan' => 0, 'laporan' => 0];
        foreach ([
            'lokasi'    => 'SELECT COUNT(*) c FROM parkir',
            'petugas'   => 'SELECT COUNT(*) c FROM petugas_parkir',
            'kendaraan' => 'SELECT COUNT(*) c FROM kendaraan',
            'laporan'   => 'SELECT COUNT(*) c FROM laporan_parkir',
        ] as $k => $q) {
            try {
                $stat[$k] = (int) (DB::selectOne($q)->c ?? 0);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $daftar_lokasi = Parkir::orderBy('lokasi')->get();
        $daftar_kendaraan = Kendaraan::orderByDesc('waktu_masuk')->limit(200)->get();
        $daftar_petugas = PetugasParkir::orderBy('nama')->get();

        $lokasi_list = $daftar_lokasi->pluck('lokasi')
            ->filter()->unique()->values()->all();
        sort($lokasi_list);

        return view('parkir.info', [
            'stat'             => $stat,
            'daftar_lokasi'    => $daftar_lokasi,
            'daftar_kendaraan' => $daftar_kendaraan,
            'daftar_petugas'   => $daftar_petugas,
            'lokasi_list'      => $lokasi_list,
            'activeMenu'       => 'parkir-data',
        ]);
    }
}
