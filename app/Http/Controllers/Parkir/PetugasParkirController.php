<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Parkir;
use App\Models\Pegawai;
use App\Models\PetugasParkir;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Port modules/parkir/daftar_petugas.php, tambah_petugas.php,
 * edit_petugas.php, hapus_petugas.php.
 *
 * Catatan deviasi: daftar_petugas.php lama meng-INSERT ke tabel `petugas`
 * (petugas terminal) padahal daftar/edit/hapus bekerja pada `petugas_parkir`.
 * Di sini insert diarahkan ke `petugas_parkir` agar konsisten dengan halaman
 * yang menampilkannya.
 */
class PetugasParkirController extends Controller
{
    use ParkirCrudHelpers;

    private function lokasiOptions(): array
    {
        return Parkir::orderBy('lokasi')->pluck('lokasi')->all();
    }

    /** daftar_petugas.php — GET daftar petugas_parkir; POST tambah cepat (self-post lama). */
    public function index(Request $request)
    {
        $errors = [];
        $success = '';
        $form = ['nama' => '', 'jabatan' => '', 'nip' => '', 'jadwal_kerja' => '', 'telepon' => ''];

        if ($request->isMethod('POST')) {
            foreach (['nama', 'jabatan', 'nip', 'jadwal_kerja', 'telepon'] as $f) {
                $form[$f] = trim((string) $request->input($f));
            }
            $valid = $form['nama'] !== '' && $form['jabatan'] !== ''
                && $form['nip'] !== '' && $form['jadwal_kerja'] !== '' && $form['telepon'] !== '';

            if (!$valid) {
                $errors[] = 'Semua field petugas harus diisi.';
            } else {
                try {
                    DB::table('petugas_parkir')->insert([
                        'nama'         => $form['nama'],
                        'nip'          => $form['nip'],
                        'jabatan'      => $form['jabatan'],
                        'jadwal_kerja' => $form['jadwal_kerja'],
                        'telepon'      => $form['telepon'],
                        'foto'         => '',
                    ]);
                    AuditService::log('parkir', 'tambah_petugas', 'petugas_parkir', null, 'Nama: ' . $form['nama']);
                    $success = 'Data petugas berhasil disimpan.';
                    $form = array_fill_keys(array_keys($form), '');
                } catch (\Throwable $e) {
                    report($e);
                    $errors[] = 'Terjadi kesalahan saat menyimpan data.';
                }
            }
        }

        $petugas = PetugasParkir::orderBy('id')
            ->get(['id', 'nama', 'nip', 'jabatan', 'jadwal_kerja', 'telepon']);

        return view('parkir.crud-daftar-petugas', [
            'petugas'       => $petugas,
            'lokasi_list'   => $this->lokasiOptions(),
            'form'          => $form,
            'errors'        => $errors,
            'success'       => $success,
        ]);
    }

    /** Alias store() untuk route POST /parkir/daftar-petugas. */
    public function storeDariDaftar(Request $request)
    {
        return $this->index($request);
    }

    /** tambah_petugas.php — form tambah petugas (dari data pegawai). */
    public function create(Request $request)
    {
        return view('parkir.crud-tambah-petugas', [
            'pegawai_list' => Pegawai::orderBy('nama')->get(['id', 'nama', 'nip', 'jabatan']),
            'lokasi_list'  => $this->lokasiOptions(),
            'nama'         => '',
            'nip'          => '',
            'jabatan'      => '',
            'jadwal_kerja' => '',
            'telepon'      => '',
            'err'          => '',
            'return_url'   => $this->parkirReturnUrl(
                $request->query('return', $request->input('return')),
                '/parkir/info'
            ),
        ]);
    }

