<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * pegawai.php + tambah_pegawai.php + edit_pegawai.php + get_bidang.php + get_seksi.php
 * — data kepegawaian (tabel pegawai, jabatan, seksi, bidang).
 */
class PegawaiController extends Controller
{
    /** Daftar pegawai dikelompokkan per seksi — bidang. */
    public function index()
    {
        $groups = [];
        $groupKeys = DB::table('pegawai')
            ->select('seksi', 'bidang')
            ->distinct()
            ->orderBy('seksi')
            ->orderBy('bidang')
            ->get();

        foreach ($groupKeys as $g) {
            $list = DB::table('pegawai')
                ->where('seksi', $g->seksi)
                ->where('bidang', $g->bidang)
                ->orderBy('nama')
                ->get();
            if ($list->isNotEmpty()) {
                $groups[] = ['seksi' => $g->seksi, 'bidang' => $g->bidang, 'rows' => $list];
            }
        }

        return view('umum.admin.pegawai', [
            'groups'      => $groups,
            'isStaff'     => auth()->user()->rules === 'Staff',
            'activeMenu'  => 'tu-kepegawaian',
        ]);
    }

    /** Opsi jabatan (nama unik). */
    private function jabatanOptions(): array
    {
        return DB::table('jabatan')->select('nama_jabatan')->distinct()->orderBy('nama_jabatan')->pluck('nama_jabatan')->all();
    }

    /** Form tambah pegawai (tambah_pegawai.php). */
    public function create(Request $request)
    {
        return view('umum.admin.pegawai_form', [
            'item'           => null,
            'jabatanOptions' => $this->jabatanOptions(),
            'returnUrl'      => TataUsahaService::safeReturnUrl($request->query('return'), '/umum/admin/pegawai'),
            'activeMenu'     => 'tu-kepegawaian',
        ]);
    }

    /** Simpan pegawai baru. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'pangkat' => ['required', 'string', 'max:50'],
            'nip'     => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'jabatan' => ['required', 'string', 'max:100'],
            'seksi'   => ['required', 'string', 'max:100'],
            'bidang'  => ['required', 'string', 'max:50'],
        ]);

        DB::table('pegawai')->insert($data);

        return redirect('/umum/admin/pegawai')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /** Form edit pegawai (edit_pegawai.php). */
    public function edit(Request $request, int $id)
    {
        $item = DB::table('pegawai')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }

        return view('umum.admin.pegawai_form', [
            'item'           => $item,
            'jabatanOptions' => $this->jabatanOptions(),
            'returnUrl'      => TataUsahaService::safeReturnUrl($request->query('return'), '/umum/admin/pegawai'),
            'activeMenu'     => 'tu-kepegawaian',
        ]);
    }

    /** Simpan perubahan pegawai. */
    public function update(Request $request, int $id)
    {
        $item = DB::table('pegawai')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $data = $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'pangkat' => ['required', 'string', 'max:50'],
            'nip'     => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
            'jabatan' => ['required', 'string', 'max:100'],
            'seksi'   => ['required', 'string', 'max:100'],
            'bidang'  => ['required', 'string', 'max:50'],
        ]);

        DB::table('pegawai')->where('id', $id)->update($data);

        return redirect('/umum/admin/pegawai')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /** Hapus pegawai. */
    public function destroy(Request $request, int $id)
    {
        if (auth()->user()->rules === 'Staff') {
            abort(403);
        }
        $deleted = DB::table('pegawai')->where('id', $id)->delete();
        if ($deleted) {
            AuditService::log('umum', 'hapus', 'pegawai', $id, 'Hapus data pegawai');
        }

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/pegawai');

        return redirect($returnUrl)->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
        );
    }

    /** get_bidang.php — bidang unik untuk nama jabatan (JSON). */
    public function getBidang(Request $request)
    {
        $jabatan = trim((string) $request->query('jabatan', ''));
        if ($jabatan === '') {
            return response()->json(['error' => 'Parameter "jabatan" tidak ditemukan.'], 422);
        }

        $bidang = DB::table('jabatan')->where('nama_jabatan', $jabatan)->distinct()->pluck('bidang')->implode(', ');

        return response()->json(['bidang' => $bidang]);
    }

    /** get_seksi.php — seksi unik untuk nama jabatan (JSON). */
    public function getSeksi(Request $request)
    {
        $jabatan = trim((string) $request->query('jabatan', ''));
        if ($jabatan === '') {
            return response()->json(['error' => 'Parameter "jabatan" tidak ditemukan.'], 422);
        }

        $seksi = DB::table('jabatan')->where('nama_jabatan', $jabatan)->distinct()->pluck('seksi')->implode(', ');

        return response()->json(['seksi' => $seksi]);
    }
}
