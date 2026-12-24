<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Support\Facades\DB;

/**
 * Port modules/parkir/daftar_kendaraan.php — halaman PUBLIK
 * (header/footer publik, tanpa auth).
 */
class DaftarKendaraanController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::orderByDesc('waktu_masuk')->get();

        return view('parkir.crud-daftar-kendaraan', [
            'kendaraan' => $kendaraan,
        ]);
    }
}
