<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\KendaraanKeluar;
use App\Models\KendaraanMasuk;
use App\Models\TarifTerminal;
use App\Models\Terminal;
use App\Services\AuditService;
use App\Services\TerminalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Port dari modules/terminal/tambah_kendaraan.php, form_tambah_kendaraan_*.php,
 * edit_kendaraan_*.php, hapus_kendaraan_*.php — data armada masuk/keluar.
 */
class KendaraanController extends Controller
{
    /** tambah_kendaraan.php — halaman input cepat 2 tab (masuk/keluar) + POST simpan. */
    public function index(Request $request)
    {
        if ($request->isMethod('post')) {
            return $this->handleQuickStore($request);
        }

        $now = now();
        $stat = [
            'masuk'     => KendaraanMasuk::whereMonth('waktu_kedatangan', $now->month)
                ->whereYear('waktu_kedatangan', $now->year)->count(),
            'keluar'    => KendaraanKeluar::whereMonth('waktu_keberangkatan', $now->month)
                ->whereYear('waktu_keberangkatan', $now->year)->count(),
            'retribusi' => (float) KendaraanKeluar::whereMonth('waktu_keberangkatan', $now->month)
                ->whereYear('waktu_keberangkatan', $now->year)->sum('retribusi'),
        ];

        // 5 riwayat input terakhir hari ini (gabungan masuk & keluar)
        $riwayat = DB::select(
            "SELECT 'Masuk' AS jenis, waktu_kedatangan AS waktu, nomor_kendaraan, jenis_angkutan,
                    trayek, jumlah_penumpang_masuk AS penumpang, asal_terminal AS terminal
             FROM kendaraan_masuk WHERE DATE(waktu_kedatangan)=CURDATE()
             UNION ALL
             SELECT 'Keluar', waktu_keberangkatan, nomor_kendaraan, jenis_angkutan,
                    trayek, jumlah_penumpang_keluar, tujuan_terminal
             FROM kendaraan_keluar WHERE DATE(waktu_keberangkatan)=CURDATE()
             ORDER BY waktu DESC LIMIT 5"
        );

        return view('terminal.kendaraan.tambah', [
            'tab_aktif'  => $request->query('tab') === 'keluar' ? 'keluar' : 'masuk',
            'stat'       => $stat,
            'riwayat'    => $riwayat,
            'returnUrl'  => $this->returnUrl($request, '/terminal/info-terminal'),
            // data untuk partial form
            'tarif_masuk'   => $this->tarifMap('tarif_masuk'),
            'tarif_keluar'  => $this->tarifMap('tarif_keluar'),
            'terminal_lokasi' => Terminal::orderBy('lokasi')->pluck('lokasi')->all(),
            'nomor_masuk'   => $this->nomorMasukDenganJenis(),
            'last_terminal' => session('last_terminal', ''),
            'last_asal'     => session('last_asal', ''),
            'id_suffix'     => '',
        ]);
    }

    private function handleQuickStore(Request $request)
    {
        $mode = (string) $request->input('armada_mode', '');
        $res  = $mode === 'keluar'
            ? TerminalService::simpanKeluar($request->all())
            : TerminalService::simpanMasuk($request->all());

        $tab = $mode === 'keluar' ? 'keluar' : 'masuk';

        if (!$res['ok']) {
            session()->flash('flash_error', $res['err']);

            return redirect('/terminal/tambah-kendaraan?tab=' . $tab);
        }

        if (!empty($res['asal'])) {
            session([$mode === 'keluar' ? 'last_asal' : 'last_terminal' => $res['asal']]);
        }
        session()->flash('flash_success', 'Kendaraan ' . $res['nomor'] . ' berhasil dicatat. Silakan lanjut input berikutnya.');

        return redirect('/terminal/tambah-kendaraan?tab=' . $tab . '&ok=1');
    }

    /** form_tambah_kendaraan_masuk.php — GET+POST self-posting. */
    public function formMasuk(Request $request)
    {
        if ($request->isMethod('post')) {
            $res = TerminalService::simpanMasuk($request->all());

            if (!$res['ok']) {
                session()->flash('flash_error', $res['err']);

                return redirect('/terminal/form-tambah-kendaraan-masuk');
            }

            if (!empty($res['asal'])) {
                session(['last_terminal' => $res['asal']]);
            }
            session()->flash('flash_success', 'Kendaraan ' . $res['nomor'] . ' berhasil dicatat. Silakan lanjut input berikutnya.');

            if ($request->boolean('lihat_data')) {
                return redirect('/terminal/info-terminal?pesan=simpan_sukses');
            }

            return redirect('/terminal/form-tambah-kendaraan-masuk?ok=1');
        }

        return view('terminal.kendaraan.form', [
            'mode'      => 'masuk',
            'returnUrl' => $this->returnUrl($request, '/terminal/info-terminal'),
            'tarif_masuk'    => $this->tarifMap('tarif_masuk'),
            'terminal_lokasi' => Terminal::orderBy('lokasi')->pluck('lokasi')->all(),
            'last_terminal' => session('last_terminal', ''),
            'last_asal'     => session('last_asal', ''),
        ]);
    }

