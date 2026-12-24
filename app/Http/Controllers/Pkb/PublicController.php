<?php

namespace App\Http\Controllers\Pkb;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Services\AuditService;
use App\Services\PkbService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Halaman publik modul PKB — port dari modules/pkb/
 * index.php, about.php, contact.php, courses.php, events.php,
 * cek_status.php, pengajuan.php, riwayat.php.
 */
class PublicController extends Controller
{
    /** index.php — landing PKB dengan statistik. */
    public function index()
    {
        return view('pkb.index', [
            'total_pegawai'      => PkbService::count('pegawai_pkb'),
            'total_mutasi'       => PkbService::count('mutasi_masuk') + PkbService::count('mutasi_keluar'),
            'total_numpanguji'   => PkbService::count('numpanguji_masuk') + PkbService::count('numpanguji_keluar'),
            'total_rubah_bentuk' => PkbService::count('rubah_bentuk'),
            'total_rubah_sifat'  => PkbService::count('rubah_sifat'),
            // "Tidak Aktif" = kendaraan yang sudah keluar (status Keluar)
            'total_tidak_aktif'  => Kendaraan::where('status', 'Keluar')->count(),
        ]);
    }

    public function about()
    {
        return view('pkb.about');
    }

    public function contact()
    {
        return view('pkb.contact');
    }

    /**
     * Handler form kontak — padanan modules/forms/contact.php.
     * Form PKB lama mengarah ke forms/contact.php (mail());
     * di Laravel diarahkan ke POST /pkb/contact.
     */
    public function contactSubmit(Request $request)
    {
        $name    = trim((string) $request->input('name', ''));
        $email   = trim((string) $request->input('email', ''));
        $subject = trim((string) $request->input('subject', ''));
        $message = trim((string) $request->input('message', ''));

        if ($name === '' || $subject === '' || $message === '') {
            return response('Semua field harus diisi.', 422);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response('Alamat email tidak valid.', 422);
        }

        // Strip CRLF agar tidak bisa injeksi header
        $clean = fn ($s) => str_replace(["\r", "\n"], ' ', (string) $s);
        $mailMessage = "From: " . $clean($name) . "\n"
            . "Email: " . $clean($email) . "\n"
            . "Message:\n" . $message;

        $mailSent = @mail('dishubfakfak@mailnesia.com', $clean($subject), $mailMessage);

        return response($mailSent ? 'Email berhasil dikirim!' : 'Gagal mengirim email. Silakan coba lagi.');
    }

    public function courses()
    {
        return view('pkb.courses');
    }

    public function events()
    {
        return view('pkb.events');
    }

    /**
     * cek_status.php — publik, lacak pengajuan via Nomor Uji
     * atau Nomor Kendaraan (pencarian lintas 6 tabel PKB).
     */
    public function cekStatus(Request $request)
    {
        $keyword = trim((string) ($request->input('q') ?? ''));
        $hasil   = [];
        $searched = false;

        if ($keyword !== '') {
            $searched = true;
            $like = '%' . mb_strtoupper($keyword, 'UTF-8') . '%';
            foreach (PkbService::LAYANAN as $tabel => $label) {
                $rows = DB::table($tabel)
                    ->select('id', DB::raw("'{$tabel}' AS layanan_key"), 'nomor_kendaraan', 'nomor_uji',
                        'nama_pemilik', 'nomor_surat', 'created_at',
                        'status_verifikasi', 'alasan_status', 'ditandatangani', 'penandatangan', 'verified_by')
                    ->whereRaw('UPPER(nomor_uji) LIKE ?', [$like])
                    ->orWhereRaw('UPPER(nomor_kendaraan) LIKE ?', [$like])
                    ->orderByDesc('created_at')
                    ->limit(20)
                    ->get();
                foreach ($rows as $row) {
                    $r = (array) $row;
                    $r['layanan'] = $label;
                    $hasil[] = $r;
                }
            }
            usort($hasil, fn ($a, $b) => strcmp((string) $b['created_at'], (string) $a['created_at']));
        }

        return view('pkb.cek-status', [
            'keyword'  => $keyword,
            'hasil'    => $hasil,
            'searched' => $searched,
        ]);
    }

