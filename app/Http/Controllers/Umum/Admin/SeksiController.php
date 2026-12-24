<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * seksi.php + tambah_seksi.php + edit_seksi.php — daftar seksi (tabel seksi).
 */
class SeksiController extends Controller
{
    private function bidangOptions(): array
    {
        return DB::table('bidang')->orderBy('nama_bidang')->pluck('nama_bidang')->all();
    }

    /** Daftar seksi + jumlah jabatan terkait. */
    public function index()
    {
        $daftarSeksi = DB::table('seksi')
            ->leftJoin('jabatan', 'jabatan.seksi', '=', 'seksi.nama_seksi')
            ->select('seksi.*')
            ->selectRaw('COUNT(jabatan.id) AS jumlah_jabatan')
            ->groupBy('seksi.id')
            ->orderBy('seksi.nama_seksi')
            ->get();

        return view('umum.admin.seksi', [
            'daftarSeksi' => $daftarSeksi,
            'isStaff'     => auth()->user()->rules === 'Staff',
            'activeMenu'  => 'tu-kepegawaian',
        ]);
    }

    public function create()
    {
        return view('umum.admin.seksi_form', [
            'item'          => null,
            'bidangOptions' => $this->bidangOptions(),
            'returnUrl'     => TataUsahaService::safeReturnUrl(request()->query('return'), '/umum/admin/seksi'),
            'activeMenu'    => 'tu-kepegawaian',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_seksi' => ['required', 'string', 'max:100'],
            'bidang'     => ['required', 'string', 'max:100'],
        ]);

        DB::table('seksi')->insert($data);

        return redirect('/umum/admin/seksi')->with('success', 'Seksi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $item = DB::table('seksi')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/seksi')->with('error', 'Data seksi tidak ditemukan.');
        }

        return view('umum.admin.seksi_form', [
            'item'          => $item,
            'bidangOptions' => $this->bidangOptions(),
            'returnUrl'     => TataUsahaService::safeReturnUrl(request()->query('return'), '/umum/admin/seksi'),
            'activeMenu'    => 'tu-kepegawaian',
        ]);
    }

    public function update(Request $request, int $id)
    {
        if (! DB::table('seksi')->where('id', $id)->exists()) {
            return redirect('/umum/admin/seksi')->with('error', 'Data seksi tidak ditemukan.');
        }

        $data = $request->validate([
            'nama_seksi' => ['required', 'string', 'max:100'],
            'bidang'     => ['required', 'string', 'max:100'],
        ]);

        DB::table('seksi')->where('id', $id)->update($data);

        return redirect('/umum/admin/seksi')->with('success', 'Seksi berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        if (auth()->user()->rules === 'Staff') {
            abort(403);
        }
        $deleted = DB::table('seksi')->where('id', $id)->delete();
        if ($deleted) {
            AuditService::log('umum', 'hapus', 'seksi', $id, 'Hapus data seksi');
        }

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/seksi');

        return redirect($returnUrl)->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
        );
    }
}
