# 🚦 SIM Dishub (Sistem Informasi Manajemen Dinas Perhubungan)

Sistem informasi berbasis web untuk pengelolaan layanan transportasi dan administrasi Dinas Perhubungan Kabupaten Fakfak.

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
│   ├── pkb/                # Pengujian kendaraan (mutasi/, numpanguji/, rubah_*/)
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

## 🧭 Tentang Aplikasi
SIM Dishub adalah platform terintegrasi untuk mengelola:
- Layanan transportasi & perparkiran
- Sistem ATCS (Area Traffic Control System)
- Administrasi internal & kepegawaian
- Manajemen dokumen & pelaporan
- Sistem peminjaman inventaris

## 💻 Teknologi
- **Backend:** PHP Native
- **Database:** MySQL
- **Frontend:** Bootstrap & JavaScript
- **Storage:** Google Drive API
- **Server:** Apache/Nginx

## 🎯 Fitur Utama
1. **Administrasi Umum**
   - Manajemen pegawai
   - Disposisi surat
   - Pengelolaan inventaris
   - Sistem absensi

2. **Layanan Transportasi**
   - Manajemen terminal
   - Sistem perparkiran
   - Pengujian kendaraan
   - Manajemen lalu lintas

3. **Sistem Monitoring**
   - CCTV monitoring
   - ATCS control
   - Laporan realtime
   - Statistik & grafik

## 📚 Riwayat Versi

### Versi 3.x
| Versi | Fitur Utama |
|-------|-------------|
| 3.12.1 | **Audit & perbaikan menyeluruh + Unified Admin Workspace** — detail di bawah |
| 3.12 | Restrukturisasi total ke struktur modular (`config/`, `core/`, `modules/`, `views/`) + hardening keamanan C1–C6 |
| 3.11 | - Refactoring modul PKB (Mutasi, Numpang Uji) ke dashboard terpadu<br>- Peningkatan keamanan (Prepared Statements)<br>- Konsolidasi koneksi database & perbaikan UI |
| 3.10 | - Fitur nodin PKB<br>- Tabel rekom PKB<br>- Perbaikan UI PKB |
| 3.9  | - Migrasi ke config.php<br>- Sistem CCTV |
| 3.8  | - Integrasi Google Drive |
| 3.7  | - Link Anjab<br>- Captcha layanan |
| 3.6  | - Upgrade UI umum |
| 3.5  | - Sistem testimoni<br>- Hash password |
| 3.4  | - Upgrade modul parkir |
| 3.3  | - Upgrade terminal<br>- Data armada realtime |
| 3.2  | - Sistem peminjaman |
| 3.1  | - Fix absensi & grafik |
| 3.0  | - Upgrade UI/UX major |

#### Detail Versi 3.12.1 — Audit Menyeluruh, Admin Workspace & Transparansi

**1. Layout Admin Workspace Terpadu (`views/layouts/admin_header.php` + `admin_footer.php`)**
- Sidebar gelap collapsible (desktop) / drawer mobile dengan **accordion seragam per bidang**: Command Center, Tata Usaha (7 sub-menu), PKB, Terminal, Parkir, Lalu Lintas, Sistem (khusus `Kepala`/`admin`).
- Topbar: breadcrumb otomatis 3 level (`Beranda / Bidang / Halaman`), badge role, nama user, tombol **Portal Publik** & **Logout**.
- **Auto-active sidebar**: deteksi URL (`PHP_SELF`) + map 75+ nama file → sub-menu aktif, accordion induk otomatis `show`.
- **Filter tabel client-side**: kotak cari otomatis di atas setiap `table.table` (tanpa reload).
- Terapat ke **±100 halaman kerja petugas** di `umum/admin/*`, `pkb/*`, `terminal/*`, `parkir/*`, `lalin/*`, `pengaturan/*` — tanpa double-header; halaman publik & handler (`proses_*`, `get_*`, `cetak_*`) tidak tersentuh.

**2. Command Center (`modules/dashboard/index.php`)**
- Ditulis ulang: statistik *actionable* lintas modul (Pelayanan Pending, Disposisi Belum Selesai, Peminjaman Aktif, Pengajuan PKB) + tombol "+ Tambah Data Cepat" + grid modul kerja.
- `modules/dashboard/dashboard.php` dipertahankan sebagai shim redirect.
- Fix 404: folder `modules/dashboard/` sempat kosong — `index.php` dibuat ulang dan link navbar global/login diselaraskan.

