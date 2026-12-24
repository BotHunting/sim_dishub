<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * surat_menyurat.php + tambah_surat.php + edit_surat.php + riwayat_surat.php
 * — korespondensi surat masuk/keluar (tabel suratmenyurat).
 */
class SuratController extends Controller
{
    private function seksiOptions(): array
    {
        return DB::table('seksi')->orderBy('nama_seksi')->pluck('nama_seksi')->all();
    }

    /** Daftar surat berstatus Draft. */
    public function index()
    {
        $rows = DB::table('suratmenyurat')
            ->where('status', 'Draft')
            ->orderByDesc('tanggal')
            ->get();

        return view('umum.admin.surat', [
            'rows'       => $rows,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-surat',
        ]);
    }

    /** Riwayat surat terkirim (Sent) per bulan. */
    public function riwayat(Request $request)
    {
        $months = TataUsahaService::bulanUnik('suratmenyurat', ['Sent']);
        $bulan  = TataUsahaService::bulanAktif($request->query('month'), $months);

        $query = DB::table('suratmenyurat')->where('status', 'Sent')->orderByDesc('tanggal');
        TataUsahaService::applyBulan($query, $bulan);
        $rows = $query->get();

        return view('umum.admin.surat_riwayat', [
            'rows'       => $rows,
            'months'     => $months,
            'bulan'      => $bulan,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-surat',
        ]);
    }

    /** Form tambah surat (tambah_surat.php). */
    public function create()
    {
        return view('umum.admin.surat_form', [
            'item'         => null,
            'seksiOptions' => $this->seksiOptions(),
            'activeMenu'   => 'tu-surat',
        ]);
    }

    /** Simpan surat baru. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat'       => ['required', 'string', 'max:255'],
            'tanggal'           => ['required', 'date'],
            'pengirim'          => ['required', 'string', 'max:255'],
            'penerima'          => ['required', 'string', 'max:255'],
            'subjek'            => ['required', 'string', 'max:255'],
            'isi'               => ['required', 'string'],
            'file_google_drive' => ['required', 'url', 'max:255'],
        ]);

        $id = DB::table('suratmenyurat')->insertGetId($data + ['status' => 'Draft']);

        AuditService::log('umum', 'tambah', 'suratmenyurat', $id, "Tambah surat: {$data['nomor_surat']} — {$data['subjek']}");

        return redirect('/umum/admin/surat-menyurat')->with('success', 'Surat berhasil ditambahkan.');
    }

    /** Form edit surat (edit_surat.php). */
    public function edit(int $id)
    {
        $item = DB::table('suratmenyurat')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/surat-menyurat')->with('error', 'Data surat tidak ditemukan.');
        }

        return view('umum.admin.surat_form', [
            'item'         => $item,
            'seksiOptions' => $this->seksiOptions(),
            'activeMenu'   => 'tu-surat',
        ]);
    }

    /** Simpan perubahan surat. */
    public function update(Request $request, int $id)
    {
        $item = DB::table('suratmenyurat')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/surat-menyurat')->with('error', 'Data surat tidak ditemukan.');
        }

        $data = $request->validate([
            'nomor_surat'       => ['required', 'string', 'max:255'],
            'tanggal'           => ['required', 'date'],
            'pengirim'          => ['nullable', 'string', 'max:255'],
            'penerima'          => ['nullable', 'string', 'max:255'],
            'subjek'            => ['required', 'string', 'max:255'],
            'isi'               => ['required', 'string'],
            'status'            => ['required', 'in:Draft,Sent'],
            'file_google_drive' => ['nullable', 'url', 'max:255'],
        ]);

        // Pertahankan link lama bila dikosongkan (perilaku lama)
        if (($data['file_google_drive'] ?? '') === '') {
            unset($data['file_google_drive']);
        }

        DB::table('suratmenyurat')->where('id', $id)->update($data);

        AuditService::log('umum', 'edit', 'suratmenyurat', $id, "Edit surat: {$data['nomor_surat']}");

        return redirect('/umum/admin/surat-menyurat')->with('success', 'Surat berhasil diperbarui.');
    }

    /** Hapus surat. */
    public function destroy(Request $request, int $id)
    {
        if (auth()->user()->rules === 'Staff') {
            abort(403);
        }
        $deleted = DB::table('suratmenyurat')->where('id', $id)->delete();
        if ($deleted) {
            AuditService::log('umum', 'hapus', 'suratmenyurat', $id, 'Hapus data suratmenyurat');
        }

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/surat-menyurat');

        return redirect($returnUrl)->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
        );
    }
}
