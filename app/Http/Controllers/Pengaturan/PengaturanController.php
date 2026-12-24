<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;

/**
 * setting.php — halaman Menu Pengaturan (indeks modul sistem).
 */
class PengaturanController extends Controller
{
    public function index()
    {
        $menuPengaturan = [
            ['testimoni-home',    'Testimoni Home',   'Testimoni yang tampil di halaman utama',      'bi-chat-square-quote', 'primary'],
            ['testimoni-sistem',  'Testimoni Sistem', 'Testimoni kepuasan pengguna sistem',         'bi-emoji-smile',       'success'],
            ['pelayanan',         'Menu Pelayanan',   'Kelola testimoni & harga layanan Dishub',    'bi-briefcase',         'info'],
            ['testimoni-pegawai', 'Testimoni Pegawai','Testimoni kinerja pegawai',                  'bi-person-badge',      'warning'],
            ['pelayanan-kantor',  'Waktu Pelayanan',  'Atur jam & hari pelayanan kantor',           'bi-clock-history',     'secondary'],
        ];

        return view('pengaturan.index', [
            'menuPengaturan' => $menuPengaturan,
            'activeMenu'     => 'sistem-menu',
        ]);
    }
}
