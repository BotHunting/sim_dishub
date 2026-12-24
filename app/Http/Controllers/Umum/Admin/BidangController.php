<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * bidang.php + tambah_bidang.php + edit_bidang.php — daftar bidang (tabel bidang).
 */
class BidangController extends Controller
{
    /** Daftar bidang + jumlah jabatan terkait. */
    public function index()
    {
        $rows = DB::table('bidang')->orderBy('nama_bidang')->get();
        $daftar = $rows->map(function ($b) {
            return [
                'id'     => $b->id,
                'nama'   => $b->nama_bidang,
                'jumlah' => DB::table('jabatan')->where('bidang', $b->nama_bidang)->count(),
            ];
        })->all();

        return view('umum.admin.bidang', [
            'daftar'      => $daftar,
            'isStaff'     => auth()->user()->rules === 'Staff',
            'activeMenu'  => 'tu-kepegawaian',
        ]);
    }

    public function create()
    {
        return view('umum.admin.bidang_form', [
            'item'       => null,
            'returnUrl'  => TataUsahaService::safeReturnUrl(request()->query('return'), '/umum/admin/bidang'),
            'activeMenu' => 'tu-kepegawaian',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_bidang' => ['required', 'string', 'max:100'],
        ]);

        DB::table('bidang')->insert($data);

        return redirect('/umum/admin/bidang')->with('success', 'Bidang berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $item = DB::table('bidang')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/bidang')->with('error', 'Data bidang tidak ditemukan.');
        }

        return view('umum.admin.bidang_form', [
            'item'       => $item,
            'returnUrl'  => TataUsahaService::safeReturnUrl(request()->query('return'), '/umum/admin/bidang'),
            'activeMenu' => 'tu-kepegawaian',
        ]);
    }

    public function update(Request $request, int $id)
    {
        if (! DB::table('bidang')->where('id', $id)->exists()) {
            return redirect('/umum/admin/bidang')->with('error', 'Data bidang tidak ditemukan.');
        }

        $data = $request->validate([
            'nama_bidang' => ['required', 'string', 'max:100'],
        ]);

        DB::table('bidang')->where('id', $id)->update($data);

        return redirect('/umum/admin/bidang')->with('success', 'Bidang berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        if (auth()->user()->rules === 'Staff') {
            abort(403);
        }
        $deleted = DB::table('bidang')->where('id', $id)->delete();
        if ($deleted) {
            AuditService::log('umum', 'hapus', 'bidang', $id, 'Hapus data bidang');
        }

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/bidang');

        return redirect($returnUrl)->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
        );
    }
}
