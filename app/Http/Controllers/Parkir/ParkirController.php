<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Parkir;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Port modules/parkir/tambah_parkir.php, edit_parkir.php, hapus_parkir.php —
 * CRUD lokasi parkir lengkap (lokasi, alamat, keterangan, foto).
 */
class ParkirController extends Controller
{
    use ParkirCrudHelpers;

    private function findOrRedirect(int $id)
    {
        $row = $id > 0 ? Parkir::find($id) : null;
        if (!$row) {
            return redirect('/parkir/info')->with('flash_error', 'Data lokasi parkir tidak ditemukan.');
        }
        return $row;
    }

    /** tambah_parkir.php — form tambah lokasi parkir. */
    public function create(Request $request)
    {
        return view('parkir.crud-tambah-parkir', [
            'lokasi'     => old('lokasi', ''),
            'alamat'     => old('alamat', ''),
            'keterangan' => old('keterangan', ''),
            'err'        => '',
            'return_url' => $this->parkirReturnUrl(
                $request->query('return', $request->input('return')),
                '/parkir/info'
            ),
        ]);
    }

    /** tambah_parkir.php — simpan lokasi parkir baru (self-posting). */
    public function store(Request $request)
    {
        $lokasi     = trim((string) $request->input('lokasi'));
        $alamat     = trim((string) $request->input('alamat'));
        $keterangan = trim((string) $request->input('keterangan'));

        if ($lokasi === '' || $alamat === '') {
            return view('parkir.crud-tambah-parkir', [
                'lokasi'     => $lokasi,
                'alamat'     => $alamat,
                'keterangan' => $keterangan,
                'err'        => 'Lokasi dan alamat wajib diisi.',
                'return_url' => $this->parkirReturnUrl(
                    $request->input('return', $request->query('return')),
                    '/parkir/info'
                ),
            ]);
        }

        $foto = trim((string) $request->input('foto', ''));
        if ($foto !== '' && !preg_match('~^https?://~i', $foto)) {
            return view('parkir.crud-tambah-parkir', [
                'lokasi'     => $lokasi,
                'alamat'     => $alamat,
                'keterangan' => $keterangan,
                'err'        => 'Link foto tidak valid. Gunakan URL http:// atau https://.',
                'return_url' => $this->parkirReturnUrl(
                    $request->input('return', $request->query('return')),
                    '/parkir/info'
                ),
            ]);
        }

        try {
            $lokasiUc = mb_strtoupper($lokasi, 'UTF-8');
            DB::table('parkir')->insert([
                'lokasi'     => $lokasiUc,
                'alamat'     => $alamat,
                'keterangan' => $keterangan,
                'foto'       => $foto ?? '',
            ]);
            AuditService::log('parkir', 'tambah_parkir', 'parkir', null, 'Lokasi: ' . $lokasiUc);
            return redirect('/parkir/info')->with('flash_success', 'Lokasi parkir ' . $lokasiUc . ' berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return view('parkir.crud-tambah-parkir', [
                'lokasi'     => $lokasi,
                'alamat'     => $alamat,
                'keterangan' => $keterangan,
                'err'        => 'Gagal menyimpan data.',
                'return_url' => $this->parkirReturnUrl(
                    $request->input('return', $request->query('return')),
                    '/parkir/info'
                ),
            ]);
        }
    }

    /** edit_parkir.php — form edit lokasi parkir. */
    public function edit(Request $request)
    {
        $id = (int) ($request->query('id', $request->input('id', 0)));
        $row = $this->findOrRedirect($id);
        if ($row instanceof \Illuminate\Http\RedirectResponse) {
            return $row;
        }

        return view('parkir.crud-edit-parkir', [
            'row'        => $row,
            'id'         => $id,
            'lokasi'     => $row->lokasi,
            'alamat'     => $row->alamat,
            'keterangan' => $row->keterangan,
            'foto_url'   => $this->parkirFotoUrl($row->foto, 'parkir'),
            'err'        => '',
            'return_url' => $this->parkirReturnUrl(
                $request->query('return', $request->input('return')),
                '/parkir/info'
            ),
        ]);
    }

    /** edit_parkir.php — update lokasi parkir (self-posting). */
    public function update(Request $request)
    {
        $id = (int) $request->input('id', $request->query('id', 0));
        $row = Parkir::find($id);
        if (!$row) {
            return redirect('/parkir/info')->with('flash_error', 'Data lokasi parkir tidak ditemukan.');
        }

        $lokasi     = trim((string) $request->input('lokasi'));
        $alamat     = trim((string) $request->input('alamat'));
        $keterangan = trim((string) $request->input('keterangan'));

        if ($lokasi === '' || $alamat === '') {
            return view('parkir.crud-edit-parkir', [
                'row'        => $row,
                'id'         => $id,
                'lokasi'     => $lokasi,
                'alamat'     => $alamat,
                'keterangan' => $keterangan,
                'foto_url'   => $this->parkirFotoUrl($row->foto, 'parkir'),
                'err'        => 'Lokasi dan alamat wajib diisi.',
                'return_url' => $this->parkirReturnUrl(
                    $request->input('return', $request->query('return')),
                    '/parkir/info'
                ),
            ]);
        }

        $lokasiUc = mb_strtoupper($lokasi, 'UTF-8');
        $data = [
            'lokasi'     => $lokasiUc,
            'alamat'     => $alamat,
            'keterangan' => $keterangan,
        ];

        $foto = trim((string) $request->input('foto', ''));
        if ($foto !== '' && !preg_match('~^https?://~i', $foto)) {
            return view('parkir.crud-edit-parkir', [
                'row'        => $row,
                'id'         => $id,
                'lokasi'     => $lokasi,
                'alamat'     => $alamat,
                'keterangan' => $keterangan,
                'foto_url'   => $this->parkirFotoUrl($row->foto, 'parkir'),
                'err'        => 'Link foto tidak valid. Gunakan URL http:// atau https://.',
                'return_url' => $this->parkirReturnUrl(
                    $request->input('return', $request->query('return')),
                    '/parkir/info'
                ),
            ]);
        }
        if ($foto !== '') {
            $data['foto'] = $foto;
        }
        }

        try {
            DB::table('parkir')->where('id', $id)->update($data);
            AuditService::log('parkir', 'edit_parkir', 'parkir', $id, 'Lokasi: ' . $lokasiUc);
            return redirect('/parkir/info')->with('flash_success', 'Data lokasi parkir berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);
            return view('parkir.crud-edit-parkir', [
                'row'        => $row,
                'id'         => $id,
                'lokasi'     => $lokasi,
                'alamat'     => $alamat,
                'keterangan' => $keterangan,
                'foto_url'   => $this->parkirFotoUrl($row->foto, 'parkir'),
                'err'        => 'Gagal memperbarui data.',
                'return_url' => $this->parkirReturnUrl(
                    $request->input('return', $request->query('return')),
                    '/parkir/info'
                ),
            ]);
        }
    }

    /** hapus_parkir.php — hapus lokasi parkir. */
    public function destroy(int $id)
    {
        try {
            DB::table('parkir')->where('id', $id)->delete();
            AuditService::log('parkir', 'hapus_parkir', 'parkir', $id);
        } catch (\Throwable $e) {
            report($e);
        }
        return redirect('/parkir/info')->with('flash_success', 'Data lokasi parkir berhasil dihapus.');
    }
}
