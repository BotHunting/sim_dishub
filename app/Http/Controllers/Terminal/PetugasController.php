<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Petugas;
use App\Models\Terminal;
use App\Services\AuditService;
use App\Services\TerminalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Port dari modules/terminal/tambah_petugas.php, edit_petugas.php,
 * hapus_petugas.php — CRUD petugas terminal (admin, grup laporan).
 */
class PetugasController extends Controller
{
    /** tambah_petugas.php — GET+POST self-posting. */
    public function store(Request $request)
    {
        if ($request->isMethod('post')) {
            return $this->handleStore($request);
        }

        return view('terminal.petugas.form', [
            'mode'         => 'tambah',
            'row'          => null,
            'pegawai_list' => Pegawai::orderBy('nama')->get(['id', 'nama', 'nip', 'jabatan']),
            'terminal_list' => $this->terminalList(null),
            'returnUrl'    => $this->returnUrl($request, '/terminal/laporan'),
        ]);
    }

    private function handleStore(Request $request)
    {
        $nama         = trim((string) $request->input('nama', ''));
        $nip          = trim((string) $request->input('nip', ''));
        $jabatan      = trim((string) $request->input('jabatan', ''));
        $jadwalKerja  = trim((string) $request->input('jadwal_kerja', ''));
        $telepon      = trim((string) $request->input('telepon', ''));

        if ($nama === '' || $nip === '' || $jabatan === '' || $telepon === '') {
            return redirect('/terminal/tambah-petugas')
                ->with('flash_error', 'Data form tidak lengkap. Periksa kembali isian.');
        }

        $fotoName = null;
        if ($request->hasFile('foto') && $request->file('foto')->getSize() > 0) {
            $fotoName = TerminalService::saveUpload($request->file('foto'), 'petugas');
            if ($fotoName === null) {
                return redirect('/terminal/tambah-petugas')
                    ->with('flash_error', 'Upload foto gagal. Pastikan file gambar maksimal 5MB.');
            }
        }

        try {
            $id = DB::table('petugas')->insertGetId([
                'nama'         => $nama,
                'nip'          => $nip,
                'jabatan'      => $jabatan,
                'jadwal_kerja' => $jadwalKerja,
                'telepon'      => $telepon,
                'foto'         => (string) $fotoName, // kolom BLOB NOT NULL — simpan nama file
            ]);
        } catch (\Throwable $e) {
            report($e);

            return redirect('/terminal/tambah-petugas')
                ->with('flash_error', 'Gagal menyimpan data petugas.');
        }

        AuditService::log('terminal', 'tambah', 'petugas', (int) $id, "Petugas {$nama} ({$nip})");

        return redirect('/terminal/laporan')
            ->with('flash_success', 'Petugas berhasil ditambahkan.');
    }

    /** edit_petugas.php — GET+POST self-posting. */
    public function edit(Request $request)
    {
        $id  = (int) $request->input('id', $request->query('id', 0));
        $row = $id ? Petugas::find($id) : null;
        if (!$row) {
            return redirect('/terminal/laporan');
        }

        if ($request->isMethod('post')) {
            return $this->handleEdit($request, $row);
        }

        return view('terminal.petugas.form', [
            'mode'         => 'edit',
            'row'          => $row,
            'pegawai_list' => collect(),
            'terminal_list' => $this->terminalList($row->jadwal_kerja),
            'returnUrl'    => $this->returnUrl($request, '/terminal/laporan'),
        ]);
    }

    private function handleEdit(Request $request, Petugas $row)
    {
        $nama         = trim((string) $request->input('nama', ''));
        $nip          = trim((string) $request->input('nip', ''));
        $jabatan      = trim((string) $request->input('jabatan', ''));
        $jadwalKerja  = trim((string) $request->input('jadwal_kerja', ''));
        $telepon      = trim((string) $request->input('telepon', ''));

        $fotoName = null;
        if ($request->hasFile('foto') && $request->file('foto')->getSize() > 0) {
            $fotoName = TerminalService::saveUpload($request->file('foto'), 'petugas');
            if ($fotoName === null) {
                return redirect('/terminal/edit-petugas?id=' . $row->id)
                    ->with('flash_error', 'Upload foto gagal. Pastikan file gambar maksimal 5MB.');
            }
        }

        $data = [
            'nama'         => $nama,
            'nip'          => $nip,
            'jabatan'      => $jabatan,
            'jadwal_kerja' => $jadwalKerja,
            'telepon'      => $telepon,
        ];
        if ($fotoName !== null) {
            $data['foto'] = $fotoName;
        }

        $ok = DB::table('petugas')->where('id', $row->id)->update($data) !== false;

        if ($ok) {
            AuditService::log('terminal', 'edit', 'petugas', (int) $row->id, "Petugas {$nama} ({$nip})");
        }

        return redirect('/terminal/laporan?edit=' . ($ok ? 'success' : 'error'))
            ->with($ok ? 'flash_success' : 'flash_error',
                $ok ? 'Data petugas berhasil diperbarui.' : 'Gagal memperbarui data petugas.');
    }

    /** hapus_petugas.php — DELETE atau GET + ?csrf_token=. */
    public function destroy(Request $request)
    {
        if ($request->isMethod('get')
            && !hash_equals((string) csrf_token(), (string) $request->query('csrf_token', ''))) {
            abort(419);
        }

        $id = (int) $request->input('id', $request->query('id', 0));
        if ($id <= 0) {
            return redirect('/terminal/laporan?delete=error');
        }

        $row = Petugas::find($id);
        $ok  = $row ? DB::table('petugas')->where('id', $id)->delete() > 0 : false;

        if ($ok) {
            AuditService::log('terminal', 'hapus', 'petugas', $id, 'Nama: ' . ($row->nama ?? '-'));
        }

        return redirect('/terminal/laporan?delete=' . ($ok ? 'success' : 'error'));
    }

    private function terminalList(?string $current): array
    {
        $list = Terminal::orderBy('lokasi')->pluck('lokasi')->all();
        if ($current !== null && trim((string) $current) !== '' && !in_array($current, $list, true)) {
            $list[] = $current;
        }
        sort($list);

        return $list;
    }

    private function returnUrl(Request $request, string $fallback): string
    {
        $candidate = $request->query('return') ?? $request->input('return') ?? $request->headers->get('referer', '');

        return TerminalService::safeReturnUrl($candidate, $fallback);
    }
}
