# SIM Dishub — Laravel (Hasil Migrasi)

Port arsitektur **SIM Dishub** dari PHP native ke **Laravel 13 + PHP 8.6** dengan pola MVC, memakai skema database `dishub_sim` yang sama (tanpa migrasi skema — model Eloquent memetakan tabel existing).

> Kode lama (PHP native) diarsip di `legacy/` — referensi port, bukan aplikasi aktif. Dokumentasi lamanya ada di `legacy/README.md` dan `legacy/docs/`.

## Stack

- Laravel 13.49, PHP 8.6 (Laragon), MySQL `dishub_sim`
- Session & cache driver `file` — tidak menyentuh tabel `sessions`/`cache`
- Blade templates, Bootstrap 5 + `assets/` (disalin ke `public/assets/`)

## Menjalankan

```sh
# PHP Laragon tidak ada di PATH — set dulu:
$env:PATH = "C:\laragon\bin\php\php-8.6-nts-Win32-vs18-x64;$env:PATH"

php artisan serve --port=8899
```

Login default: `admin` / `admin123` (tabel `admin`, bcrypt — kompatibel dengan hash lama).

## Struktur Modul

Route didefinisikan per modul di `routes/modules/*.php` (di-load otomatis oleh `routes/web.php`):

| File route | Modul | Cakupan |
|---|---|---|
| `publik.php` | Publik | home, tentang, pegawai, courses, events, kontak, transparansi, get_jabatan |
| `pkb.php` | PKB | pengajuan publik, cek-status, riwayat, dashboard antrean 6 layanan, cetak A4, CSV, pegawai |
| `terminal.php` | Terminal | armada masuk/keluar, petugas, terminal CRUD, info, laporan + cetak A4, pengaturan biaya, kontak, get_* AJAX |
| `parkir.php` | Parkir | lokasi/kendaraan/petugas CRUD, pembayaran retribusi, info, laporan + cetak A4, tarif |
| `lalin.php` | Lalin | CCTV/ATCS embed, live, layanan, kontak, tentang ATCS |
| `umum.php` | Tata Usaha | surat, disposisi, SPT/pengawasan, kepegawaian (pegawai/jabatan/seksi/bidang/SDM), inventaris & peminjaman, absensi, cetak A4, ekspor CSV |
| `pengaturan.php` | Pengaturan | menu layanan (testimoni/pelayanan), akun admin, audit log |
| `api.php` | API Flutter | 11 endpoint JSON (`/api/*`) — wajib `X-API-Key` / `?key=` |

## Hardening Keamanan

- **Anti-tracking**: `SecurityHeaders` middleware — CSP, `X-Frame-Options: SAMEORIGIN`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`; `X-Powered-By` nonaktif (`expose_php=Off`); `APP_DEBUG=false` + error page 403/404/500 tanpa stack trace.
- **Session/cookie**: `HttpOnly`, `SameSite=Lax`, regenerasi session saat login/logout.
- **Rate limit**: login 5x/60s (`RateLimiter`), form publik `throttle:10,1`.
- **RBAC**: middleware `auth` + `kepala` (`rules === 'Kepala'`); aksi hapus_admin khusus Kepala.
- **API**: `ApiKeyMiddleware` (`hash_equals` vs `DISHUB_API_KEY` di `.env`).
- **Output**: Blade `{{ }}` escaping; CSV export anti formula-injection (prefix `'` untuk `= + - @`).
- **Upload**: validasi mime + `getimagesize` + nama acak; file ANJAB/PDF disajikan lewat controller ber-auth dengan proteksi traversal (`basename` + `realpath`).
- **Audit**: `App\Services\AuditService` port `core/Audit.php` → tabel `audit_log`.

## Riwayat Perbaikan & Pembaruan Sistem (Changelog)

### 2026-12-24 — Menu Navigasi Spesifik per Modul Publik & Counter Beranda

- **`resources/views/layouts/public.blade.php`** — navbar kini mendukung `@section('module_nav')`: bila view mendefinisikannya, item menu diganti menu khusus modul (pola `@hasSection`/`@yield` di dalam `<ul>`); view tanpa section tetap memakai menu umum. Aturan Login Petugas hanya di `/` tetap berlaku — halaman turunan tidak menampilkan tombol Login berulang.
- **Menu modul publik (24 view)** — `@section('module_nav')` ditambahkan dengan status `active` via `request()->is()`:
  - **Parkir** (`parkir/{index,public-tampil-parkir,public-tampil-petugas,crud-daftar-kendaraan}`): Beranda, Lokasi Parkir, Daftar Parkir, Daftar Petugas, Daftar Kendaraan → `/parkir`, `/parkir/tampil-parkir`, `/parkir/tampil-petugas`, `/parkir/daftar-kendaraan` (semua route GET publik existing, data aktual `parkir`/`petugas_parkir`/`kendaraan`).
  - **Terminal** (`terminal/{index,tampil_terminal,tampil_kendaraan,tampil_petugas}`): Beranda, Daftar Terminal, Armada Masuk/Keluar, Petugas → `/terminal/tampil-*`.
  - **Lalin** (`lalin/{index,live,layanan,kontak,tentang_atcs}`): Beranda, Live CCTV, Layanan, Kontak & Pengaduan → `/lalin/live|layanan|kontak`.
  - **Umum** (`umum/{index,pelayanan,transparansi,tambah_pelayanan}`): Beranda, Pelayanan Masyarakat, Transparansi Data, Kontak → `/umum/*` + `/publik/kontak`.
  - **PKB** (`pkb/{index,about,courses,events,contact,pengajuan,cek-status}`): Beranda, Pengajuan, Cek Status → `/pkb`, `/pkb/pengajuan`, `/pkb/cek-status`.
