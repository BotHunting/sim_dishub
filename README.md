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

### 2026-12-24 — Penyatuan Input Cari & Dropdown Kendaraan menjadi Combobox (Terminal & Parkir)

- **`public/assets/vendor/tom-select/`** (baru, self-hosted v2.3.1) — `tom-select.complete.min.js` + `tom-select.bootstrap5.min.css` (tema Bootstrap 5, tanpa jQuery, tanpa CDN runtime → tetap patuh CSP `script-src 'self'`).
- **`resources/views/layouts/admin.blade.php`** — memuat CSS Tom Select di `<head>` dan JS sebelum `searchable-select.js`.
- **`public/assets/js/searchable-select.js`** — ditulis ulang: auto-init `new TomSelect()` pada `select[data-searchable]` dengan `create:false`, `allowEmptyOption`, `maxOptions:1000`, plugin **`clear_button`** (tombol silang reset), placeholder dari opsi kosong, `no_results` Bahasa Indonesia, dan **custom `score`** yang mencari ke `text` + `value` + peta `data-cari` per option (case-insensitive, normalisasi spasi). Input `<input>` pencarian terpisah yang sebelumnya disisipkan JS **dihapus** — kini 1 kolom combobox.
- **`terminal/partials/form_keluar.blade.php`** & **`parkir/crud-pembayaran.blade.php`** — tidak perlu diubah lagi; atribut `data-searchable`/`data-cari` yang sama kini diproses Tom Select.
- **Auto-fill terjaga**: Tom Select memicu event `change` native pada `<select>` asli → handler existing (XHR `get-trayek`, `get-asal-terminal`, dll. di terminal; pengisian `waktu_masuk`/`lokasi`/tarif di parkir) tetap berjalan.
- **Verifikasi browser**: `/terminal/armada` — ketik `kokas` di combobox → 3 opsi (W1932E, PB9999F, PB8524F), `setValue('W1932E')` → `trayek=E`, `asal_terminal=TERMINAL KOKAS` terisi; `/parkir/pembayaran` — ketik `mobil` → W3894T, tombol clear tampil, pilih kendaraan → `waktu_masuk`+`lokasi_parkir` terisi. `view:clear` bersih; ketiga aset 200.

### 2026-12-24 — Pencarian Keyword pada Dropdown "Pilih Kendaraan" (Terminal & Parkir)

- **`public/assets/js/searchable-select.js`** (baru) — enhancement vanilla JS tanpa dependensi: auto-init pada `select[data-searchable]`, menyisipkan input `type=search` di atas select, memfilter `<option>` real-time (case-insensitive, normalisasi spasi, cocok ke `data-cari` option atau `textContent`). Opsi placeholder (`value=""`) selalu tampil.
- **`resources/views/layouts/admin.blade.php`** — memuat `searchable-select.js` sebelum `@stack('scripts')` (berlaku untuk semua halaman admin).
- **Terminal** — `terminal/partials/form_keluar.blade.php`: select `nomor_kendaraan` diberi `data-searchable` + placeholder "Cari nomor / trayek / asal terminal..."; tiap option membawa `data-cari` (gabungan nomor + jenis + trayek + asal). `app/Http/Controllers/Terminal/KendaraanController.php::nomorMasukDenganJenis()` kini menyertakan `trayek` & `asal_terminal` terbaru per nopol (dari `kendaraan_masuk`, fallback `jenis` dari `kendaraan_keluar`) sehingga pencarian menjangkau trayek & asal terminal, bukan hanya plat nomor. Berlaku di `/terminal/armada` & `/terminal/tambah-kendaraan` (partial dipakai `kendaraan/form` + `tambah`).
- **Parkir** — `parkir/crud-pembayaran.blade.php`: select `#kendaraan` (form pembayaran/retribusi) diberi `data-searchable` + `data-cari` = nomor + jenis + lokasi parkir. Audit select lain di modul parkir: tidak ada picker kendaraan lain (tambah-kendaraan pakai input teks).
- **Verifikasi browser**: `/terminal/armada` — ketik `kokas` → 3 kendaraan (cocok `asal_terminal`), `w12` → W1255L, spasi/kase diabaikan; auto-fill AJAX (`trayek`, `asal_terminal`, `waktu_kedatangan`, `jenis_angkutan`) tetap jalan normal. `/parkir/pembayaran` — ketik `motor` → 3 dari 4 kendaraan tersaring. `php -l` controller 0 error; `view:clear` bersih.

