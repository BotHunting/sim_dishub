# Arsitektur SIM Dishub

Dokumen ini menjelaskan arsitektur sistem SIM Dishub (Sistem Informasi Manajemen
Dinas Perhubungan Kabupaten Fakfak) untuk membantu AI agent dan developer baru
memahami codebase.

## 1. Gambaran Umum

SIM Dishub adalah **monolith PHP Native** — tidak ada framework, tidak ada router,
tidak ada autoloading. Setiap halaman adalah file `.php` mandiri di bawah
`modules/`, dengan pola *page-controller* (form + query + HTML dalam satu file).
Restrukturisasi besar telah memindahkan semua kode modul dari root ke `modules/`,
layout publik ke `views/layouts/`, dan helper inti ke `core/`.

```
Browser ──► Apache/Nginx ──► PHP Native (file per halaman di modules/)
                              │
                              ├──► config/database.php ──► MySQL/MariaDB (dishub_sim)
                              ├──► Google Drive (lampiran via link)
                              └──► WhatsApp API (pendaftaran/notifikasi)
```

Aplikasi mobile (Flutter) mengonsumsi REST-ish JSON API di `modules/api/`
(alias URL lama `crudflutter/` dialihkan via `.htaccess`).

## 2. Peta Direktori & Modul

| Direktori | Fungsi |
|---|---|
| `index.php` | Landing page utama (publik) |
| `config/app.php` | Loader `.env`, konstanta `BASE_URL`/`APP_NAME`/`APP_DEBUG`, timezone `Asia/Jayapura`, error handling aman |
| `config/database.php` | **Single source of truth** koneksi DB: konstanta `DB_*`, `sim_db()` (mysqli), global `$koneksi` |
| `core/auth.php` | `sim_is_logged_in()`, `sim_require_login($url)`, `sim_require_kepala($url)` — guard terpusat, mengenali `logged_in`/`username`/`admin` di session |
| `core/Csrf.php` | `csrf_token()`, `csrf_field()`, `csrf_verify()` — token per-session, `hash_equals` |
| `core/Functions.php` | Helper global (format rupiah, dsb.) |
| `core/api_key.php` | `sim_api_require_key()` — guard endpoint `modules/api/` via env `DISHUB_API_KEY` |
| `core/upload.php` | `sim_save_upload()` — whitelist ekstensi + `getimagesize()` + nama file acak |
| `views/layouts/` | `header.php`/`footer.php` template publik + `admin_header.php`/`admin_footer.php` **Admin Workspace** (sidebar accordion per bidang, topbar breadcrumb, auto-active menu) — semua link pakai `BASE_URL` |
| `modules/auth/` | `login.php` (password_verify + CSRF), `logout.php`, `register.php` (form WhatsApp — bukan registrasi langsung) |
| `modules/dashboard/` | `index.php` — **Command Center** (statistik actionable lintas modul + grid modul); `dashboard.php` shim redirect |
| `modules/publik/` | `about`, `courses`, `trainers`, `events`, `contact`, `get_jabatan` — konten publik |
| `modules/forms/` | `contact.php` — handler email form kontak (sanitized `mail()`) |
| `modules/umum/` | Administrasi umum: pelayanan, disposisi, surat_menyurat, pengelolaan, jabatan, laporan, sdm, pengawasan + subdirektori `admin/` (**Admin Workspace Tata Usaha**, ~55 file, card `border-0 shadow-sm`, helper `_tu.php`) dan `templates/` (upload) |
| `modules/terminal/` | Terminal: kendaraan masuk/keluar, petugas, terminal, laporan, info |
| `modules/parkir/` | Parkir: lokasi, kendaraan, petugas, pembayaran, laporan, info_parkir |
| `modules/pkb/` | Pengujian Kendaraan Bermotor — file flat: `_init.php` (bootstrap + migrasi kolom verifikasi + helper), `index.php`, `pengajuan.php` (wizard publik 6 layanan), `cek_status.php`, `dashboard.php` (panel verifikasi role-aware), `status.php`, `edit.php`, `hapus.php`, `cetak.php` (surat rekomendasi HTML siap-cetak), `proses.php` (CRUD pegawai PKB), `trainers.php`, `tambah_/edit_pegawai.php` |
| `modules/lalin/` | Lalu lintas/ATCS: video CCTV embed, layanan, kontak, tentang_atcs + aset `cctv/`, `images/`, `css/` |
| `modules/pengaturan/` | `panel.php` (buat/hapus/edit admin — khusus Kepala), `key.php`, `setting*`, `testi_*`, `edit_/hapus_/proses_ testimoni & pelayanan` |
| `modules/api/` | JSON API Flutter: `read_*`, `tambah_*`, `get_*` — diguard `core/api_key.php` |
| `assets/` | `config.php` (**shim** → `config/database.php`), CSS/JS/gambar/vendor global |
| `database/dishub_sim.sql` | Skema & data database |

