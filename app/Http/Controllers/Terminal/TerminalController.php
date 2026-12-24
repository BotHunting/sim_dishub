<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\Terminal;
use App\Services\AuditService;
use App\Services\TerminalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Port dari modules/terminal/tambah_terminal.php, edit_terminal.php,
 * hapus_terminal.php — CRUD data terminal (admin).
 */
class TerminalController extends Controller
{
    /** GET+POST tambah_terminal.php — self-posting. */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            return $this->handleStore($request);
        }

        return view('terminal.terminal_form', [
            'mode'       => 'tambah',
            'row'        => null,
            'returnUrl'  => $this->returnUrl($request, '/terminal/info-terminal'),
        ]);
    }

    private function handleStore(Request $request)
    {
        $lokasi     = trim((string) $request->input('lokasi', ''));
        $alamat     = trim((string) $request->input('alamat', ''));
        $keterangan = trim((string) $request->input('keterangan', ''));

        if ($lokasi === '' || $alamat === '' || $keterangan === '') {
            return redirect('/terminal/tambah-terminal')
                ->with('flash_error', 'Data form tidak lengkap. Periksa kembali isian.');
        }

        $namaFoto = null;
        if ($request->hasFile('foto') && $request->file('foto')->getSize() > 0) {
            $namaFoto = TerminalService::saveUpload($request->file('foto'), 'terminal');
            if ($namaFoto === null) {
                return redirect('/terminal/tambah-terminal')
                    ->with('flash_error', 'Upload foto gagal. Pastikan file gambar maksimal 5MB.');
            }
        }

        try {
            $id = DB::table('terminal')->insertGetId([
                'lokasi'     => $lokasi,
                'alamat'     => $alamat,
                'keterangan' => $keterangan,
                'foto'       => (string) $namaFoto, // kolom BLOB NOT NULL — simpan string kosong bila tanpa foto
            ]);
        } catch (\Throwable $e) {
            report($e);

            return redirect('/terminal/tambah-terminal')
                ->with('flash_error', 'Gagal menyimpan data terminal.');
        }

        AuditService::log('terminal', 'tambah', 'terminal', (int) $id, "Terminal {$lokasi}");

        return redirect('/terminal/info-terminal?pesan=simpan_sukses')
            ->with('flash_success', 'Terminal berhasil ditambahkan.');
    }

    /** GET+POST edit_terminal.php — self-posting. */
    public function edit(Request $request)
    {
        $id  = (int) $request->input('id', $request->query('id', 0));
        $row = $id ? Terminal::find($id) : null;
        if (!$row) {
            return redirect('/terminal/info-terminal');
        }

        if ($request->isMethod('post')) {
            return $this->handleEdit($request, $row);
        }

        return view('terminal.terminal_form', [
            'mode'       => 'edit',
            'row'        => $row,
            'returnUrl'  => $this->returnUrl($request, '/terminal/info-terminal'),
        ]);
    }

    private function handleEdit(Request $request, Terminal $row)
    {
        $lokasi     = trim((string) $request->input('lokasi', ''));
        $alamat     = trim((string) $request->input('alamat', ''));
        $keterangan = trim((string) $request->input('keterangan', ''));

        $fotoPath = null;
        if ($request->hasFile('foto') && $request->file('foto')->getSize() > 0) {
            $fotoPath = TerminalService::saveUpload($request->file('foto'), 'terminal');
            if ($fotoPath === null) {
                return redirect('/terminal/edit-terminal?id=' . $row->id)
                    ->with('flash_error', 'Upload foto gagal. Pastikan file gambar maksimal 5MB.');
            }
        }

        $data = ['lokasi' => $lokasi, 'alamat' => $alamat, 'keterangan' => $keterangan];
        if ($fotoPath !== null) {
            $data['foto'] = $fotoPath;
        }

        $ok = DB::table('terminal')->where('id', $row->id)->update($data) !== false;

        if ($ok) {
            AuditService::log('terminal', 'edit', 'terminal', (int) $row->id, "Terminal {$lokasi}");
        }

        return redirect('/terminal/info-terminal?pesan=' . ($ok ? 'edit_sukses' : 'edit_gagal'))
            ->with($ok ? 'flash_success' : 'flash_error',
                $ok ? 'Data terminal berhasil diperbarui.' : 'Gagal memperbarui data terminal.');
    }

    /**
     * hapus_terminal.php — DELETE (form) atau GET + ?csrf_token= (link lama).
     */
    public function destroy(Request $request)
    {
        if ($request->isMethod('get')) {
            $token = (string) $request->query('csrf_token', '');
            if (!hash_equals((string) csrf_token(), $token)) {
                abort(419);
            }
        }

        $id = (int) $request->input('id', $request->query('id', 0));
        if ($id <= 0) {
            return redirect('/terminal/info-terminal?pesan=hapus_gagal');
        }

        $row = Terminal::find($id);
        $ok  = $row ? DB::table('terminal')->where('id', $id)->delete() > 0 : false;

        if ($ok) {
            AuditService::log('terminal', 'hapus', 'terminal', $id, 'Lokasi: ' . ($row->lokasi ?? '-'));
        }

        return redirect('/terminal/info-terminal?pesan=' . ($ok ? 'hapus_sukses' : 'hapus_gagal'));
    }

    private function returnUrl(Request $request, string $fallback): string
    {
        $candidate = $request->query('return') ?? $request->input('return') ?? $request->headers->get('referer', '');

        return TerminalService::safeReturnUrl($candidate, $fallback);
    }
}