### 2026-12-24 — Hapus Fitur Absensi, Sisakan Lembar Absen Khusus Cetak

- **Konteks**: pencatatan absensi diambil alih kepegawaian/BKD; fitur **Lembar Absen** dipertahankan hanya untuk cetak cadangan bila aplikasi BKD error. Tabel `riwayat_absensi` **tidak** di-drop — data historis aman.
- **Route dihapus** (`routes/modules/umum.php`): `GET/POST /umum/admin/absensi` (input+hapus), `/umum/admin/laporan-absensi`, `/umum/admin/cetak-laporan-absensi`.
- **Route dipertahankan**: `/umum/admin/absensi-form` (form lembar absen) dan `/umum/admin/cetak-absensi` (cetak A4 daftar hadir, POST-driven).
- **`app/Http/Controllers/Umum/Admin/AbsensiController.php`** — dirampingkan: method `absensi()`, `laporanAbsensi()`, `cetakLaporanAbsensi()`, helper `acakWaktuPagi/Sore`, dan import `RiwayatAbsensi`/`AuditService`/`Validator` dihapus; tersisa `absensiForm()` + `cetakAbsensi()` (query `pegawai` + urutan seksi untuk cetak).
- **View dihapus**: `umum/admin/{absensi,laporan_absensi,cetak_laporan_absensi}.blade.php`.
- **`umum/admin/pegawai.blade.php`** — tombol **Absensi** dihapus; tombol **Lembar Absen** diganti label **"Lembar Absen (Cetak)"**.
- **`umum/admin/laporan.blade.php`** — tombol/link **Absensi** ke `laporan-absensi` dihapus.
- **`umum/admin/absensi_form.blade.php`** — judul → "Lembar Absen (Cetak)"; kedua link Kembali kini ke `/umum/admin/pegawai` (tujuan lama sudah tidak ada).
- **`DashboardController`** — teks kartu Kepegawaian "…& absensi" → "…& lembar absen".
- **Catatan**: `PublikController` (transparansi) tetap menampilkan count `riwayat_absensi` sebagai data statistik publik — bukan tautan ke fitur absensi.
- **Verifikasi**: `php -l` 0 error; `route:list` hanya menyisakan `absensi-form` + `cetak-absensi`; live test login admin → `/umum/admin/absensi-form` 200, `/umum/admin/absensi` & `/laporan-absensi` 404, `/pegawai` 200 dengan tombol "Lembar Absen (Cetak)".

### 2026-12-24 — Fix Undefined Variable `$isStaff` di `umum/admin/pelayanan`

- **Akar masalah**: `resources/views/umum/admin/pelayanan.blade.php` memakai `@if (! $isStaff)` (baris 17, tombol Riwayat khusus non-Staff) tetapi `Umum\Admin\PelayananController@index` tidak mengirim variabel `isStaff` — audit seluruh `app/Http/Controllers/Umum/Admin/` menunjukkan hanya controller ini yang melewatkannya (13 controller lain sudah mengirim `isStaff`).
- **`app/Http/Controllers/Umum/Admin/PelayananController.php`** — `index()` kini mengirim `'isStaff' => auth()->user()->rules === 'Staff'` (pola sama dengan `isKepala` dan controller lain).
- **`resources/views/umum/admin/pelayanan.blade.php`** — pengaman `@php $isStaff = $isStaff ?? (auth()->user()?->rules === 'Staff'); @endphp` di awal `content` agar tidak pernah `Undefined variable` bila dirender dari route lain.
- **Verifikasi**: audit 20 view `umum/admin/` — tidak ada pemakaian `$isStaff` lain tanpa controller yang mengirimnya; `view:cache` kompilasi sukses; login admin → `GET /umum/admin/pelayanan` **HTTP 200** normal.

### 2026-12-24 — Live Clock Real-Time + Kunci Role pada Input Waktu (Terminal & Parkir)

