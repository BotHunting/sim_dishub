# Arsitektur SIM Dishub (Laravel)

Dokumen ini menjelaskan arsitektur sistem SIM Dishub **versi Laravel** —
Dinas Perhubungan Kabupaten Fakfak — untuk membantu AI agent dan developer
baru memahami codebase aktif.

> Dokumentasi arsitektur codebase PHP native lama (pra-migrasi) diarsip di
> `legacy/` dan tidak lagi berlaku sebagai acuan struktur.

## 1. Gambaran Umum

SIM Dishub adalah aplikasi **Laravel 13 + PHP 8.6 (MVC)** di atas MySQL
`dishub_sim` (skema existing, 39+ tabel). Document root = `public/` saja;
seluruh kode aplikasi tidak dapat diakses browser langsung.

```
Browser ──► web server ──► public/index.php ──► Laravel Router
                                                    │
            routes/web.php ──► routes/modules/*.php │
            routes/api.php   (endpoint Flutter)    │
                                                    ▼
                              app/Http/Controllers/<Modul>/*
                                                    │
                    app/Models (Eloquent) ──► MySQL dishub_sim
                    app/Services (Audit, PKB, Terminal, TataUsaha)
                    resources/views (Blade) ◄── layouts.public/admin
```

- **Web:** Blade views, Bootstrap 5.3 + Bootstrap Icons, Tom Select untuk
  combobox, vanilla JS (`public/assets/js/`).
- **API:** endpoint `/api/*` untuk aplikasi Flutter, diguard `api.key`
  middleware (`X-API-Key` / `DISHUB_API_KEY`).
- **White-label:** identitas instansi diambil dari tabel
  `pengaturan_instansi` (single row `id=1`) via `PengaturanInstansi::current()`
  dan dishare sebagai `$instansi` ke seluruh view — aplikasi bisa dipakai
  Dishub kabupaten/kota mana pun tanpa ubah kode.

## 2. Peta Direktori

| Direktori | Fungsi |
|---|---|
| `app/Http/Controllers/` | 64 controller per modul: `Publik`, `Pkb`, `Terminal`, `Parkir`, `Lalin`, `Umum`, `Umum\Admin`, `Pengaturan`, `Api`, `Auth`, `Admin` |
| `app/Models/` | 39 model Eloquent (`protected $table` + `$timestamps=false`) memetakan tabel existing |
| `app/Services/` | `AuditService` (log mutasi), `PkbService`, `TerminalService`, `TataUsahaService` (helper laporan/bulan/`safeReturnUrl`) |
| `app/Support/helpers.php` | `safe_return_url()` — sanitasi URL kembali global (anti open-redirect & loop) |
| `app/Http/Middleware/` | `SecurityHeaders`, `RoleMiddleware` (`kepala`), `ApiKeyMiddleware` (`api.key`) |
| `resources/views/` | 132 Blade view; layout `layouts.public` & `layouts.admin`; view cetak A4 standalone |
| `routes/web.php` | Loader utama; me-load `routes/modules/*.php` via glob |
| `routes/modules/` | `forms`, `lalin`, `parkir`, `pengaturan`, `pkb`, `publik`, `terminal`, `umum` — satu file per modul |
| `routes/api.php` | Endpoint JSON `/api/*` + `api/ping` |
| `database/migrations/` | Migrasi skema baru (jangan edit skema existing langsung) |
| `database/dishub_sim.sql` | Dump skema & data `dishub_sim` (referensi) |
| `legacy/` | Arsip codebase PHP native pra-migrasi — **jangan edit** |
| `docs/` | Dokumentasi aktif: dokumen ini, `PRD.md`, `AUDIT.md` |
| `public/` | Document root: `index.php`, `assets/` (CSS/JS/img), `uploads/` |

## 3. Pola & Konvensi

### Routing
- `routes/web.php` me-load seluruh `routes/modules/*.php`; setiap file modul
  membungkus route tulis dalam `Route::middleware('auth')->group(...)`.
- Aksi khusus Kepala (hapus admin, identitas website, dsb.) ditambah
  `->middleware('kepala')` (`RoleMiddleware` cek kolom `rules`).
