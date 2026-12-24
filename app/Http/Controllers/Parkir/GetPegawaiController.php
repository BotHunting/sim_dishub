<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;

/**
 * Port modules/parkir/get_pegawai.php — endpoint JSON data pegawai
 * (dipakai form tambah petugas). POST id → {nip, jabatan} atau {error}.
 */
class GetPegawaiController extends Controller
{
    public function __invoke(Request $request)
    {
        $id = $request->input('id');
        if ($id === null) {
            return response()->json(['error' => 'Data pegawai tidak ditemukan.']);
        }

        $row = Pegawai::where('id', (int) $id)->first(['nip', 'jabatan']);
        if (!$row) {
            return response()->json(['error' => 'Gagal mengambil data pegawai.']);
        }

        return response()->json([
            'nip'     => $row->nip,
            'jabatan' => $row->jabatan,
        ]);
    }
}
