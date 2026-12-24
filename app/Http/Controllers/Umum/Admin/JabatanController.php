<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * jabatan.php + tambah_jabatan.php + edit_jabatan.php
 * — struktur jabatan per bidang → seksi (tabel jabatan).
 */
class JabatanController extends Controller
{
    private function seksiOptions(): array
    {
        return DB::table('seksi')->select('nama_seksi')->distinct()->orderBy('nama_seksi')->pluck('nama_seksi')->all();
    }

    private function bidangOptions(): array
    {
        return DB::table('bidang')->orderBy('nama_bidang')->pluck('nama_bidang')->all();
    }

    /** Struktur bidang -> seksi -> jabatan dengan jumlah pegawai. */
    public function index()
    {
        $jabatanPerBidang = [];

        $bidangs = DB::table('bidang')->orderBy('nama_bidang')->get();
        foreach ($bidangs as $b) {
            $perSeksi = [];
            $seksis = DB::table('seksi')->where('bidang', $b->nama_bidang)->orderBy('nama_seksi')->get();
            foreach ($seksis as $s) {
                $list = DB::table('jabatan')
                    ->where('bidang', $b->nama_bidang)
                    ->where('seksi', $s->nama_seksi)
                    ->orderBy('nama_jabatan')
                    ->get()
                    ->map(function ($j) {
                        $j->jumlah_pegawai = DB::table('pegawai')->where('jabatan', $j->nama_jabatan)->count();

                        return $j;
                    })
                    ->all();
                if ($list) {
                    $perSeksi[$s->nama_seksi] = $list;
                }
            }
            if ($perSeksi) {
                $jabatanPerBidang[$b->nama_bidang] = $perSeksi;
            }
        }

        return view('umum.admin.jabatan', [
            'jabatanPerBidang' => $jabatanPerBidang,
            'isStaff'         => auth()->user()->rules === 'Staff',
            'activeMenu'      => 'tu-kepegawaian',
        ]);
    }

    /** Form tambah jabatan (tambah_jabatan.php). */
    public function create(Request $request)
    {
        return view('umum.admin.jabatan_form', [
            'item'           => null,
            'seksiOptions'   => $this->seksiOptions(),
            'bidangOptions'  => $this->bidangOptions(),
            'returnUrl'      => TataUsahaService::safeReturnUrl($request->query('return'), '/umum/admin/jabatan'),
            'activeMenu'     => 'tu-kepegawaian',
        ]);
    }

    /** Simpan jabatan baru. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'seksi'           => ['required', 'string', 'max:100'],
            'nama_jabatan'    => ['required', 'string', 'max:100'],
            'bidang'          => ['required', 'string', 'max:100'],
            'link_google_drive' => ['required', 'url', 'max:255'],
        ]);

        DB::table('jabatan')->insert([
            'bidang'       => $data['bidang'],
            'seksi'        => $data['seksi'],
            'nama_jabatan' => $data['nama_jabatan'],
            'anjab'        => $data['link_google_drive'],
        ]);

        return redirect('/umum/admin/jabatan')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    /** Form edit jabatan (edit_jabatan.php) — dua form: data & link ANJAB. */
    public function edit(Request $request, $id = null)
    {
        $id = (int) ($id ?: $request->query('id', 0));
        $item = DB::table('jabatan')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/jabatan')->with('error', 'Data jabatan tidak ditemukan.');
        }

        return view('umum.admin.jabatan_form', [
            'item'           => $item,
            'seksiOptions'   => $this->seksiOptions(),
            'bidangOptions'  => $this->bidangOptions(),
            'returnUrl'      => TataUsahaService::safeReturnUrl($request->query('return'), '/umum/admin/jabatan'),
            'activeMenu'     => 'tu-kepegawaian',
        ]);
    }

    /** Simpan perubahan jabatan — bedakan via tombol submit (simpan_perubahan / simpan_link). */
    public function update(Request $request, $id = null)
    {
        $id = (int) ($id ?: $request->query('id', $request->input('id', 0)));
        $item = DB::table('jabatan')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/jabatan')->with('error', 'Data jabatan tidak ditemukan.');
        }

        if ($request->has('simpan_link')) {
            $data = $request->validate([
                'link_google_drive' => ['nullable', 'string', 'max:255'],
            ]);
            DB::table('jabatan')->where('id', $id)->update(['anjab' => $data['link_google_drive'] ?? '']);

            $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/jabatan');

            return redirect($returnUrl)->with('success', 'Link ANJAB berhasil disimpan.');
        }

        $data = $request->validate([
            'nama_jabatan' => ['required', 'string', 'max:100'],
            'seksi'        => ['required', 'string', 'max:100'],
            'bidang'       => ['required', 'string', 'max:100'],
        ]);
        DB::table('jabatan')->where('id', $id)->update($data);

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/jabatan');

        return redirect($returnUrl)->with('success', 'Data jabatan berhasil diperbarui.');
    }

    /** get_bidang_jabatan.php — bidang untuk nama seksi (JSON). */
    public function getBidangJabatan(Request $request)
    {
        $seksi = trim((string) ($request->input('seksi') ?? $request->query('seksi', '')));
        if ($seksi === '') {
            return response()->json(['error' => 'Seksi tidak tersedia'], 422);
        }

        $bidang = DB::table('seksi')->where('nama_seksi', $seksi)->value('bidang');
        if ($bidang === null) {
            return response()->json(['error' => 'Tidak dapat menemukan bidang untuk seksi yang dipilih'], 404);
        }

        return response()->json(['bidang' => $bidang]);
    }

    /** Hapus jabatan. */
    public function destroy(Request $request, int $id)
    {
        if (auth()->user()->rules === 'Staff') {
            abort(403);
        }
        $deleted = DB::table('jabatan')->where('id', $id)->delete();
        if ($deleted) {
            AuditService::log('umum', 'hapus', 'jabatan', $id, 'Hapus data jabatan');
        }

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/jabatan');

        return redirect($returnUrl)->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
        );
    }
}
