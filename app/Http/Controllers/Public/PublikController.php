<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Disposisi;
use App\Models\Kendaraan;
use App\Models\KendaraanKeluar;
use App\Models\KendaraanMasuk;
use App\Models\LaporanParkir;
use App\Models\MutasiKeluar;
use App\Models\MutasiMasuk;
use App\Models\NumpangujiKeluar;
use App\Models\NumpangujiMasuk;
use App\Models\Parkir;
use App\Models\Pegawai;
use App\Models\PegawaiPkb;
use App\Models\PelayananKantor;
use App\Models\Pelayananumum;
use App\Models\Pengelolaan;
use App\Models\Petugas;
use App\Models\PetugasParkir;
use App\Models\RiwayatAbsensi;
use App\Models\RubahBentuk;
use App\Models\RubahSifat;
use App\Models\Seksi;
use App\Models\Suratmenyurat;
use App\Models\Terminal;
use App\Models\TestimoniPegawai;
use App\Models\TestimoniPelayanan;
use App\Models\TestimoniSistem;
use App\Models\VideoCctv;
use Illuminate\Http\Request;

class PublikController extends Controller
{
    /** Tentang / About Us — port dari modules/publik/about.php */
    public function tentang()
    {
        return view('publik.tentang', [
            'total_pegawai'            => Pegawai::count(),
            'total_pelayanan'          => Pelayananumum::count(),
            'total_pelayanan_approved' => Pelayananumum::where('status', 'Approved')->count(),
            'jumlah_inventaris'        => Pengelolaan::count(),
            'testimoni_sistem'         => TestimoniSistem::all(),
        ]);
    }

    /** Direkori Pegawai — port dari modules/publik/trainers.php */
    public function pegawai()
    {
        return view('publik.pegawai', [
            'testimoni_pegawai' => TestimoniPegawai::all(),
        ]);
    }

    /** Services — port dari modules/publik/courses.php */
    public function courses()
    {
        return view('publik.courses', [
            'testimoni_pelayanan' => TestimoniPelayanan::all(),
        ]);
    }

    /** Pelayanan Kantor — port dari modules/publik/events.php */
    public function events()
    {
        return view('publik.events', [
            'pelayanan_kantor' => PelayananKantor::all(),
        ]);
    }

    /** Kontak & Aduan — port dari modules/publik/contact.php */
    public function kontak()
    {
        return view('publik.kontak');
    }

    /** Transparansi Data (Open Data) — port dari modules/publik/transparansi.php */
    public function transparansi()
    {
        $per_bidang = Pegawai::select('bidang')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('bidang')
            ->orderByDesc('total')
            ->get();

        $lokasi_parkir = Parkir::orderBy('lokasi')
            ->get(['lokasi', 'alamat', 'keterangan']);

        $avg_retribusi = (float) (KendaraanKeluar::avg('retribusi') ?? 0);

        $total_cctv = VideoCctv::count();

        $pkb = [
            'Mutasi'       => MutasiMasuk::count() + MutasiKeluar::count(),
            'Numpang Uji'  => NumpangujiMasuk::count() + NumpangujiKeluar::count(),
            'Rubah Bentuk' => RubahBentuk::count(),
            'Rubah Sifat'  => RubahSifat::count(),
            'Pegawai PKB'  => PegawaiPkb::count(),
        ];

        $total_pegawai = Pegawai::count();

        $stat_modul = [
            'Pegawai Dishub'      => $total_pegawai,
            'Bidang / Seksi'      => Bidang::count() + Seksi::count(),
            'Pelayanan Umum'      => Pelayananumum::count(),
            'Surat Menyurat'      => Suratmenyurat::count(),
            'Disposisi'           => Disposisi::count(),
            'Armada Terminal'     => KendaraanMasuk::count() + KendaraanKeluar::count(),
            'Terminal Aktif'      => Terminal::count(),
            'Petugas Terminal'    => Petugas::count(),
            'Kendaraan Parkir'    => Kendaraan::count(),
            'Lokasi Parkir Resmi' => Parkir::count(),
            'Petugas Parkir'      => PetugasParkir::count(),
            'Laporan Parkir'      => LaporanParkir::count(),
            'Live CCTV'           => $total_cctv,
            'Riwayat Absensi'     => RiwayatAbsensi::count(),
        ];

        return view('publik.transparansi', compact(
            'per_bidang',
            'lokasi_parkir',
            'avg_retribusi',
            'pkb',
            'stat_modul',
            'total_pegawai'
        ));
    }

    /** Endpoint AJAX jabatan pegawai — port dari modules/publik/get_jabatan.php */
    public function getJabatan(Request $request)
    {
        $nama = $request->input('pegawai');

        if (!$nama) {
            return response('Nama pegawai tidak ditemukan.', 422);
        }

        $jabatan = Pegawai::where('nama', $nama)->value('jabatan');

        if ($jabatan === null) {
            return response('Jabatan tidak ditemukan untuk pegawai ini.', 404);
        }

        return response($jabatan);
    }
}