    /** form_tambah_kendaraan_keluar.php — GET+POST self-posting. */
    public function formKeluar(Request $request)
    {
        if ($request->isMethod('post')) {
            $res = TerminalService::simpanKeluar($request->all());

            if (!$res['ok']) {
                session()->flash('flash_error', $res['err']);

                return redirect('/terminal/form-tambah-kendaraan-keluar');
            }

            if (!empty($res['asal'])) {
                session(['last_asal' => $res['asal']]);
            }
            session()->flash('flash_success', 'Kendaraan ' . $res['nomor'] . ' berhasil dicatat. Silakan lanjut input berikutnya.');

            if ($request->boolean('lihat_data')) {
                return redirect('/terminal/info-terminal?pesan=simpan_sukses');
            }

            return redirect('/terminal/form-tambah-kendaraan-keluar?ok=1');
        }

        return view('terminal.kendaraan.form', [
            'mode'      => 'keluar',
            'returnUrl' => $this->returnUrl($request, '/terminal/info-terminal'),
            'tarif_keluar'  => $this->tarifMap('tarif_keluar'),
            'terminal_lokasi' => Terminal::orderBy('lokasi')->pluck('lokasi')->all(),
            'nomor_masuk' => $this->nomorMasukDenganJenis(),
            'last_asal'   => session('last_asal', ''),
        ]);
    }

    /** edit_kendaraan_masuk.php — GET+POST self-posting. */
    public function editMasuk(Request $request)
    {
        $id  = (int) $request->input('id', $request->query('id', 0));
        $row = $id ? KendaraanMasuk::find($id) : null;
        if (!$row) {
            return redirect('/terminal/info-terminal');
        }

        if ($request->isMethod('post')) {
            return $this->handleEditMasuk($request, $row);
        }

        return view('terminal.kendaraan.edit_masuk', [
            'row'       => $row,
            'returnUrl' => $this->returnUrl($request, '/terminal/info-terminal'),
            'jenis_list' => $this->jenisList($row->jenis_angkutan),
            'lokasi_list' => $this->lokasiList($row->asal_terminal),
        ]);
    }

    private function handleEditMasuk(Request $request, KendaraanMasuk $row)
    {
        $nomor     = TerminalService::cleanVehicleCode($request->input('nomor_kendaraan', ''));
        $jenis     = ($j = TerminalService::upper($request->input('jenis_angkutan', ''))) === '' ? null : $j;
        $trayek    = TerminalService::upper($request->input('trayek', ''));
        $waktu     = TerminalService::dt($request->input('waktu_kedatangan', ''));
        $penumpang = filter_var($request->input('jumlah_penumpang_masuk'), FILTER_VALIDATE_INT);
        $asal      = TerminalService::upper($request->input('asal_terminal', ''));

        if ($nomor === '' || $trayek === '' || !$waktu || $penumpang === null || $penumpang < 0 || $asal === '') {
            session()->flash('flash_error', 'Data form tidak lengkap atau tidak valid.');

            return redirect('/terminal/edit-kendaraan-masuk?id=' . $row->id);
        }

        $ok = DB::table('kendaraan_masuk')->where('id', $row->id)->update([
            'nomor_kendaraan'        => $nomor,
            'jenis_angkutan'         => $jenis,
            'trayek'                 => $trayek,
            'waktu_kedatangan'       => $waktu,
            'jumlah_penumpang_masuk' => $penumpang,
            'asal_terminal'          => $asal,
        ]) !== false;

        if (!$ok) {
            report(new \RuntimeException('edit_kendaraan_masuk gagal update id=' . $row->id));
            session()->flash('flash_error', 'Gagal menyimpan perubahan.');

            return redirect('/terminal/edit-kendaraan-masuk?id=' . $row->id);
        }

        AuditService::log('terminal', 'edit', 'kendaraan_masuk', (int) $row->id, "Kendaraan {$nomor}");
        session()->flash('flash_success', 'Data armada masuk berhasil diperbarui.');

        return redirect('/terminal/info-terminal?pesan=edit_sukses');
    }