- Sebagian besar view masih memakai `url('/path')` literal, bukan `route()` —
  route bernama ada untuk sebagian endpoint (`terminal.*`, `parkir.*`,
  `pengaturan.*`); penamaan route baru disarankan memakai `->name()`.

### Controller & View
- Controller per modul di `app/Http/Controllers/<Modul>/`; method `index`,
  `create`/`store`, `edit`/`update`, `destroy` mengikuti konvensi resource.
- View memetakan struktur controller: `resources/views/<modul>/...blade.php`.
- Form POST memakai `@csrf`; hapus via `@method('DELETE')` + form POST.
  **Pengecualian legacy-compat:** sejumlah link hapus lama memakai GET +
  `?csrf_token=` (token sesi) — lihat `docs/AUDIT.md`.

### Navigasi "Kembali"
- Helper global `safe_return_url($candidate, $fallback)` di
  `app/Support/helpers.php` (dimuat via `AppServiceProvider` +
  `composer.json` `autoload.files`): menolak URL kosong, eksternal,
  `javascript:`, traversal `..`, dan URL yang sama dengan halaman aktif
  (anti loop); mendelegasikan whitelist ke `TataUsahaService::safeReturnUrl`.
- Semua tombol Kembali di view memakai pola
  `href="{{ safe_return_url(request('return'), '<fallback>') }}"`.
  Helper privat per-controller (`TerminalService::safeReturnUrl`,
  `ParkirCrudHelpers::parkirReturnUrl`, dst.) didelegasikan ke helper global.

### Model & Database
- Eloquent model dengan `protected $table` eksplisit dan `$timestamps=false`
  (tabel existing tidak punya `created_at`/`updated_at` di banyak kasus).
- **Jangan mengubah skema `dishub_sim` langsung** — perubahan lewat migrasi
  baru di `database/migrations/` (contoh: `pegawai_pkb.id` AUTO_INCREMENT).
- Relasi antar tabel umumnya di level aplikasi (bukan FK constraint).

### Layanan (Services)
- `AuditService::log($modul, $aksi, $tabel, $id, $detail)` — wajib untuk
  mutasi data; menulis ke `audit_log`.
- `TataUsahaService` — helper periode laporan (`bulanUnik`, `applyBulan`,
  `bulanAktif`, filter `?month=Y-m`), `safeReturnUrl`.
- `TerminalService` — logika waktu kedatangan/keberangkatan (`resolveWaktu`,
  paksa `now()` zona `$instansi->zona_waktu` untuk non-Kepala).
- `PkbService` — logika layanan PKB.

### Keamanan
- Middleware `auth` (semua route tulis), `kepala` (RoleMiddleware),
  `api.key` (endpoint `/api/*`), `SecurityHeaders` (global web).
- Login di-throttle; password `Hash::make`/`Hash::check` (tabel `admin`).
- Validasi input via `$request->validate()`; query berparameter.
- Upload divalidasi mime + ukuran + nama acak; foto pegawai PKB kini berupa
  **URL gambar** (`fotoDariRequest()`), bukan upload file.
- CSRF: `@csrf` di semua form POST.

### White-label (`$instansi`)
- `PengaturanInstansi::current()` — cache `rememberForever` (array atribut),
  fallback `DEFAULTS`; `clearCache()` dipanggil tiap update.
- `AppServiceProvider::boot()` → `View::share('instansi', ...)` (try/catch).
- CRUD identitas: `/pengaturan/identitas` (auth+kepala), upload logo/favicon
  ke `public/uploads/instansi/`.
- Semua teks hardcode `DISHUB FAKFAK`/`Kabupaten Fakfak`/alamat/kop cetak
  diganti `$instansi`; zona waktu aplikasi mengikuti `pengaturan_instansi.zona_waktu`.

## 4. Alur Request Tipikal

### Publik
`/` (HomeController) → statistik + konten dinamis → modul publik
`/umum`, `/terminal`, `/parkir`, `/lalin`, `/pkb`, `/publik/transparansi`.