**3. Portal Publik & Transparansi**
- **Navbar global** (`views/layouts/header.php`): dirampingkan → Beranda, Layanan Publik (dropdown 5 modul), Transparansi Data, Profil & Kontak; tombol kanan dinamis Login/Dashboard Kerja/Logout.
- **`modules/publik/transparansi.php`** (baru): open data real-time — kepegawaian per bidang, statistik layanan 14 kategori, statistik PKB, lokasi parkir, jumlah CCTV.
- **`modules/umum/transparansi.php`** (baru): data publik TU — counter real-time (`data-purecounter-end`), pegawai per bidang, struktur jabatan + tautan Anjab (handle URL Google Drive vs file lokal, `is_file()` anti-404), inventaris, rekap status — dalam **Bootstrap 5 nav-tabs + filter JS**.
- **`modules/umum/index.php`**: typo "Kabupten"→"Kabupaten"; navbar umum → 3 menu (Beranda, Layanan Masyarakat, Data Publik); `pelayanan.php` kini publik sebagai papan cek status layanan.

**4. Modul PKB — cetak & navigasi**
- `cetak.php` FPDF → **halaman HTML "Surat Rekomendasi"** siap-cetak (kop Dishub Fakfak, `@media print`, tanda tangan dari tabel `admin`) — pola sama dengan `parkir/cetak_laporan.php`; folder `pkb/fpdf/` dihapus.
- Live CCTV dikeluarkan dari modul PKB (navbar, footer, index).
- Role-aware navbar PKB: `Kepala`/`admin` → Dashboard PKB, `Staff` → Admin Workspace (sebelumnya semua user login melihat link yang berujung 403).

**5. Sinkronisasi menu antar modul**
- Tombol **Admin Workspace** konsisten di navbar terminal, parkir (+`navbar.php`), lalin, umum, pkb — tamu tetap melihat menu publik, petugas melihat pintu kerja.
- `umum/admin/header.php` & `footer.php` kini delegasi ke layout terpadu → seluruh ±70 halaman admin warisan langsung memakai sidebar.

**6. Audit & Perbaikan Menyeluruh (full-sweep)**

Rangkaian audit end-to-end pada seluruh modul (`umum`, `terminal`, `parkir`, `pkb`, `lalin`, `dashboard`, `pengaturan`, `auth`, `publik`, `api`, `views/`, `core/`). Semua file PHP lolos `php -l` (0 syntax error).

**6.1 Sesi & Bootstrap**
- 73 file / 77 pemanggilan `session_start()` dibungkus guard `session_status() === PHP_SESSION_NONE` → **0 Notice** "session already active".
- Standarisasi **Bootstrap 5.3.3** di seluruh modul internal; migrasi atribut BS4→BS5 (`data-toggle`→`data-bs-toggle`, `ml/mr`→`ms/me`, `badge-pill`, `form-control-file`, dll.).

**6.2 Keamanan**
- **CSRF rollout penuh**: `csrf_field()` di ±79 form POST, `csrf_verify()`/`csrf_verify_request()` di ±117 handler; link hapus membawa `?csrf_token=`; `core/Csrf.php` auto-load via `assets/config.php`.
- **XSS**: helper global `e()` (`htmlspecialchars` ENT_QUOTES) diterapkan ke output DB di puluhan file.
- **SQLi**: prepared statement/cast `intval`/`ctype_digit` di ±35 file, termasuk `cetak_absensi.php` (`id IN (...)`), `sdm.php` (whitelist `sort`), dan semua `INSERT`/`UPDATE` di `modules/umum/admin/` (`tambah_disposisi`, `tambah_surat`, `tambah_pengawasan`, `edit_bidang`, dll.).
- **Auth guard**: `sim_require_login()`/`sim_require_kepala()` di ±200 handler tulis; registrasi admin dikunci khusus Kepala; endpoint `modules/api/` wajib `X-API-Key` (`DISHUB_API_KEY`).
- **Upload**: `sim_save_upload()` (whitelist ekstensi + `getimagesize()` + nama acak); `view_file.php` anti path-traversal (`basename` + `realpath` confinement); `unlink()` file lama aman via `basename()`.
- **Perbaikan bug injeksi script**: kode `require_once Csrf.php` + `csrf_verify()` yang bocor sebagai teks di `terminal/info_terminal.php` & `parkir/info_parkir.php` dikembalikan ke blok `<?php`.
- **`csrf_field()` sebelum loader**: 5 file terminal (`form_tambah_kendaraan_masuk/keluar`, `tambah_petugas`, `tambah_terminal`, `register`) kini me-load `core/Csrf.php` eksplisit — memperbaiki fatal "Call to undefined function csrf_field()".

**6.3 Path, link & aset (zero broken link/404)**
- Semua `include`/`require` diverifikasi resolve; redirect `header("Location:")` dan `action` form disinkronkan.
- Link mati diperbaiki: `hapus_testimoni.php` + `proses_hapus_testimoni.php` **dibuat baru**; `hapus_spt.php`→`hapus_pengawasan.php`; `fetch_kendaraan_masuk.php` (referensi mati) dihapus dari `parkir/info_parkir.php`; typo `unmpanguji/`→`numpanguji/`; `cctv/`→`../lalin/live.php`; `index.html`→`index.php` di footer PKB & breadcrumb.
- **File edit baru**: `edit_numpanguji_masuk/keluar.php`, `edit_rubah_bentuk.php`, `edit_rubah_sifat.php` (tombol Edit dashboard sebelumnya mati); `hapus_parkir.php` dibuat baru.
- Aset: `images/`→`assets/img/`, `css/bootstrap.min.css`→`assets/vendor/`, `style.css` disalin ke `terminal/` & `parkir/`, referensi `admin/lib/spt/`→`file_google_drive`.