    /** edit_kendaraan_keluar.php — GET+POST self-posting. */
    public function editKeluar(Request $request)
    {
        $id  = (int) $request->input('id', $request->query('id', 0));
        $row = $id ? KendaraanKeluar::find($id) : null;
        if (!$row) {
            return redirect('/terminal/info-terminal');
        }

        if ($request->isMethod('post')) {
            return $this->handleEditKeluar($request, $row);
        }

        return view('terminal.kendaraan.edit_keluar', [
            'row'        => $row,
            'returnUrl'  => $this->returnUrl($request, '/terminal/info-terminal'),
            'jenis_list' => $this->jenisList($row->jenis_angkutan),
            'lokasi_list' => $this->lokasiList($row->asal_terminal),
            'tujuan_list' => $this->lokasiList($row->tujuan_terminal),
        ]);
    }

    private function handleEditKeluar(Request $request, KendaraanKeluar $row)
    {
        $nomor     = TerminalService::cleanVehicleCode($request->input('nomor_kendaraan', ''));
        $jenis     = ($j = TerminalService::upper($request->input('jenis_angkutan', ''))) === '' ? null : $j;
        $trayek    = TerminalService::upper($request->input('trayek', ''));
        $berangkat = TerminalService::dt($request->input('waktu_keberangkatan', ''));
        $pk        = filter_var($request->input('jumlah_penumpang_keluar'), FILTER_VALIDATE_INT);
        $tujuan    = TerminalService::upper($request->input('tujuan_terminal', ''));
        $asal      = TerminalService::upper($request->input('asal_terminal', ''));
        $retribusi = filter_var($request->input('retribusi'), FILTER_VALIDATE_FLOAT);
        $kedatangan = TerminalService::dt($request->input('waktu_kedatangan', ''));
        $pmRaw     = $request->input('jumlah_penumpang_masuk', '');
        $pm        = $pmRaw === '' ? null : filter_var($pmRaw, FILTER_VALIDATE_INT);

        if ($nomor === '' || $trayek === '' || !$berangkat || $pk === null || $pk < 0
            || $tujuan === '' || $asal === '' || $retribusi === null || $retribusi < 0) {
            session()->flash('flash_error', 'Data form tidak lengkap atau tidak valid.');

            return redirect('/terminal/edit-kendaraan-keluar?id=' . $row->id);
        }

        $ok = DB::table('kendaraan_keluar')->where('id', $row->id)->update([
            'nomor_kendaraan'         => $nomor,
            'jenis_angkutan'          => $jenis,
            'trayek'                  => $trayek,
            'waktu_keberangkatan'     => $berangkat,
            'jumlah_penumpang_keluar' => $pk,
            'tujuan_terminal'         => $tujuan,
            'asal_terminal'           => $asal,
            'retribusi'               => $retribusi,
            'waktu_kedatangan'        => $kedatangan,
            'jumlah_penumpang_masuk'  => $pm,
        ]) !== false;

        if (!$ok) {
            report(new \RuntimeException('edit_kendaraan_keluar gagal update id=' . $row->id));
            session()->flash('flash_error', 'Gagal menyimpan perubahan.');

            return redirect('/terminal/edit-kendaraan-keluar?id=' . $row->id);
        }

        AuditService::log('terminal', 'edit', 'kendaraan_keluar', (int) $row->id, "Kendaraan {$nomor}");
        session()->flash('flash_success', 'Data armada keluar berhasil diperbarui.');

        return redirect('/terminal/info-terminal?pesan=edit_sukses');
    }

    /** hapus_kendaraan_masuk.php — DELETE atau GET + ?csrf_token=. */
    public function hapusMasuk(Request $request)
    {
        if ($request->isMethod('get') && !$this->csrfQueryValid($request)) {
            abort(419);
        }
        $id = (int) $request->input('id', $request->query('id', 0));
        if ($id <= 0) {
            return redirect('/terminal/info-terminal');
        }
        $row = KendaraanMasuk::find($id);
        $ok  = $row ? DB::table('kendaraan_masuk')->where('id', $id)->delete() > 0 : false;
        if ($ok) {
            AuditService::log('terminal', 'hapus', 'kendaraan_masuk', $id, 'Nomor: ' . ($row->nomor_kendaraan ?? '-'));
        }

        return redirect('/terminal/info-terminal?pesan=' . ($ok ? 'hapus_sukses' : 'hapus_gagal'));
    }