- **`public/assets/js/live-clock.js`** (baru, dimuat di `layouts/admin.blade.php`) — helper reusable untuk `input[data-live-clock]`: update tiap 1 detik; format `time` (HH:mm:ss) atau `datetime` (YYYY-MM-DDTHH:mm:ss untuk `datetime-local`, auto-detect dari nilai atribut/`type`); nilai diambil dari **`new Date()` waktu lokal perangkat** (bukan `toISOString`/UTC); **`data-live-clock-locked`** → `readonly` permanen + gaya `bg-light` + tooltip kunci (role non-Kepala); tanpa locked (Kepala) input tetap bisa diedit — `focus`/`input`/`change` menghentikan auto-update input itu agar nilai manual tidak tertimpa.
- **Terminal** (`resources/views/terminal/partials/form_masuk.blade.php`, `form_keluar.blade.php`) — `waktu_kedatangan` (masuk) & `waktu_keberangkatan` (keluar) diberi `data-live-clock="true"` + **`step="1"`** sehingga detik terlihat dan bergulir terus tiap detik mengikuti jam setempat; non-Kepala mendapat `data-live-clock-locked readonly`; JS set-sekali bawaan dihapus (digantikan live clock).
- **Parkir** (`resources/views/parkir/crud-pembayaran.blade.php`) — `waktu_keluar` memakai `data-live-clock` (format jam); Kepala bisa edit (auto-update pause saat mengetik), Staff `readonly`+locked; `updateClock()` inline lama dihapus.
- **`app/Services/TerminalService.php`** — helper `resolveWaktu()`: `simpanMasuk`/`simpanKeluar` memaksa `now()` **Asia/Jayapura (WIT)** untuk non-Kepala (menutup bypass inspect-element); Kepala boleh nilai manual — selisih >60 detik dari now dicatat `AuditService::log('terminal','ubah-waktu-manual',...)`. `waktu_kedatangan` di form keluar tetap historis (tidak di-lock).
- **`app/Http/Controllers/Parkir/PembayaranController.php`** — `store()` menerima `waktu_keluar` manual hanya untuk Kepala (helper `parseWaktuKeluar` menerima `Y-m-d H:i:s`, `Y-m-dTH:i[:ss]`, atau `H:i[:ss]` = hari ini WIT); selisih >60 detik diaudit (`parkir/ubah-waktu-keluar`); non-Kepala selalu `now()`.
- **Verifikasi**: `php -l` 0 error, `view:cache` sukses; browser admin → jam berdetak & pause saat diedit (parkir & terminal); login Staff → kedua field `readonly`+`bg-light`+locked dan tetap berdetak; tinker transaction test — non-Kepala waktu dipaksa now(), Kepala manual `2020-01-01 10:00` tersimpan + audit_log tercatat.

### 2026-12-24 — Pemisahan "Lokasi Parkir" vs "Daftar Parkir" (Modul Parkir)

- **Rute baru** `GET /parkir/daftar-parkir` (`parkir.daftar-parkir`) di `routes/modules/parkir.php` (area publik, tanpa auth) → `Parkir\DaftarParkirController@index`.
- **`app/Http/Controllers/Parkir/DaftarParkirController.php`** (baru) — mengambil `Parkir::orderBy('id')` + `TarifParkir::orderBy('id')`; menyusun ringkasan tarif jam pertama per jenis kendaraan ("Motor Rp2.000 • Mobil Rp3.000 • Truk/Bus Rp5.000").
- **`resources/views/parkir/daftar-parkir.blade.php`** (baru) — halaman **Daftar Parkir**: kotak pencarian instan (filter client-side per baris + counter hasil), tabel **No | Nama Lokasi | Alamat | Kapasitas | Informasi Tarif**, dan tabel rincian **Tarif Retribusi Parkir** (jenis, jam pertama, per jam, maks 24 jam, >24 jam) dari `tarif_parkir`.
- **`/parkir/tampil-parkir` tetap galeri kartu foto** lokasi parkir (menu **Lokasi Parkir**) — tidak diubah.
- **Navbar modul Parkir** — item "Daftar Parkir" di `module_nav` keempat view (`parkir/{index,public-tampil-parkir,public-tampil-petugas,crud-daftar-kendaraan}`) kini mengarah ke `/parkir/daftar-parkir` dengan state `active` sendiri; "Lokasi Parkir" tetap ke `/parkir/tampil-parkir`.
- **Verifikasi**: `php -l` controller 0 error; `route:list` memuat `parkir/daftar-parkir`; `view:clear` bersih; kelima halaman parkir HTTP 200 dengan menu aktif yang benar (`/parkir/daftar-parkir` menampilkan 5 lokasi + tarif Motor/Mobil/Truk-Bus).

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
