<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Parkir;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Port modules/parkir/daftar_lokasi.php, proses_tambah_lokasi.php,
 * edit_lokasi.php, dan hapus_lokasi.php.
 *
 * Catatan: tabel `parkir` memiliki kolom NOT NULL (alamat, keterangan, foto)
 * tanpa default — insert lokasi-saja diisi string kosong agar kompatibel
 * dengan mode SQL strict.
 */
class LokasiParkirController extends Controller
{
    use ParkirCrudHelpers;

    /** daftar_lokasi.php — GET: form tambah + tabel lokasi. POST: insert (self-post lama). */
    public function index(Request $request)
    {
        $errors = [];
        $message = '';
        $lokasi = '';

        if ($request->isMethod('POST')) {
            $lokasi = trim((string) $request->input('lokasi'));
            if ($lokasi === '') {
                $errors[] = 'Field lokasi harus diisi';
            } else {
                try {
                    DB::table('parkir')->insert([
                        'lokasi'     => $lokasi,
                        'alamat'     => '',
                        'keterangan' => '',
                        'foto'       => '',
                    ]);
                    AuditService::log('parkir', 'tambah_lokasi', 'parkir', null, 'Lokasi: ' . $lokasi);
                    $message = 'Data lokasi berhasil disimpan.';
                    $lokasi = '';
                } catch (\Throwable $e) {
                    report($e);
                    $errors[] = 'Gagal menambahkan lokasi';
                }
            }
        }

        $daftar = Parkir::orderBy('id')->get();

        return view('parkir.crud-daftar-lokasi', [
            'daftar'  => $daftar,
            'errors'  => $errors,
            'message' => $message,
            'lokasi'  => $lokasi,
        ]);
    }

    /** proses_tambah_lokasi.php — handler insert lalu redirect. */
    public function storeRedirect(Request $request)
    {
        $lokasi = trim((string) $request->input('lokasi'));

        try {
            DB::table('parkir')->insert([
                'lokasi'     => $lokasi,
                'alamat'     => '',
                'keterangan' => '',
                'foto'       => '',
            ]);
            AuditService::log('parkir', 'tambah_lokasi', 'parkir', null, 'Lokasi: ' . $lokasi);
            return redirect('/parkir/daftar-lokasi')->with('flash_success', 'Data lokasi berhasil disimpan.');
        } catch (\Throwable $e) {
            report($e);
            return redirect('/parkir/daftar-lokasi')->with('flash_error', 'Gagal menyimpan data.');
        }
    }

    /** Alias store() untuk route POST /parkir/daftar-lokasi. */
    public function store(Request $request)
    {
        return $this->index($request);
    }

    /** edit_lokasi.php — form edit kolom lokasi saja. */
    public function edit(Request $request)
    {
        $id = (int) $request->query('id', $request->input('id', 0));
        $row = $id > 0 ? Parkir::find($id) : null;

        if (!$row) {
            return redirect('/parkir/daftar-lokasi')->with('flash_error', 'Lokasi tidak ditemukan');
        }

        return view('parkir.crud-edit-lokasi', [
            'row'        => $row,
            'lokasi'     => $row->lokasi,
            'errors'     => [],
            'message'    => '',
            'return_url' => $this->parkirReturnUrl(
                $request->query('return', $request->input('return')),
                '/parkir/daftar-lokasi'
            ),
        ]);
    }

    /** edit_lokasi.php — POST update kolom lokasi. */
    public function update(Request $request)
    {
        $id = (int) $request->input('id', $request->query('id', 0));
        $row = $id > 0 ? Parkir::find($id) : null;

        if (!$row) {
            return redirect('/parkir/daftar-lokasi')->with('flash_error', 'Lokasi tidak ditemukan');
        }

        $errors = [];
        $message = '';
        $lokasi = $row->lokasi;

        $lokasiBaru = trim((string) $request->input('lokasi'));
        if ($lokasiBaru === '') {
            $errors[] = 'Field lokasi harus diisi';
        } else {
            try {
                DB::table('parkir')->where('id', $id)->update(['lokasi' => $lokasiBaru]);
                AuditService::log('parkir', 'edit_lokasi', 'parkir', $id, 'Lokasi: ' . $lokasiBaru);
                $message = 'Data lokasi berhasil diperbarui.';
                $lokasi = $lokasiBaru;
            } catch (\Throwable $e) {
                report($e);
                $errors[] = 'Gagal memperbarui lokasi';
            }
        }

        return view('parkir.crud-edit-lokasi', [
            'row'        => $row,
            'lokasi'     => $lokasi,
            'errors'     => $errors,
            'message'    => $message,
            'return_url' => $this->parkirReturnUrl(
                $request->input('return', $request->query('return')),
                '/parkir/daftar-lokasi'
            ),
        ]);
    }

    /** hapus_lokasi.php — hapus baris parkir lalu kembali ke daftar lokasi. */
    public function destroy(int $id)
    {
        try {
            DB::table('parkir')->where('id', $id)->delete();
            AuditService::log('parkir', 'hapus_lokasi', 'parkir', $id);
        } catch (\Throwable $e) {
            report($e);
        }
        return redirect('/parkir/daftar-lokasi')->with('flash_success', 'Data lokasi berhasil dihapus.');
    }
}