**6.4 Perbaikan CRUD `modules/umum/admin/` (75 file)**
- **Disposisi/Surat/SPT**: INSERT interpolasi → prepared statement; kolom salah (`id_disposisi`, `file_upload`) → `id`, `file_google_drive`; redirect `error.php` (404) → halaman list yang benar.
- **Pengelolaan/Inventaris**: upload foto opsional + whitelist ekstensi + `mkdir`; `edit_barang.php` kini mengarah ke `proses_edit_barang.php` (upload foto sebelumnya tidak pernah tersimpan); `bind_param` tipe enum `kondisi` diperbaiki.
- **Peminjaman**: `proses_kembalikan.php` (UPDATE via GET) kini wajib CSRF; redirect setelah pinjam diperbaiki.
- **Jabatan**: link anjab filename → `view_file.php?file=`; `upload_file.php` trailing-slash bug + sanitasi nama file diperbaiki.
- **Laporan**: redirect `hapus_laporan.php` ke `laporan.php` (sebelumnya `pengelolaan.php`); guard `$_GET['id']`; error SQL tidak lagi bocor ke URL.
- Upload dirs auto-`mkdir`: `templates/anjab/`, `templates/pengelolaan/`, `admin/lib/{disposisi,surat,spt}/`.

**6.5 Modul PKB (`modules/pkb/`) - restrukturisasi total**
- **`_init.php`**: bootstrap bersama (config + auth + CSRF + `pkb_count()`); 31 file dimigrasi, boilerplate `session_start`/include dihapus.
- **Alur publik 1-pintu**: `pengajuan.php` (wizard 3 langkah untuk 6 layanan: mutasi/numpang uji masuk-keluar, rubah bentuk/sifat) dan `cek_status.php` (lacak via Nomor Uji/Kendaraan, UNION lintas tabel, prepared statement).
- **`dashboard.php`**: panel admin khusus role `Kepala`/`admin` (403 untuk role lain) — statistik real-time, antrean terbaru UNION 6 tabel, aksi Edit/Hapus (CSRF)/Cetak PDF.
- **Handler terpusat baru**: `edit.php` (edit 6 layanan), `hapus.php` (hapus + `csrf_verify_request`), `cetak.php` (Surat Rekomendasi PDF via FPDF dari data DB; library dipindah ke `pkb/fpdf/`).
- **Sub-folder usang dihapus**: `mutasi/`, `numpanguji/`, `rubah_bentuk/`, `rubah_sifat/` — seluruh link di `index.php`, `courses.php`, `dashboard.php` diarahkan ke file root baru.
- **Keamanan**: SQLi `LIKE '%$search%'` diperbaiki di 4 file pencarian; link hapus GET kini wajib `csrf_token`; pagination `LIMIT` langsung di SQL.
- **Navigasi & identitas**: navbar PKB dirampingkan 5 menu (Beranda, Ajukan Rekomendasi, Cek Status, Live CCTV, Login Petugas/Dashboard Admin); branding "UPT PKB Gresik" → "UPT PKB" / Dishub Fakfak; statistik `index.php` via `pkb_count()`.
- **Auth**: `modules/auth/login.php` kini menyimpan `$_SESSION['rules']` dan mendukung `?redirect=` aman; `modules/dashboard/dashboard.php` menampilkan menu "Admin PKB" untuk role admin/Kepala.

### Versi 2.x
| Versi | Fitur Utama |
|-------|-------------|
| 2.13-2.10 | - Perbaikan kode<br>- Sistem absensi<br>- Laporan SDM |
| 2.9-2.7 | - Modul kepegawaian<br>- Sistem parkir<br>- CCTV & ATCS |
| 2.6-2.4 | - Upload file<br>- Rules sistem<br>- Integrasi WhatsApp |
| 2.3-2.0 | - Layanan admin<br>- Auto-refresh data<br>- Sistem laporan |

### Versi 1.x
- Fitur dasar sistem
- Tabel database awal
- Navigasi dasar

## 👥 Pengembang
**Bot Hunting Company Limited**
- 🌐 [Website](https://bot-hunting.vercel.app)
- 📱 [TikTok](https://www.tiktok.com/@bot.hunting)
- 💻 [GitHub](https://github.com/BotHunting/sim_dishub)

## ☕ Dukungan
Dukung pengembangan project ini melalui:
[Trakteer](https://trakteer/hunty/tip)

---
*Dikembangkan dengan ❤️ oleh Bot Hunting Company Limited*