### Admin (login → dashboard)
`/login` (Auth) → `admin` session → `/dashboard` Command Center.
Sidebar `layouts.admin` dikelompokkan per bidang; active state via
`activeMenu` dari controller.

### Modul tulis
Contoh PKB: `GET /pkb/tambah-pegawai` → `PegawaiController@create`
(mengirim `daftarPegawai` dari tabel `pegawai` untuk combobox Tom Select)
→ `POST /pkb/proses?aksi=simpan` → validasi + `AuditService::log` →
redirect `safe_return_url`.

### API Flutter
`/api/read-*`, `/api/tambah-*`, `/api/get-*` → `app/Http/Controllers/Api/*`
→ response JSON (kontrak scalar/`{"error":...}` mengikuti legacy), wajib
header `X-API-Key`.

## 5. Database

Dump referensi: `database/dishub_sim.sql`. Ringkasan domain (detail per
tabel tetap di `docs/PRD.md` bagian 8):

- **Auth/SDM:** `admin`, `pegawai`, `pegawai_pkb`, `jabatan`, `bidang`,
  `seksi`, `riwayat_absensi`, `petugas`, `petugas_parkir`
- **Administrasi:** `suratmenyurat`, `disposisi`, `laporan`, `pengawasan`,
  `pengelolaan`, `pinjaman`
- **Terminal:** `terminal`, `kendaraan_masuk`, `kendaraan_keluar`,
  `tarif_terminal`
- **Parkir:** `parkir`, `kendaraan`, `laporan_parkir`, `petugas_parkir`
- **PKB:** `mutasi_masuk/keluar`, `numpanguji_masuk/keluar`,
  `rubah_bentuk`, `rubah_sifat` + kolom verifikasi
- **Konten publik:** `pelayananumum`, `pelayanan_kantor`,
  `testimoni_*`, `video_cctv`
- **Sistem:** `pengaturan_instansi`, `audit_log`, `pengaturan` lainnya

## 6. Integrasi Eksternal

- **Google Drive:** lampiran surat/laporan sebagai link (`file_google_drive`).
- **WhatsApp:** `wa.me` untuk notifikasi/pendaftaran.
- **API Key:** `DISHUB_API_KEY` via `.env` untuk endpoint `/api/*`.
- File upload sensitif (ANJAB/PDF) disajikan via controller
  (`/umum/admin/view-file`, `/umum/view-file`, `/umum/templates/{folder}/{file}`)
  dengan proteksi traversal.

## 7. Deploy & Runtime

- `composer install` (production: `--no-dev --optimize-autoloader`),
  `php artisan migrate`, `php artisan config:cache` + `view:cache`.
- Dev: `php artisan serve` (dev server `http://127.0.0.1:8899` di proyek ini).
- Kredensial DB & API key di `.env` (`.env.example` sebagai template);
  `.env` di-gitignore.
- **Catatan environment:** `composer dump-autoload` dapat hang pada mesin
  dev ini (optimize scan) — helper `app/Support/helpers.php` dimuat via
  `require_once` di `AppServiceProvider::register()` + entri
  `autoload.files` di `composer.json`.
- `APP_DEBUG=false` di produksi.

## 8. Deviasi yang Diketahui (disengaja / warisan)

| Deviasi | Alasan / status |
|---|---|
| GET + `?csrf_token=` untuk hapus (`terminal/hapus-*`, `umum/admin/*?aksi=hapus`, `pkb/proses?aksi=hapus`, `lalin/hapus_video`, `pengaturan-biaya/{id}/hapus`) | Kompat link lama; semua di-guard token sesi. Pelan-pelan migrasi ke `@method('DELETE')`. Terdokumentasi di `docs/AUDIT.md`. |
| View memakai `url('/...')` bukan `route()` | Sebagian besar route belum bernama; bertahap. |
| `pegawai` vs `pegawai_pkb`, `petugas` vs `petugas_parkir` | Duplikasi skema warisan; jangan digabung tanpa migrasi data. |
| `testimoni_pelayanan.gambar` BLOB | Inkonsistensi skema warisan; jangan ubah langsung. |
| `modules/pengaturan/key.php` (legacy) | **Tidak dimigrasi** — disengaja. |
