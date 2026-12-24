<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\PelayananKantor;
use App\Models\Pelayananumum;
use App\Models\Pengelolaan;
use App\Models\TestimoniHome;
use App\Models\TestimoniPelayanan;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'total_pegawai'          => Pegawai::count(),
            'total_pelayanan'        => Pelayananumum::count() + PelayananKantor::count(),
            'total_pelayanan_approved' => Pelayananumum::where('status', 'Approved')->count(),
            'jumlah_inventaris'      => Pengelolaan::count(),
            'testimoni_pelayanan'    => TestimoniPelayanan::all(),
            'testimoni_home'         => TestimoniHome::all(),
        ]);
    }
}
