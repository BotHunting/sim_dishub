<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Parkir;
use App\Models\TarifParkir;

/**
 * Port halaman "Daftar Parkir" — tabel ringkas lokasi parkir + tarif.
 * Publik, tanpa auth. Data: tabel `parkir` + `tarif_parkir`.
 */
class DaftarParkirController extends Controller
{
    public function index()
    {
        $parkir = Parkir::orderBy('id')->get();
        $tarif  = TarifParkir::orderBy('id')->get();

        // Ringkasan tarif jam pertama per jenis kendaraan, mis. "Motor Rp2.000 • Mobil Rp3.000"
        $tarif_ringkas = $tarif->map(function ($t) {
            return $t->jenis_kendaraan . ' Rp' . number_format((float) $t->tarif_jam_pertama, 0, ',', '.');
        })->implode(' • ');

        return view('parkir.daftar-parkir', [
            'parkir'       => $parkir,
            'tarif'        => $tarif,
            'tarif_ringkas' => $tarif_ringkas,
        ]);
    }
}