    /** tambah_petugas.php — simpan petugas baru (self-posting). */
    public function store(Request $request)
    {
        $idPegawai   = (int) $request->input('pegawai', 0);
        $nama        = trim((string) $request->input('nama'));
        $nip         = trim((string) $request->input('nip'));
        $jabatan     = trim((string) $request->input('jabatan'));
        $jadwalKerja = mb_strtoupper(trim((string) $request->input('jadwal_kerja')), 'UTF-8');
        $telepon     = trim((string) $request->input('telepon'));

        $viewData = fn (string $err) => view('parkir.crud-tambah-petugas', [
            'pegawai_list' => Pegawai::orderBy('nama')->get(['id', 'nama', 'nip', 'jabatan']),
            'lokasi_list'  => $this->lokasiOptions(),
            'nama'         => $nama,
            'nip'          => $nip,
            'jabatan'      => $jabatan,
            'jadwal_kerja' => $jadwalKerja,
            'telepon'      => $telepon,
            'err'          => $err,
            'return_url'   => $this->parkirReturnUrl(
                $request->input('return', $request->query('return')),
                '/parkir/info'
            ),
        ]);

        if ($idPegawai <= 0 || $nama === '') {
            return $viewData('Pilih pegawai terlebih dahulu.');
        }

        $up = $this->parkirHandleUpload($request, 'foto', 'petugas');
        if ($up['error']) {
            return $viewData('Upload foto gagal. Pastikan file gambar maksimal 5MB.');
        }

        try {
            DB::table('petugas_parkir')->insert([
                'nama'         => $nama,
                'nip'          => $nip,
                'jabatan'      => $jabatan,
                'jadwal_kerja' => $jadwalKerja,
                'telepon'      => $telepon,
                'foto'         => $up['name'] ?? '',
            ]);
            AuditService::log('parkir', 'tambah_petugas', 'petugas_parkir', null, 'Nama: ' . $nama);
            return redirect('/parkir/info')->with('flash_success', 'Petugas ' . $nama . ' berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            return $viewData('Gagal menyimpan data.');
        }
    }

    /** edit_petugas.php — form edit petugas parkir. */
    public function edit(Request $request)
    {
        $id = (int) ($request->query('id', $request->input('id', 0)));
        $row = $id > 0 ? PetugasParkir::find($id) : null;
        if (!$row) {
            return redirect('/parkir/info')->with('flash_error', 'Data petugas tidak ditemukan.');
        }

        return view('parkir.crud-edit-petugas', [
            'row'         => $row,
            'id'          => $id,
            'nama'        => $row->nama,
            'nip'         => $row->nip,
            'jabatan'     => $row->jabatan,
            'jadwal_kerja' => $row->jadwal_kerja,
            'telepon'     => $row->telepon,
            'lokasi_list' => $this->lokasiOptions(),
            'foto_url'    => $this->parkirFotoUrl($row->foto, 'petugas'),
            'err'         => '',
            'return_url'  => $this->parkirReturnUrl(
                $request->query('return', $request->input('return')),
                '/parkir/info'
            ),
        ]);
    }

    /** edit_petugas.php — update petugas parkir (self-posting). */
    public function update(Request $request)
    {
        $id = (int) $request->input('id', $request->query('id', 0));
        $row = PetugasParkir::find($id);
        if (!$row) {
            return redirect('/parkir/info')->with('flash_error', 'Data petugas tidak ditemukan.');
        }

        $nama        = trim((string) $request->input('nama'));
        $nip         = trim((string) $request->input('nip'));
        $jabatan     = trim((string) $request->input('jabatan'));
        $jadwalKerja = mb_strtoupper(trim((string) $request->input('jadwal_kerja')), 'UTF-8');
        $telepon     = trim((string) $request->input('telepon'));

        $viewData = fn (string $err) => view('parkir.crud-edit-petugas', [
            'row'          => $row,
            'id'           => $id,
            'nama'         => $nama,
            'nip'          => $nip,
            'jabatan'      => $jabatan,
            'jadwal_kerja' => $jadwalKerja,
            'telepon'      => $telepon,
            'lokasi_list'  => $this->lokasiOptions(),
            'foto_url'     => $this->parkirFotoUrl($row->foto, 'petugas'),
            'err'          => $err,
            'return_url'   => $this->parkirReturnUrl(
                $request->input('return', $request->query('return')),
                '/parkir/info'
            ),
        ]);

        if ($nama === '') {
            return $viewData('Nama petugas wajib diisi.');
        }

        $up = $this->parkirHandleUpload($request, 'foto', 'petugas');
        if ($up['error']) {
            return $viewData('Upload foto gagal. Pastikan file gambar maksimal 5MB.');
        }

        $data = [
            'nama'         => $nama,
            'nip'          => $nip,
            'jabatan'      => $jabatan,
            'jadwal_kerja' => $jadwalKerja,
            'telepon'      => $telepon,
        ];
        if ($up['name'] !== null) {
            $data['foto'] = $up['name'];
        }

        try {
            DB::table('petugas_parkir')->where('id', $id)->update($data);
            AuditService::log('parkir', 'edit_petugas', 'petugas_parkir', $id, 'Nama: ' . $nama);
            return redirect('/parkir/info')->with('flash_success', 'Data petugas berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);
            return $viewData('Gagal memperbarui data.');
        }
    }

    /** hapus_petugas.php — hapus petugas parkir. */
    public function destroy(int $id)
    {
        try {
            DB::table('petugas_parkir')->where('id', $id)->delete();
            AuditService::log('parkir', 'hapus_petugas', 'petugas_parkir', $id);
        } catch (\Throwable $e) {
            report($e);
        }
        return redirect('/parkir/info')->with('flash_success', 'Data petugas berhasil dihapus.');
    }
}
