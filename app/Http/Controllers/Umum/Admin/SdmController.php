<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * sdm.php — Laporan SDM: rekap jumlah pegawai per jabatan/seksi/bidang (Chart.js).
 */
class SdmController extends Controller
{
    public function index(Request $request)
    {
        $allowedSort = ['nama_jabatan', 'seksi', 'bidang'];
        $sortBy = $request->query('sort', 'nama_jabatan');
        if (! in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'nama_jabatan';
        }

        // Kolom di-whitelist di atas — aman untuk GROUP BY/ORDER BY
        $rows = DB::table('jabatan')
            ->selectRaw("`{$sortBy}` AS kunci, SUM(jumlah_pegawai) AS total")
            ->groupBy('kunci')
            ->orderByDesc('total')
            ->get();

        $data = [];
        foreach ($rows as $r) {
            $data[$r->kunci] = (int) $r->total;
        }

        return view('umum.admin.sdm', [
            'data'       => $data,
            'sortBy'     => $sortBy,
            'sortLabel'  => ['nama_jabatan' => 'Jabatan', 'seksi' => 'Seksi', 'bidang' => 'Bidang'][$sortBy],
            'activeMenu' => 'tu-laporan',
        ]);
    }
}
