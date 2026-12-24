<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Parkir;
use App\Models\PetugasParkir;

/**
 * Port modules/parkir/index.php — landing page PUBLIK modul parkir
 * (hero, about, statistik counter, why-us). Tanpa auth.
 */
class ParkirIndexController extends Controller
{
    public function index()
    {
        return view('parkir.index', [
            'total_petugas' => PetugasParkir::count(),
            'total_lokasi'  => Parkir::count(),
            'total_masuk'   => Kendaraan::where('status', 'Masuk')->count(),
            'total_keluar'  => Kendaraan::where('status', 'Keluar')->count(),
            'is_logged_in'  => auth()->check(),
        ]);
    }
}
