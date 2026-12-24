# 🚦 SIM Dishub (Sistem Informasi Manajemen Dinas Perhubungan)

Sistem informasi berbasis web untuk pengelolaan layanan transportasi dan administrasi Dinas Perhubungan Kabupaten Fakfak.

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Instalasi](#-instalasi-xampp--laragon)
- [Struktur Folder](#️-struktur-folder)
- [Role & Akses](#-role--akses)
- [Riwayat Versi](#-riwayat-versi)
- [Changelog](#-riwayat-perbaikan--pembaruan-sistem-changelog)
- [Pengembang](#-pengembang)

---

## 🎯 Fitur Utama

SIM Dishub adalah platform terintegrasi untuk mengelola:

- **Administrasi Umum** — manajemen pegawai, disposisi surat, inventaris, absensi
- **Layanan Transportasi** — terminal, perparkiran, pengujian kendaraan (PKB), lalu lintas (ATCS)
- **Monitoring & Laporan** — CCTV, ATCS control, laporan realtime, statistik & grafik
- **Sistem Pendukung** — manajemen dokumen, peminjaman inventaris, API untuk aplikasi mobile

**Teknologi:** PHP Native · MySQL · Bootstrap 5 & JavaScript · Google Drive API · Apache/Nginx

## 📦 Instalasi (XAMPP / Laragon)

1. **Database** — import `database/dishub_sim.sql` ke MySQL, atau buat database `dishub_sim` lalu import dump yang ada.
2. **Environment** — salin `.env.example` menjadi `.env`, lalu sesuaikan:
   ```env
   DB_HOST=localhost
   DB_NAME=dishub_sim
   DB_USER=root
   DB_PASS=
   DISHUB_API_KEY=<random-string-untuk-API-flutter>
   APP_DEBUG=false   # set true hanya untuk development
   ```
3. **Document root** — arahkan Apache ke folder proyek ini (atau akses via `http://localhost/sim_dishub/`).
4. **API Flutter** — endpoint di `modules/api/` (alias lama `crudflutter/` masih berfungsi via `.htaccess`) **wajib** menyertakan header `X-API-Key` dengan nilai `DISHUB_API_KEY`.
5. Pastikan folder upload writable: `assets/img/`, `modules/umum/templates/`, `modules/umum/admin/lib/`.

## 🗂️ Struktur Folder

```text
sim_dishub/
├── index.php               # Landing page utama
├── .env / .env.example     # Kredensial & konfigurasi (jangan commit .env)
├── .htaccess               # Security headers + proteksi folder sensitif
├── config/
│   ├── app.php             # Konstanta global, loader .env, timezone Asia/Jayapura
│   └── database.php        # Koneksi mysqli tunggal ($koneksi + sim_db())
├── core/
│   ├── auth.php            # sim_require_login() / sim_require_kepala() (RBAC)
│   ├── Csrf.php            # csrf_token() / csrf_field() / csrf_verify()
│   ├── Functions.php       # Helper global (format rupiah, dll.)
│   ├── api_key.php         # Guard API key untuk modules/api/
│   └── upload.php          # sim_save_upload() — whitelist ext + nama acak
├── views/
│   └── layouts/            # header.php & footer.php publik (BASE_URL)
├── modules/
│   ├── auth/               # login.php, logout.php, register.php (via WhatsApp)
│   ├── dashboard/          # Panel ringkasan
│   ├── publik/             # about, courses, trainers, events, contact, get_jabatan
│   ├── umum/               # Tata usaha + admin/ (surat, disposisi, SDM, inventaris)
│   ├── terminal/           # Terminal, kendaraan, petugas, laporan
│   ├── parkir/             # Retribusi & parkir
│   ├── pkb/                # Pengujian kendaraan (pengajuan, cek_status, dashboard, cetak)
│   ├── lalin/              # ATCS, CCTV, video
│   ├── pengaturan/         # Admin panel, testimoni, pengaturan pelayanan
│   ├── forms/              # Handler form publik (contact.php)
│   └── api/                # REST-ish JSON API untuk aplikasi Flutter
├── assets/                 # CSS/JS/gambar/vendor global + shim config.php
└── database/dishub_sim.sql # Skema & data database
```

File `koneksi.php`/`config.php` lama di tiap modul dipertahankan sebagai **shim** yang mendelegasikan ke `config/database.php` — include lama tetap berfungsi.

## 🔐 Role & Akses

| Role | Akses |
|------|-------|
| `Kepala` | Semua modul + `modules/pengaturan/panel.php` (buat/hapus admin), registrasi |
| `Staff` / lainnya | Modul operasional sesuai login; dibatasi dari menu Setting/Troubleshoot |

- Login terpusat: `modules/auth/login.php` (password diverifikasi dengan `password_hash`/`password_verify`).
- Pembuatan akun admin: `modules/pengaturan/panel.php` (khusus Kepala) — formulir publik `register.php` hanya meneruskan permintaan via WhatsApp.
- Handler tulis (`proses_*`, `hapus_*`, `edit_*`) diguard `sim_require_login()`; endpoint API diguard `DISHUB_API_KEY`.

## 📚 Riwayat Versi

### Versi 3.x

| Versi | Fitur Utama |
|-------|-------------|
| 3.12.3 | **Redesign Admin Workspace + Hardening Keamanan + Standarisasi Navigasi** (2026-12-05/06) — detail di bawah |
| 3.12.2 | **Fix headers already sent & undefined `$logged_in` pasca migrasi admin layout** — detail di bawah |
| 3.12.1 | **Audit & perbaikan menyeluruh + Unified Admin Workspace** — detail di bawah |
| 3.12 | Restrukturisasi total ke struktur modular (`config/`, `core/`, `modules/`, `views/`) + hardening keamanan C1–C6 |
| 3.11 | Refactoring modul PKB (Mutasi, Numpang Uji) ke dashboard terpadu; prepared statements; konsolidasi koneksi DB & perbaikan UI |
| 3.10 | Fitur nodin PKB, tabel rekom PKB, perbaikan UI PKB |
| 3.9 | Migrasi ke `config.php`, sistem CCTV |
| 3.8 | Integrasi Google Drive |
| 3.7 | Link Anjab, captcha layanan |
| 3.6 | Upgrade UI umum |
| 3.5 | Sistem testimoni, hash password |
| 3.4 | Upgrade modul parkir |
| 3.3 | Upgrade terminal, data armada realtime |
| 3.2 | Sistem peminjaman |
| 3.1 | Fix absensi & grafik |
| 3.0 | Upgrade UI/UX major |

### Versi 2.x

| Versi | Fitur Utama |
|-------|-------------|
| 2.13–2.10 | Perbaikan kode, sistem absensi, laporan SDM |
| 2.9–2.7 | Modul kepegawaian, sistem parkir, CCTV & ATCS |
| 2.6–2.4 | Upload file, rules sistem, integrasi WhatsApp |
| 2.3–2.0 | Layanan admin, auto-refresh data, sistem laporan |

### Versi 1.x

- Fitur dasar sistem, tabel database awal, navigasi dasar.

<details>
<summary><strong>Detail Versi 3.12.3</strong> — Redesign Admin Workspace, Hardening & Akses Publik (2026-12-05 s.d. 2026-12-06)</summary>

Ringkasan perbaikan inti — entri per-lanjutan rinci dicatat di bagian **Changelog** di bawah:

- **Terminal (`modules/terminal/`)**: `info_terminal.php` jadi pusat data 1 layar (4 KPI + 3 tab Terminal/Armada Masuk/Keluar); `tambah_kendaraan.php` hub input cepat beruntun (sticky terminal + riwayat 5 input terakhir); `laporan.php` kartu Petugas + rekap retribusi; seluruh form distandardkan `col-lg-8` + card; 8 handler `proses_*` dihapus → self-posting.
- **Parkir (`modules/parkir/`)**: `info_parkir.php` pola sama (4 KPI + 3 tab); mode input cepat + sticky lokasi; handler `proses_*` digabung; **bug fix status Keluar** — `proses_pembayaran` kini `UPDATE status='Keluar'` (bukan DELETE), biaya dihitung ulang di server; tabel `tarif_parkir` + `pengaturan_biaya.php` (simulator tarif); bug tabel `petugas`→`petugas_parkir` diperbaiki; `hapus_kendaraan.php` baru.
- **Retribusi Terminal**: tabel `tarif_terminal` + `pengaturan_biaya.php`; kolom `jenis_angkutan` di armada masuk/keluar (auto-migration + fallback lookup); auto-fill jenis → retribusi di form keluar; tampil di info/laporan/cetak.
- **Input kendaraan**: `assets/js/vehicle-format.js` (kapital + hapus spasi, grup `SELECTOR_UC` untuk trayek/tujuan/asal) + `sim_clean_vehicle_code()`/`armada_uc()` di backend.
- **Sistem (`modules/pengaturan/`)**: `panel.php` Manajemen Akun (Kepala/admin) + `setting.php` hub menu; 5 halaman testimoni/layanan → Admin Workspace tabs; **12 handler `proses_*` → `proses.php?aksi=&jenis=`** (whitelist tabel/redirect/upload, `sim_save_upload`); form edit distandardkan card + `e()`; 5 file stub 0-byte di root dihapus.
- **PKB (`modules/pkb/`)**: restrukturisasi total — `_init.php` bootstrap, `pengajuan.php` wizard 3 langkah (6 layanan), `cek_status.php` lacak status, `dashboard.php` panel admin (filter layanan + 6 KPI + pill + cari instan), `proses.php`/`edit.php`/`hapus.php`/`status.php` handler terpusat, `cetak.php` Surat Rekomendasi HTML siap-cetak; **status verifikasi** (`pending`/`approve`/`reject` + alasan + aturan 1x/3 bulan + mode TTD Kepala + `penandatangan`); sub-folder `mutasi/`/`numpanguji/`/`rubah_*` dihapus; sidebar PKB 5 item; role gate Staff.
- **Tata Usaha (`modules/umum/`)**: ±55 halaman `admin/` distandardkan Admin Workspace — helper `_tu.php` (`tu_badge`, `tu_cari_script`, `tu_aksi_hapus`), pencarian instan, badge status enum DB; **21 handler `proses_*`/`hapus_*`/`aksi_*` dihapus** (self-post + `?aksi=hapus` + `?aksi=kembalikan`).
- **Akses publik**: Terminal `tampil_*` + AJAX `get_kendaraan_*`, Parkir `tampil_*` + `daftar_kendaraan` (guard login dihapus, statistik `pk_count()` benar), Lalin index hero overlay + data CCTV nyata + footer branding dibersihkan; tombol **Login hanya di root `index.php`**; login/register redesign (register via WhatsApp); normalisasi branding → Dishub Fakfak.
- **Hardening keamanan** (detail: `../docs/AUDIT.md` + entri changelog 2026-12-06): prepared statement sisa SQLi (`get_trayek`, `get_pegawai`), hapus `bersihkanInput()`, API → `assets/config.php` + CORS whitelist env + kolom eksplisit, `key.php` → env `DISHUB_AUTH_KEYS`, session cookie `HttpOnly`/`Secure`/`SameSite=Lax` + `session_regenerate_id`, rate limit login 5x→60s, `sim_save_upload` upload barang/ANJAB, `$stmt->error` → `error_log`, hapus `pkb/forms/`, fix header injection `lalin/process_contact.php`.
- Verifikasi: `php -l` seluruh file yang diubah — 0 error.
</details>

<details>
<summary><strong>Detail Versi 3.12.2</strong> — Fix Headers Already Sent, Manajemen CCTV & Akses PKB Staff</summary>

Perbaikan inti pasca migrasi massal ke `views/layouts/admin_header.php`:

- **Headers already sent**: `lalin/tambah_video.php` & `edit_video.php` — `admin_header.php` yang di-include sebelum guard login/CSRF/POST menyebabkan `header("Location:")` gagal & `if (!$logged_in)` undefined; urutan diperbaiki (auth → CSRF → logika → layout). `dashboard/index.php` ditambah `sim_require_login` (Command Center tidak bisa dibuka tamu); audit seluruh file ber-`admin_header` — tidak ada `header()`/cek variabel setelah output HTML.
- **Manajemen CCTV**: `tambah_video.php` jadi 1 layar (form + preview hls.js + grid `video_cctv` + Edit/Hapus); `hapus_video.php` baru (`sim_require_login` + CSRF + prepared DELETE); `live.php` hapus kini wajib `csrf_verify_request()`; item publik `live.php`/`pkb/index.php` dihapus dari sidebar admin.
- **Akses PKB Staff**: `pkb/dashboard.php` role gate `['kepala','admin','staff']`; navbar PKB "Dashboard PKB" tampil untuk semua user login; `trainers.php` → Data Pegawai Admin Workspace + `tambah/edit_pegawai.php` kartu (kolom `username`/`password` dihapus — tidak ada di skema `pegawai_pkb`); `proses_*pegawai` pakai `sim_save_upload`; fix bug nama file acak `core/upload.php`.
</details>

<details>
<summary><strong>Detail Versi 3.12.1</strong> — Audit Menyeluruh, Admin Workspace & Transparansi</summary>

Perbaikan inti fondasi sistem:

- **Admin Workspace Terpadu**: `views/layouts/admin_header.php` + `admin_footer.php` — sidebar accordion per bidang, breadcrumb otomatis, badge role, auto-active menu (map 75+ file), filter tabel client-side; dipasang di ±100 halaman kerja tanpa double-header.
- **Command Center**: `modules/dashboard/index.php` statistik actionable lintas modul + grid modul kerja.
- **Portal Publik & Transparansi**: navbar global dirampingkan; `publik/transparansi.php` + `umum/transparansi.php` (open data real-time, BS5 nav-tabs + filter JS).
- **PKB**: `cetak.php` FPDF → HTML siap-cetak; restrukturisasi `_init.php` + handler terpusus (`pengajuan`/`cek_status`/`edit`/`hapus`/`cetak`); sub-folder usang dihapus.
- **Audit full-sweep**: guard `session_start()` di 73 file; standar Bootstrap 5.3.3; **CSRF rollout penuh** (±79 form + ±117 handler); helper `e()` anti-XSS; prepared statement ±35 file; `sim_require_login`/`sim_require_kepala` di ±200 handler; `sim_save_upload()` + `view_file.php` anti-traversal; ±75 file `umum/admin/` diperbaiki (SQLi, kolom salah, upload, redirect); link/404 & aset disinkronkan.
- Verifikasi: `php -l` seluruh file — 0 error.
</details>

## 📋 Changelog

### 2026-12-23 — Migrasi Arsitektur ke Laravel PHP MVC (root repo ini)

- **Aplikasi kini Laravel 13.49 + PHP 8.6** di root repo (`app/`, `config/`, `routes/`, `public/`); document root hanya `public/` (`app/`, `config/`, `routes/`, `.env` tidak dapat diakses browser). Kode PHP native lama diarsip di `legacy/` — file README ini adalah dokumentasi versi lama.
- **Cakupan modul**: seluruh `modules/` terpetakan ke MVC — publik (home, tentang, pegawai, courses, events, kontak, transparansi), PKB (pengajuan publik + dashboard antrean 6 layanan + cetak A4 + riwayat + CSV anti-formula-injection), terminal (armada realtime, petugas, laporan + cetak A4 landscape dengan dropdown pilih petugas & NIP), parkir (lokasi/kendaraan/petugas/pembayaran + laporan cetak), lalin (CCTV/ATCS + kontak), umum/tata usaha (surat, disposisi, SPT, kepegawaian, inventaris, absensi + 3 halaman cetak), pengaturan (testimoni/pelayanan, akun admin, audit log), API Flutter (11 endpoint JSON + `api.key` middleware).
- **Auth & RBAC**: login/logout/register vs tabel `admin` (bcrypt), session regenerate, rate limit login 5x/60s, `RoleMiddleware` (`kepala` untuk aksi Kepala), throttle pada form publik (`tambah-pelayanan`, `pengajuan`, kontak).
- **Hardening anti-tracking**: `SecurityHeaders` middleware (CSP, X-Frame-Options SAMEORIGIN, nosniff, Referrer-Policy, Permissions-Policy), `X-Powered-By` hilang (`expose_php=Off`), cookie session `HttpOnly`/`SameSite=Lax`, `APP_DEBUG=false` + halaman error 403/404/500 tanpa stack trace.
- **Keamanan data**: Eloquent/Query Builder berparameter untuk seluruh query (38 model, `$table` + `$timestamps=false` ke skema `dishub_sim` yang sama), Blade `{{ }}` escaping, `@csrf`/`@method('DELETE')` menggantikan pola GET+token, `AuditService` port `core/Audit.php`, upload foto validasi mime+`getimagesize`+nama acak, endpoint file ANJAB anti-traversal.
- **Verifikasi**: `php artisan route:list` — 231 route tanpa error; `php -l` seluruh `app/`+`routes/` 0 error; `view:cache` semua Blade kompilasi; smoke test live — login admin, 19 halaman kunci (dashboard, laporan/cetak terminal dengan `petugas_id` → nama+NIP benar, parkir, PKB cetak, umum admin, pengaturan, lalin) semua HTTP 200; API `/api/ping` 401 tanpa key, 200 dengan `X-API-Key`.

### 2026-12-23 — Fix Sinkronisasi `petugas_id` Cetak Laporan Terminal

- **`modules/terminal/laporan.php`** — tombol **Cetak Laporan** sebelumnya membawa `petugas_id` dari GET server-side, sehingga memilih petugas di dropdown tanpa klik "Tampilkan" tetap mengirim `petugas_id=0` dan blok tanda tangan kosong. Kini tautan `cetak_laporan.php` dibangun ulang via JavaScript (`URLSearchParams`) setiap kali `bulan`/`tahun`/`asal_terminal`/`petugas_id` berubah — `href` selalu sinkron dengan pilihan dropdown.
- **`modules/terminal/cetak_laporan.php`** — sudah valid (dari entri sebelumnya): `petugas_id` `(int)` + prepared statement ke tabel `petugas`, blok ttd menampilkan jabatan/terminal, nama tebal bergaris bawah, dan NIP.
- Diverifikasi live: pilih "ABDUL MUTI RUMADAN" → `href` berubah ke `petugas_id=4` tanpa submit; halaman cetak menampilkan "Pengawas Angkutan dan Terminal / Terminal Thumburuni / ABDUL MUTI RUMADAN / NIP. 197003062006051002".
- `php -l` kedua file — 0 error.

### 2026-12-23 — Standardisasi Fitur Cetak Laporan Lintas Modul

- **`modules/terminal/laporan.php`** — tambah dropdown **Pilih Petugas** (dari tabel `petugas`, menampilkan nama + jabatan, default "Semua / Pilih Petugas") di form filter rekap; `petugas_id` ikut terkirim ke URL cetak bersama `bulan`/`tahun`/`asal_terminal`.
- **`modules/terminal/cetak_laporan.php`** — ditulis ulang: kop resmi Dishub Fakfak, `@page A4 landscape`, border tabel tegas, baris Total Pendapatan, blok tanda tangan kanan-bawah (jabatan + terminal, nama tebal bergaris bawah, NIP, tanggal cetak) dengan fallback `________________` bila petugas belum dipilih; tombol Cetak/Kembali pakai `.no-print`; `petugas_id` divalidasi `(int)` + prepared statement.
- **`modules/parkir/cetak_laporan.php`** — ditulis ulang dengan standar sama: kop + alamat Dishub, `@page A4 landscape`, tanggal cetak, fallback nama/NIP/jabatan petugas (`petugas_parkir`), baris Total Pendapatan di `tfoot`, tombol `.no-print` + link Kembali ke `laporan.php`.
- **`modules/pkb/cetak.php`** — surat rekomendasi (6 layanan): `@page A4 portrait`, fallback `________________` untuk nama/NIP penandatangan kosong, tanggal "Fakfak, …" di blok tanda tangan, tombol Kembali ke dashboard, `.no-print`.
- **`modules/umum/admin/cetak_absensi.php`** — fix XSS (`$_POST['tanggal']` di-escape), guard `IN ()` kosong bila tidak ada pegawai dipilih, `$_POST['status_*']` aman dari undefined key, `lang="id"`.
- **`modules/umum/admin/cetak_inventaris.php`** — variabel POST dijamin terdefinisi (GET tidak lagi memicu warning), fallback blok tanda tangan + tanggal cetak, empty-state tabel.
- **`modules/umum/admin/cetak_laporan_absensi.php`** — `$tanggal`/`$riwayat_absensi` aman untuk GET, `pangkat`/`nip` di-`e()`, empty-state, `lang="id"`.
- Audit menyeluruh: 6 file `cetak_*.php` + pemicu cetak di `parkir/laporan.php`, `pkb/cetak.php`; modul `lalin` tidak memiliki halaman cetak. Semua memakai `sim_require_login`, prepared statement, `(int)`/`ctype_digit` validation, dan `e()`.
- `php -l` 7 file — 0 error.

### 2026-12-23 — Polish Tampilan Halaman Beranda
- **`assets/css/main.css`** — fix bug variabel `--accent-color-rgb` yang salah warna (hijau `95,207,128` → biru `24,151,255`; sebelumnya semua aksen `rgba()` tampil hijau tidak konsisten dengan `--accent-color` biru); overlay hero diganti gradien gelap untuk kontras teks; tipografi hero dirapikan (ukuran, letter-spacing, text-shadow, lebar paragraf).
- **Section Layanan** — `.features-item` dirapikan jadi kartu vertikal konsisten (sebelumnya CSS template bentrok: flex baris + ikon block + padding ganda); hover lift + shadow seragam.
- **Kartu testimoni** (`courses` & `trainers-index`) — border-radius, overflow hidden, rasio gambar tetap (`object-fit: cover`), hover lift.
- **`index.php`** — copy section Inggris → Indonesia ("Services"→"Layanan Unggulan", "Quotes"→"Testimoni"/"Apa Kata Masyarakat"); kartu "Coming Soon" diganti "Transparansi Data" (link nyata); link mati `href="#"` (Read More/Learn More) → `modules/publik/about.php`.
- **`views/layouts/header.php`** — `lang="en"`→`id`; CSS dimuat dengan `?v=filemtime` (cache-busting otomatis).
- Verifikasi: `php -l` 0 error; render live OK; impeccable detector 0 temuan.

### 2026-12-06 — Audit Keamanan Menyeluruh & Perbaikan Lintas Modul

Audit keamanan forensik seluruh repositori — detail lengkap per file ada di `../docs/AUDIT.md`. Perbaikan inti:

- **SQLi & kredensial**: sisa interpolasi `get_trayek`/`get_pegawai` → prepared statement; `bersihkanInput()` dihapus; `modules/api/*` (8 endpoint) → kredensial dari `assets/config.php` (`.env`), bukan hardcoded; `SELECT *` → kolom eksplisit (least-privilege).
- **Kebocoran data**: `key.php` → env `DISHUB_AUTH_KEYS`; CORS API `*` → whitelist `DISHUB_API_ALLOWED_ORIGINS`; `die()` yang bocorkan error → `error_log()` + respons generik; `modules/pkb/forms/` (mail yatim) dihapus; header injection `lalin/process_contact.php` ditutup.
- **Auth & sesi**: session cookie `HttpOnly`/`Secure`/`SameSite=Lax` + `session_regenerate_id` pasca-login; rate limit login 5x gagal → kunci 60 detik.
- **Upload**: ANJAB/barang → `sim_save_upload()` (nama file acak, validasi MIME, max 5MB).
- **UX navigasi**: helper `sim_safe_return_url()` (anti-open-redirect) diterapkan di 30+ file — tombol "Kembali"/"Batal" memakai `$returnUrl` + `history.back()`; `pengelolaan.php` dirapikan (kontrol satu baris, thumbnail `alt`/`lazy`/`onerror`).
- `php -l` seluruh file yang diubah — 0 error.

### 2026-12-06 — Fitur Lanjutan: Audit Log, Riwayat Nomor Uji PKB & Ekspor CSV

- **Audit log aktivitas** — tabel `audit_log` (idempotent) + helper `sim_audit_log()` di `core/Audit.php`; aksi penting tercatat otomatis: PKB (status/ttd/CRUD permohonan), Tata Usaha (disposisi, surat, peminjaman/pengembalian inventaris), Pengaturan (manajemen akun, testimoni). Halaman viewer baru `modules/pengaturan/audit_log.php` (khusus admin/Kepala) dengan filter modul, aksi, dan kata kunci; menu "Audit Log" ditambahkan di grup Sistem sidebar.
- **Riwayat kronologis nomor uji PKB** — helper `pkb_riwayat_nouji()` di `modules/pkb/_init.php` menggabungkan 6 tabel (`mutasi_masuk/keluar`, `numpanguji_masuk/keluar`, `rubah_bentuk`, `rubah_sifat`) dengan normalisasi nomor uji (kapital & tanpa spasi), menampilkan tanggal, status, alasan, penandatangan, dan info kelayakan aturan 3 bulan. Modal "Riwayat" tersedia di `dashboard.php` dan `cek_status.php`; halaman `modules/pkb/riwayat.php` untuk lookup langsung.
- **Ekspor CSV terfilter** — `sim_csv_export()` (anti formula-injection, UTF-8 BOM) dipakai di `modules/pkb/dashboard.php` (`?ekspor=csv`, mengikuti filter status/layanan) dan `modules/umum/admin/laporan.php`; header `Content-Type: text/csv` + `Content-Disposition` attachment.
- **Auth guard** — `sim_require_login()`/`sim_require_kepala()` ditambahkan ke handler yang belum terproteksi: `pkb/proses.php`, `pkb/status.php`, `pengaturan/proses.php`, `pengaturan/panel.php`, `pengaturan/edit_admin.php`, `pengaturan/hapus_admin.php`, dan handler mutasi `umum/admin/` (`pinjam_barang`, `peminjaman`, `tambah_*`/`edit_*` disposisi/surat/pengawasan/barang).
- File baru: `core/Audit.php`, `modules/pengaturan/audit_log.php`, `modules/pkb/riwayat.php`. File diubah: `pkb/_init.php`, `pkb/dashboard.php`, `pkb/cek_status.php`, `pkb/status.php`, `pkb/hapus.php`, `pkb/edit.php`, `pkb/pengajuan.php`, `pkb/proses.php`, `umum/admin/_tu.php`, `umum/admin/laporan.php`, `umum/admin/pinjam_barang.php`, `umum/admin/peminjaman.php`, `umum/admin/tambah_*`/`edit_*` (disposisi, surat, pengawasan, barang), `pengaturan/panel.php`, `pengaturan/edit_admin.php`, `pengaturan/hapus_admin.php`, `pengaturan/proses.php`, `views/layouts/admin_header.php`.
- `php -l` seluruh file — 0 error; uji live: halaman audit log 200, ekspor CSV PKB mengembalikan `text/csv` valid tanpa warning.

### 2026-12-06 — Perbaikan Hasil Uji Browser (Playwright)

- **`index.php`** — typo hero "Kabupten" → "Kabupaten".
- **`views/layouts/admin_header.php`** — tambah `<link rel="icon">` favicon (menghilangkan 404 `/favicon.ico` di seluruh halaman Admin Workspace).
- Diverifikasi live: login `admin` OK, seluruh menu navbar + sidebar Admin Workspace HTTP 200, counter statistik animasi normal (62 pegawai, 8 pelayanan, 4 inventaris), 0 error console.

> Laporan audit keamanan lengkap (temuan, status per kategori, sisa hutang): **`../docs/AUDIT.md`**.

---

## 👥 Pengembang

**Bot Hunting Company Limited**

- 🌐 [Website](https://bot-hunting.vercel.app)
- 📱 [TikTok](https://www.tiktok.com/@bot.hunting)
- 💻 [GitHub](https://github.com/BotHunting)

## ☕ Dukungan

Dukung pengembangan project ini melalui: [Trakteer](https://trakteer/hunty/tip)

---

*Dikembangkan dengan ❤️ oleh Bot Hunting Company Limited*