    /**
     * pengajuan.php — wizard 3 langkah, publik.
     * POST: validasi + insert ke tabel layanan terpilih.
     */
    public function pengajuan(Request $request)
    {
        $errors  = [];
        $success = null;
        $input   = $request->old() ?: $request->input();

        if ($request->isMethod('post')) {
            $layanan = (string) $request->input('layanan', '');
            if (!isset(PkbService::LAYANAN_DETAIL[$layanan])) {
                $errors[] = 'Jenis layanan tidak valid.';
            } else {
                $cfg = PkbService::LAYANAN_DETAIL[$layanan];
                $tabel = $layanan;

                // Validasi field wajib
                $wajib = ['nomor_kendaraan', 'nomor_uji', 'nama_pemilik'];
                $wajib[] = $cfg['butuh_tujuan'] ? 'tujuan' : 'keterangan';
                foreach ($wajib as $f) {
                    if (trim((string) $request->input($f, '')) === '') {
                        $errors[] = 'Field ' . $f . ' wajib diisi.';
                    }
                }

                $nomorKendaraan = '';
                $nomorUji = '';
                if (!$errors) {
                    $nomorKendaraan = PkbService::cleanVehicleCode($request->input('nomor_kendaraan'));
                    $nomorUji       = PkbService::cleanVehicleCode($request->input('nomor_uji'));

                    // Aturan 1 permohonan per nomor uji dalam 3 bulan (kecuali reject)
                    $dup = PkbService::cariAntiDuplikat($nomorUji);
                    if ($dup !== null) {
                        $tgl = \Carbon\Carbon::parse($dup['created_at'])->format('d-m-Y');
                        $errors[] = "Nomor uji {$nomorUji} sudah memiliki permohonan {$dup['layanan']} berstatus "
                            . strtoupper($dup['status_verifikasi']) . " pada {$tgl}. Pengajuan baru hanya dapat dilakukan setelah 3 bulan, kecuali permohonan sebelumnya berstatus REJECT.";
                    }
                }

                if (!$errors) {
                    $namaPemilik = trim((string) $request->input('nama_pemilik'));
                    $nomorSurat  = trim((string) $request->input('nomor_surat', '')) ?: '-';
                    $linkGdrive  = trim((string) $request->input('link_file_gdrive', '')) ?: '-';

                    $data = [
                        'nomor_kendaraan' => $nomorKendaraan,
                        'nomor_uji'       => $nomorUji,
                        'nama_pemilik'    => $namaPemilik,
                        'nomor_surat'     => $nomorSurat,
                        'link_file_gdrive' => $linkGdrive,
                    ];
                    if (in_array($layanan, ['mutasi_masuk', 'mutasi_keluar', 'numpanguji_masuk', 'numpanguji_keluar'], true)) {
                        $data['tujuan'] = trim((string) $request->input('tujuan'));
                    } else {
                        $data[$cfg['kolom']] = trim((string) $request->input('keterangan'));
                    }

                    try {
                        $id = DB::table($tabel)->insertGetId($data);
                        AuditService::log('pkb', 'input', $tabel, $id,
                            "Pengajuan {$cfg['label']} — nomor uji {$nomorUji}, kendaraan {$nomorKendaraan}");
                        $success = [
                            'layanan'         => $cfg['label'],
                            'nomor_uji'       => $nomorUji,
                            'nomor_kendaraan' => $nomorKendaraan,
                            'waktu'           => now()->format('d-m-Y H:i'),
                        ];
                    } catch (\Throwable $e) {
                        report($e);
                        $errors[] = 'Gagal menyimpan pengajuan. Silakan coba lagi atau hubungi petugas.';
                    }
                }
            }
        }

        return view('pkb.pengajuan', [
            'errors'  => $errors,
            'success' => $success,
            'input'   => $input,
        ]);
    }

    /**
     * riwayat.php — fragmen HTML riwayat nomor uji (publik,
     * data sama dengan cek_status). Akses:
     *   ?layanan=<key>&id=<id>  atau  ?nomor_uji=<nilai>
     */
    public function riwayat(Request $request)
    {
        $layanan   = (string) $request->query('layanan', '');
        $id        = (int) $request->query('id', 0);
        $nomorUji  = trim((string) $request->query('nomor_uji', ''));

        // Resolve nomor_uji dari baris tertentu bila diminta via layanan+id
        if ($nomorUji === '' && isset(PkbService::LAYANAN[$layanan]) && $id > 0) {
            $row = DB::table($layanan)->where('id', $id)->value('nomor_uji');
            if ($row !== null) {
                $nomorUji = (string) $row;
            }
        }

        $nomorUji = PkbService::cleanVehicleCode($nomorUji);
        $riwayat  = $nomorUji !== '' ? PkbService::riwayatNomorUji($nomorUji) : [];
        $blokir   = $nomorUji !== '' ? PkbService::cariAntiDuplikat($nomorUji) : null;

        return view('pkb.riwayat', [
            'nomor_uji' => $nomorUji,
            'riwayat'   => $riwayat,
            'blokir'    => $blokir,
        ]);
    }
}
