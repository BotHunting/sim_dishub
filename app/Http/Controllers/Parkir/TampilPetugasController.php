<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\PetugasParkir;

/**
 * Port modules/parkir/tampil_petugas.php — halaman PUBLIK.
 */
class TampilPetugasController extends Controller
{
    public function index()
    {
        $petugas = PetugasParkir::all();

        return view('parkir.public-tampil-petugas', [
            'petugas' => $petugas,
        ]);
    }
}
