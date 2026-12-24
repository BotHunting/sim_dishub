<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disposisi;
use App\Models\MutasiKeluar;
use App\Models\MutasiMasuk;
use App\Models\NumpangujiKeluar;
use App\Models\NumpangujiMasuk;
use App\Models\Pelayananumum;
use App\Models\Pinjaman;
use App\Models\RubahBentuk;
use App\Models\RubahSifat;

class DashboardController extends Controller
{
    public function index()
    {
        $pkbPending = MutasiMasuk::count() + MutasiKeluar::count()
            + NumpangujiMasuk::count() + NumpangujiKeluar::count()
            + RubahBentuk::count() + RubahSifat::count();

        return view('admin.dashboard', [
            'stat' => [
                'pelayanan_pending' => Pelayananumum::where('status', 'Pending')->count(),
                'disposisi_pending' => Disposisi::where('status', 'Pending')->count(),
                'pinjaman_aktif'    => Pinjaman::where('status', 'Belum Dikembalikan')->count(),
                'pkb_pending'       => $pkbPending,
            ],
            'role_label' => ['Kepala' => 'Kepala', 'admin' => 'Admin', 'Staff' => 'Staff'][auth()->user()->rules] ?? 'Petugas',
            'is_admin'   => in_array(auth()->user()->rules, ['Kepala', 'admin'], true),
        ]);
    }
}
