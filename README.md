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