- **`app/Http/Controllers/Public/HomeController.php`** — counter **Pelayanan** kini `Pelayananumum::count() + PelayananKantor::count()` (10 = 8 + 2); Pegawai (62), Selesai/Approved (4), Inventaris/`pengelolaan` (4) sudah membaca tabel aktual.
- **`resources/views/public/home.blade.php`** — teks fallback angka asli ditempatkan di dalam `<span class="purecounter">` sehingga statistik tampil benar bahkan tanpa JavaScript; animasi PureCounter tetap berjalan saat scroll.
- **Verifikasi**: 19 halaman menu modul semua HTTP 200 dengan nav modul yang benar dan tanpa tombol Login; `/` tetap menu umum + Login; `route:list` 234 route; `view:clear`+`config:clear` bersih.

### 2026-12-24 — Pemulihan & Penyelarasan Tampilan Halaman Publik Laravel

- **`resources/views/layouts/public.blade.php`** — tombol **Login Petugas** kini hanya tampil di halaman indeks `/` (aturan legacy `sim_is_root_index`); Dashboard Kerja/Logout tetap untuk user login. Footer dirapikan: heading "We Services"→"Layanan Kami", tautan "About us"/"Services"→Bahasa Indonesia, Services mengarah ke `/publik/courses`.
- **Alias route** (`routes/web.php`) — `/info/terminal`, `/info/parkir`, `/info/lalin` → redirect ke halaman modul; `/transparansi` → `/publik/transparansi`.
- **Nested `<main>` dihapus** di 11 view publik (layout sudah menyediakan `<main class="main">`): `terminal/{index,tampil_terminal,tampil_kendaraan,tampil_petugas}`, `pkb/{index,about,courses,events,contact,pengajuan,cek-status}` — HTML kini valid, tanpa padding dobel.
- **Terminal/Parkir/Lalin** — label hero "Get Started"→Bahasa Indonesia ("Lihat Terminal", "Tambah Kendaraan", dst.); bug URL `/parkir/kendaraan/tambah`→`/parkir/tambah-kendaraan`; counter statistik real (terminal 2/5/2, parkir 6/7/9, lalin CCTV 7); halaman `tampil_*` publik utuh dengan AJAX realtime.
- **PKB publik** — kelas hero `dark-background` dihapus (kelas tidak ada; overlay via `.hero:before`); teks Inggris→Indonesia (About→Tentang, placeholder form kontak, heading Why Us); harga `$` sisa template dihapus; testimoni placeholder Latin→Bahasa Indonesia; form pengajuan & modal riwayat cek-status diselaraskan.
- **Umum/Publik/Home** — link mati `href="#"` dipetakan ke modul nyata (layanan→`/parkir`/`/terminal`/`/pkb`, Read More→`/umum/transparansi`, Learn More→`/publik/tentang`); blok ikon media sosial kosong di `publik/pegawai` dihapus; breadcrumb "Home"→"Beranda"; form `tambah_pelayanan` diberi judul/breadcrumb + ringkasan error + CAPTCHA badge.
- **Aset** — gambar `trainers/trainer-*.jpg` (testimoni) disalin dari `legacy/modules/pkb/assets/img/trainers/` ke `public/assets/img/trainers/`; seluruh aset layout diverifikasi 200.
- **CSP** — `font-src` ditambah `data:` di `SecurityHeaders` (font bootstrap-icons embedded sebelumnya diblokir, console error hilang).
- **Verifikasi**: 33 halaman publik (/, /umum, /info/*, /transparansi, /terminal, /parkir, /lalin, /pkb/*, /publik/*, /umum/*, tampil_*) semua HTTP 200 dengan tepat satu `<main>`; `view:cache` kompilasi sukses; tidak ada gambar rusak/console error.

## Catatan Migrasi

- Model Eloquent tanpa `$fillable`/`$guarded` — controller memakai `forceFill()`/`DB::table()` (perilaku setara query lama).
- `key.php` lama (kunci hardcoded) sengaja tidak dimigrasi — digantikan `DISHUB_API_KEY` + middleware.
- Endpoint `get_*`/`read_*`/`tambah_*` API mempertahankan kontrak response legacy (scalar JSON, `{"error":...}` HTTP 200).
- Beberapa halaman cetak lama yang GET-driven kini POST/self-posting dengan `@csrf` + `@method('DELETE')`; link `?csrf_token=` lama tetap didukung di terminal/pkb.
- Upload runtime lama (`modules/umum/templates/`, foto petugas/parkir) disalin ke `storage/app/umum/templates` dan `public/assets/uploads/` + `public/assets/img/`.

## Verifikasi

```sh
php artisan route:list      # 231 route
php artisan view:cache      # kompilasi semua Blade
php artisan config:clear
php -l app/... routes/...   # lint
```

Smoke test live (login `admin`): dashboard, laporan+ cetak terminal/parkir (A4 landscape, blok ttd petugas+NIP), PKB dashboard/cetak/riwayat, umum admin (surat/disposisi/inventaris/absensi/cetak), pengaturan, lalin CCTV — semua HTTP 200.
