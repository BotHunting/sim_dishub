<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Parkir;

/**
 * Port modules/parkir/tampil_parkir.php — halaman PUBLIK.
 */
class TampilParkirController extends Controller
{
    public function index()
    {
        $parkir = Parkir::all();

        return view('parkir.public-tampil-parkir', [
            'parkir' => $parkir,
        ]);
    }
}
