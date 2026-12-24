<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

/**
 * index.php — Dashboard Tata Usaha (Command Center).
 */
class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pelayanan_pending' => DB::table('pelayananumum')->where('status', 'Pending')->count(),
            'disposisi_pending' => DB::table('disposisi')->where('status', 'Pending')->count(),
            'pinjaman_aktif'    => DB::table('pinjaman')->where('status', 'Belum Dikembalikan')->count(),
            'pegawai'           => DB::table('pegawai')->count(),
            'inventaris'        => DB::table('pengelolaan')->count(),
            'surat'             => DB::table('suratmenyurat')->count(),
        ];

        $cards = [
            ['label' => 'Pelayanan Pending',  'value' => $stats['pelayanan_pending'], 'icon' => 'bi-clipboard-list',   'url' => '/umum/admin/pelayanan',       'color' => 'warning'],
            ['label' => 'Disposisi Pending',  'value' => $stats['disposisi_pending'], 'icon' => 'bi-diagram-3',        'url' => '/umum/admin/disposisi',       'color' => 'info'],
            ['label' => 'Peminjaman Aktif',   'value' => $stats['pinjaman_aktif'],    'icon' => 'bi-arrow-left-right', 'url' => '/umum/admin/pinjaman',        'color' => 'danger'],
            ['label' => 'Pegawai',            'value' => $stats['pegawai'],           'icon' => 'bi-people',           'url' => '/umum/admin/pegawai',         'color' => 'primary'],
            ['label' => 'Item Inventaris',    'value' => $stats['inventaris'],        'icon' => 'bi-boxes',            'url' => '/umum/admin/pengelolaan',     'color' => 'success'],
            ['label' => 'Surat Menyurat',     'value' => $stats['surat'],             'icon' => 'bi-envelope',         'url' => '/umum/admin/surat-menyurat',  'color' => 'secondary'],
        ];

        $menus = [
            ['Pelayanan Masyarakat', 'Verifikasi & tindak lanjut pengajuan layanan publik.', 'bi-clipboard-check', '/umum/admin/pelayanan'],
            ['Disposisi & Surat',     'Buat, setujui, atau tindak lanjuti disposisi surat.', 'bi-send-check',      '/umum/admin/disposisi'],
            ['Surat Menyurat',        'Kelola surat masuk/keluar & korespondensi dinas.',     'bi-envelope-open',   '/umum/admin/surat-menyurat'],
            ['SPT / Pengawasan',      'Surat Perintah Tugas & pengawasan pegawai.',          'bi-person-badge',    '/umum/admin/pengawasan'],
            ['Kepegawaian',           'Data pegawai, jabatan, seksi, bidang & lembar absen.', 'bi-people',          '/umum/admin/pegawai'],
            ['Inventaris',            'Data barang, kondisi aset & peminjaman.',              'bi-boxes',           '/umum/admin/pengelolaan'],
            ['Laporan',               'Rekapitulasi & laporan kepegawaian/inventaris.',       'bi-bar-chart-line',  '/umum/admin/laporan'],
        ];

        return view('umum.admin.dashboard', [
            'stats_cards' => $cards,
            'menus'       => $menus,
            'activeMenu'  => 'tu',
        ]);
    }
}