    /** hapus_kendaraan_keluar.php — DELETE atau GET + ?csrf_token=. */
    public function hapusKeluar(Request $request)
    {
        if ($request->isMethod('get') && !$this->csrfQueryValid($request)) {
            abort(419);
        }
        $id = (int) $request->input('id', $request->query('id', 0));
        if ($id <= 0) {
            return redirect('/terminal/info-terminal');
        }
        $row = KendaraanKeluar::find($id);
        $ok  = $row ? DB::table('kendaraan_keluar')->where('id', $id)->delete() > 0 : false;
        if ($ok) {
            AuditService::log('terminal', 'hapus', 'kendaraan_keluar', $id, 'Nomor: ' . ($row->nomor_kendaraan ?? '-'));
        }

        return redirect('/terminal/info-terminal?pesan=' . ($ok ? 'hapus_sukses' : 'hapus_gagal'));
    }

    // ── Helper data untuk view ────────────────────────────

    private function tarifMap(string $kolom): array
    {
        return TarifTerminal::orderBy('jenis_kendaraan')->pluck($kolom, 'jenis_kendaraan')
            ->map(fn ($v) => (int) $v)->all();
    }

    /**
     * Opsi nomor kendaraan dari kendaraan_masuk (unik, terbaru) beserta
     * jenis angkutan terakhir per nomor — untuk select di form keluar.
     */
    private function nomorMasukDenganJenis(): array
    {
        // Info terbaru per nopol: jenis angkutan, trayek, asal terminal (untuk dropdown + pencarian)
        $infoPerNopol = [];
        foreach (KendaraanMasuk::orderByDesc('waktu_kedatangan')
            ->get(['nomor_kendaraan', 'jenis_angkutan', 'trayek', 'asal_terminal']) as $r) {
            $nk = $r->nomor_kendaraan;
            if (!isset($infoPerNopol[$nk])) {
                $infoPerNopol[$nk] = [
                    'jenis'  => trim((string) $r->jenis_angkutan),
                    'trayek' => trim((string) $r->trayek),
                    'asal'   => trim((string) $r->asal_terminal),
                ];
            } elseif (($infoPerNopol[$nk]['jenis'] ?? '') === '' && trim((string) $r->jenis_angkutan) !== '') {
                $infoPerNopol[$nk]['jenis'] = trim((string) $r->jenis_angkutan);
            }
        }
        foreach (KendaraanKeluar::orderByDesc('waktu_keberangkatan')->get(['nomor_kendaraan', 'jenis_angkutan']) as $r) {
            $nk = $r->nomor_kendaraan;
            if (!isset($infoPerNopol[$nk])) {
                $infoPerNopol[$nk] = ['jenis' => trim((string) $r->jenis_angkutan), 'trayek' => '', 'asal' => ''];
            } elseif (($infoPerNopol[$nk]['jenis'] ?? '') === '' && trim((string) $r->jenis_angkutan) !== '') {
                $infoPerNopol[$nk]['jenis'] = trim((string) $r->jenis_angkutan);
            }
        }

        $list  = [];
        $seen  = [];
        foreach (KendaraanMasuk::orderByDesc('waktu_kedatangan')->pluck('nomor_kendaraan') as $nk) {
            if (isset($seen[$nk])) {
                continue;
            }
            $seen[$nk] = true;
            $info = $infoPerNopol[$nk] ?? ['jenis' => '', 'trayek' => '', 'asal' => ''];
            $list[] = [
                'nomor' => $nk,
                'jenis' => $info['jenis'],
                'cari'  => trim(implode(' ', array_filter([$nk, $info['jenis'], $info['trayek'], $info['asal']]))),
            ];
        }

        return $list;
    }

    private function jenisList(?string $current): array
    {
        $list = TarifTerminal::orderBy('jenis_kendaraan')->pluck('jenis_kendaraan')->all();
        if ($current !== null && trim((string) $current) !== '' && !in_array($current, $list, true)) {
            $list[] = $current;
        }
        sort($list);

        return $list;
    }

    private function lokasiList(?string ...$extra): array
    {
        $list = Terminal::orderBy('lokasi')->pluck('lokasi')->all();
        foreach ($extra as $e) {
            if ($e !== null && trim((string) $e) !== '' && !in_array($e, $list, true)) {
                $list[] = $e;
            }
        }
        sort($list);

        return $list;
    }

    private function csrfQueryValid(Request $request): bool
    {
        return hash_equals((string) csrf_token(), (string) $request->query('csrf_token', ''));
    }

    private function returnUrl(Request $request, string $fallback): string
    {
        $candidate = $request->query('return') ?? $request->input('return') ?? $request->headers->get('referer', '');

        return TerminalService::safeReturnUrl($candidate, $fallback);
    }
}