### Shim kompatibilitas

File `koneksi.php`/`config.php` di dalam modul (mis. `modules/terminal/koneksi.php`,
`modules/pkb/config.php`, `assets/config.php`) hanyalah shim `require_once` ke
`config/database.php`. Include lama tetap berfungsi; **kode baru cukup include
`assets/config.php` atau `config/database.php`**.

## 3. Lapisan & Konvensi Kode

- **Koneksi DB:** `config/database.php` via shim `assets/config.php` → `$koneksi`
  (mysqli global) + `sim_db()` untuk koneksi baru. Kredensial dari `.env`
  (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`).
- **Query:** campuran `mysqli_query` dan prepared statement. Sebagian besar
  handler sudah memakai `prepare`+`bind_param`; interpolasi string masih ada di
  tempat — **jangan menambah pola itu**.
- **Auth:** `core/auth.php` — `sim_require_login()` / `sim_require_kepala()`.
  Sesi login dikenali dari `$_SESSION['logged_in']`, `$_SESSION['username']`,
  atau `$_SESSION['admin']` (konvensi historis per modul). Role `Kepala`
  dicek dari `$_SESSION['rules']` atau tabel `admin.rules`.
  Login membuat `$_SESSION['logged_in']=true` + `$_SESSION['username']`.
- **RBAC:** kolom `rules` di tabel `admin`: `Staff` / `Kepala`.
  `modules/pengaturan/panel.php` (Kepala only) membuat akun admin;
  `modules/auth/register.php` hanya formulir WhatsApp.
- **Password:** `password_hash()` / `password_verify()`.
- **CSRF:** `core/Csrf.php` — **rollout penuh**: `csrf_field()` di seluruh form
  POST + `csrf_verify()`/`csrf_verify_request()` di handler; link hapus membawa
  `?csrf_token=` (auto-load via `assets/config.php`).
- **Frontend:** Bootstrap 5.3.3 + Bootstrap Icons. Portal publik memakai
  template BootstrapMade (AOS, Swiper, GLightbox, PureCounter); area kerja
  petugas memakai **Admin Workspace** (`views/layouts/admin_header.php` —
  sidebar gelap collapsible + accordion per bidang + topbar breadcrumb +
  auto-active menu + filter tabel client-side) dengan kartu
  `card border-0 shadow-sm` yang seragam.
- **Naming file:** `proses_*` = handler POST, `get_*` = AJAX/JSON helper,
  `hapus_*`/`edit_*`/`tampil_*`/`daftar_*` = CRUD, `cetak_*` = laporan cetak.
  **Pengecualian terkonsolidasi**: `modules/umum/admin/` dan `modules/pkb/`
  menggabungkan handler ke halaman pemiliknya — form `edit_*`/`tambah_*`
  self-post, hapus via `?aksi=hapus` + helper `tu_aksi_hapus()` (`_tu.php`),
  PKB memakai `status.php`/`hapus.php`/`edit.php`/`proses.php` terpusat.
- **Aset:** modul membawa `assets/` sendiri (vendor CSS/JS + gambar);
  halaman publik memakai `views/layouts/` + `BASE_URL`.

## 4. Alur Request Tipikal

### Publik
`index.php` → statistik `COUNT(*)` → render card → link ke
`modules/publik/*` (about/courses/trainers/events/contact).

### Admin
`modules/auth/login.php` (POST + CSRF → `password_verify`) →
`$_SESSION` → `modules/dashboard/index.php` (Command Center).
Pembuatan akun: `modules/pengaturan/panel.php` (Kepala).

### Sub-modul
`modules/<mod>/index.php` sebagai menu → CRUD per entitas.
File dalam satu modul saling link relatif (`index.php`, `tambah_*.php`,
dst.); lintas modul memakai `../<mod>/...` atau `BASE_URL`.
`modules/umum/admin/` adalah submodul Admin Workspace dengan login guard
`sim_require_login('../login.php')` (path relatif ke `modules/auth/login.php`).
Sub-folder `modules/pkb/{mutasi,numpanguji,rubah_bentuk,rubah_sifat}/` **sudah
dihapus** — seluruh layanan PKB ditangani file flat di `modules/pkb/`.

### Helper bersama `modules/umum/admin/_tu.php`

- `tu_badge($status)` — badge status konsisten (Pending/Draft=warning,
  Diproses/Sent=info, Approved/Selesai=success, Rejected= danger, dll).
- `tu_cari_script($input_id, $table_id)` — pencarian instan client-side
  (filter baris `data-teks` tanpa reload).
- `tu_aksi_hapus($tabel, $tujuan)` — handler hapus terpadu: `?aksi=hapus&id=`
  + `csrf_verify_request()` + prepared DELETE + flash + redirect.

### API Flutter
`modules/api/read_*.php` (GET → JSON list), `tambah_*.php` (POST → insert),
`get_*.php` (lookup). Wajib header `X-API-Key: $DISHUB_API_KEY`
(`core/api_key.php`). URL lama `/crudflutter/x.php` di-rewrite ke
`modules/api/x.php` oleh `.htaccess`.

## 5. Database

Dump: `database/dishub_sim.sql` (33 tabel). Dokumen lengkap per tabel ada di
`PRD.md` bagian 8. Ringkasan per domain:

- **Auth/SDM:** `admin`, `pegawai`, `pegawai_pkb`, `jabatan`, `bidang`, `seksi`,
  `riwayat_absensi`, `petugas`, `petugas_parkir`
- **Administrasi:** `suratmenyurat`, `disposisi`, `laporan`, `pengawasan`,
  `pengelolaan`, `pinjaman`
- **Terminal:** `terminal`, `kendaraan_masuk`, `kendaraan_keluar`
- **Parkir:** `parkir`, `kendaraan`, `laporan_parkir`
- **PKB:** `mutasi_masuk/keluar`, `numpanguji_masuk/keluar`,
  `rubah_bentuk`, `rubah_sifat` — keenamnya punya kolom verifikasi
  (`status_verifikasi`, `alasan_status`, `verified_by`, `updated_status_at`,
  `ditandatangani`, `penandatangan`) — sudah ada di dump SQL;
  `pkb_ensure_verifikasi()` tetap sebagai migrasi idempotent pengaman
- **Konten publik:** `pelayananumum`, `pelayanan_kantor`, `testimoni_home`,
  `testimoni_pegawai`, `testimoni_pelayanan`, `testimoni_sistem`,
  `video_cctv`

### Isu skema yang diketahui (dari PRD)
- Relasi antar tabel diimplementasikan di level aplikasi, bukan FK constraint
  (kecuali `pinjaman`).
- Duplikasi: `pegawai` vs `pegawai_pkb`; `petugas` vs `petugas_parkir`.
- `testimoni_pelayanan.gambar` adalah BLOB padahal seharusnya VARCHAR (nama file).
- Fragmentasi: kemungkinan skema PKB berasal dari dump terpisah.

## 6. Integrasi Eksternal

- **Google Drive:** lampiran surat/laporan disimpan sebagai link Drive
  (kolom `file_google_drive` / `link`). Tidak ada API call langsung di PHP —
  hanya URL.
- **WhatsApp:** link `wa.me` / chat group untuk notifikasi, pembayaran, dan
  formulir pendaftaran admin (`modules/auth/register.php`,
  `modules/terminal/register.php`).
- **php-email-form:** `modules/forms/` + `assets/vendor/php-email-form/validate.js`
  untuk form kontak.
- **Surat rekomendasi PKB:** `modules/pkb/cetak.php` menghasilkan halaman HTML
  "Surat Rekomendasi" siap-cetak (`@media print`, kop Dishub Fakfak, nama
  penandatangan dari kolom `penandatangan`) — pola sama dengan
  `parkir/cetak_laporan.php`. Library FPDF sebelumnya tidak lagi dipakai.

## 7. Deploy & Runtime

- Tidak ada composer.json, package.json, atau test suite.
- Environment: Apache/Nginx + PHP 8.x + MySQL/MariaDB.
- Kredensial DB & API key dibaca dari `.env` (lihat `.env.example`);
  `.env` di-gitignore dan diblokir `.htaccess`.
- `.htaccess` memasang security headers (nosniff, SAMEORIGIN, Referrer-Policy),
  memblokir `.env`/`config/`/`core/`/`database/`, dan me-rewrite
  `crudflutter/*` → `modules/api/*`.
- `APP_DEBUG=false` di produksi — error detail tidak ditampilkan ke pengguna.
