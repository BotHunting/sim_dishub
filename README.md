# SIM Dishub

<p align="center">
  <strong>Sistem Informasi Manajemen — Dinas Perhubungan</strong><br>
  Platform digital terpusat untuk administrasi, transportasi, dan pelayanan publik Dishub.
</p>

<p align="center">
  <a href="https://github.com/BotHunting/sim_dishub"><img src="https://img.shields.io/badge/GitHub-BotHunting%2Fsim__dishub-181717?logo=github&logoColor=white" alt="GitHub repository"></a>
</p>

<p align="center">
  <a href="docs/ARCHITECTURE.md"><img src="https://img.shields.io/badge/docs-architecture-2ea44f" alt="Architecture docs"></a>
  <a href="docs/PRD.md"><img src="https://img.shields.io/badge/docs-PRD-blue" alt="PRD docs"></a>
  <a href="docs/AUDIT.md"><img src="https://img.shields.io/badge/docs-audit-orange" alt="Audit docs"></a>
  <a href="CHANGELOG.md"><img src="https://img.shields.io/badge/history-changelog-blueviolet" alt="Changelog"></a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.6-777BB4?logo=php&logoColor=white" alt="PHP 8.6">
  <img src="https://img.shields.io/badge/MySQL-dishub_sim-4479A1?logo=mysql&logoColor=white" alt="MySQL dishub_sim">
  <img src="https://img.shields.io/badge/Architecture-MVC-brightgreen" alt="MVC">
  <img src="https://img.shields.io/badge/White--label-multi--daerah-success" alt="White-label">
</p>

SIM Dishub adalah aplikasi **Laravel 13 + PHP 8.6** hasil migrasi penuh dari
PHP native ke arsitektur **MVC**, memakai skema database `dishub_sim` yang
sama (model Eloquent memetakan tabel existing). Dirancang **white-label
multi-daerah** — identitas instansi (nama dinas, alamat, kontak, logo, zona
waktu) dikelola lewat halaman **Identitas Website** tanpa mengubah kode,
sehingga dapat dipakai Dishub kabupaten/kota mana pun.

> Kode lama (PHP native) diarsip di [`legacy/`](legacy/) — referensi port,
> bukan aplikasi aktif.

---

## ✨ Fitur Unggulan

| Fitur | Keterangan |
|---|---|
| 🏛️ **White-label multi-daerah** | Identitas website & instansi (nama, kontak, logo, favicon, zona waktu, kop cetak) dikelola via `/pengaturan/identitas` — satu kode untuk semua Dishub |
| 🧩 **8 modul terintegrasi** | Publik, PKB, Terminal, Parkir, Lalin/ATCS, Tata Usaha, Pengaturan, API |
| 🛡️ **RBAC & audit trail** | Role `Kepala`/`Staff`, middleware `auth`+`kepala`+`api.key`, `SecurityHeaders`, dan `audit_log` untuk seluruh mutasi |
| 🖨️ **Cetak A4 siap pakai** | Surat rekomendasi PKB, laporan terminal/parkir, lembar absen, inventaris — kop dinamis dari `$instansi` |
| ⚡ **Operasional real-time** | Live clock per detik di form armada/pembayaran, counter statistik aktual di beranda, pencarian instan & combobox Tom Select |
| 📱 **API untuk Flutter** | 11 endpoint JSON `/api/*` (read/tambah/get) dengan autentikasi `X-API-Key` |
| 🔙 **Navigasi aman** | Helper `safe_return_url()` — semua tombol Kembali tervalidasi (anti open-redirect & loop) |

## 🧭 Modul & Cakupan

Route didefinisikan per modul di [`routes/modules/*.php`](routes/modules/) (di-load otomatis oleh [`routes/web.php`](routes/web.php)):

| File route | Modul | Cakupan |
|---|---|---|
| [`publik.php`](routes/modules/publik.php) | Publik | home, tentang, pegawai, courses, events, kontak, transparansi, get_jabatan |
| [`pkb.php`](routes/modules/pkb.php) | PKB | pengajuan publik, cek-status, riwayat, dashboard antrean 6 layanan, cetak A4, CSV, pegawai |
| [`terminal.php`](routes/modules/terminal.php) | Terminal | armada masuk/keluar, petugas, terminal CRUD, info, laporan + cetak A4, pengaturan biaya, kontak, AJAX `get_*` |
| [`parkir.php`](routes/modules/parkir.php) | Parkir | lokasi/kendaraan/petugas CRUD, pembayaran retribusi, info, daftar parkir, laporan + cetak A4, tarif |
| [`lalin.php`](routes/modules/lalin.php) | Lalin | CCTV/ATCS embed, live, layanan, kontak, tentang ATCS |
| [`umum.php`](routes/modules/umum.php) | Tata Usaha | surat, disposisi, SPT/pengawasan, kepegawaian, inventaris & peminjaman, lembar absen cetak, cetak A4, ekspor CSV |
| [`pengaturan.php`](routes/modules/pengaturan.php) | Pengaturan | identitas website (white-label), menu layanan & testimoni, akun admin, audit log |
| [`api.php`](routes/api.php) | API Flutter | 11 endpoint JSON (`/api/*`) — wajib `X-API-Key` / `?key=` |

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 13.x, PHP 8.6 |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons, Tom Select (self-hosted), vanilla JS |
| Database | MySQL / MariaDB — `dishub_sim` (39+ tabel, skema existing) |
| Session & Cache | Driver `file` — tidak menyentuh tabel `sessions`/`cache` |
| API | REST-ish JSON untuk aplikasi Flutter (`X-API-Key`) |
| Integrasi | Google Drive (link lampiran), WhatsApp (`wa.me`) |

## 🚀 Menjalankan

```sh
# PHP Laragon tidak ada di PATH — set dulu:
$env:PATH = "C:\laragon\bin\php\php-8.6-nts-Win32-vs18-x64;$env:PATH"

php artisan serve --port=8899
```

Login default: `admin` / `admin123` (tabel `admin`, bcrypt — kompatibel
dengan hash lama). **Ganti password di produksi.**

## 🔐 Hardening Keamanan

- **Anti-tracking**: `SecurityHeaders` middleware — CSP, `X-Frame-Options:
  SAMEORIGIN`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`;
  `X-Powered-By` nonaktif; `APP_DEBUG=false` + error page 403/404/500.
- **Session/cookie**: `HttpOnly`, `SameSite=Lax`, regenerasi session saat
  login/logout.
- **Rate limit**: login 5x/60s (`RateLimiter`), form publik `throttle:10,1`.
- **RBAC**: middleware `auth` + `kepala` (`rules === 'Kepala'`); aksi
  hapus admin & identitas website khusus Kepala.
- **API**: `ApiKeyMiddleware` (`hash_equals` vs `DISHUB_API_KEY` di `.env`).
- **Output**: Blade `{{ }}` escaping; CSV export anti formula-injection.
- **Upload**: validasi mime + `getimagesize` + nama acak; file ANJAB/PDF
  disajikan lewat controller ber-auth dengan proteksi traversal.
- **Navigasi**: `safe_return_url()` menolak URL eksternal, `javascript:`,
  traversal, dan redirect loop.
- **Audit**: `App\Services\AuditService` → tabel `audit_log` untuk seluruh
  mutasi data.

## 📁 Struktur Proyek

```
app/
├── Http/Controllers/   # 64 controller per modul (Publik, Pkb, Terminal,
│                       # Parkir, Lalin, Umum, Umum\Admin, Pengaturan, Api, Auth)
├── Http/Middleware/    # SecurityHeaders, RoleMiddleware (kepala), ApiKeyMiddleware
├── Models/             # 39 model Eloquent → tabel dishub_sim existing
├── Services/           # AuditService, PkbService, TerminalService, TataUsahaService
└── Support/helpers.php # safe_return_url() — sanitasi URL kembali global
resources/views/        # 132 Blade view; layouts.public & layouts.admin
routes/modules/         # route per modul (di-load routes/web.php)
routes/api.php          # endpoint JSON /api/*
database/migrations/    # migrasi skema baru (skema existing tidak diubah langsung)
public/                 # document root: index.php, assets/, uploads/
docs/                   # ARCHITECTURE.md, PRD.md, AUDIT.md
legacy/                 # arsip codebase PHP native (referensi port)
CHANGELOG.md            # riwayat lengkap perbaikan & pembaruan
```

## 📚 Dokumentasi

| Dokumen | Isi |
|---|---|
| [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) | Arsitektur Laravel 13, konvensi, pola request, deviasi yang diketahui |
| [`docs/PRD.md`](docs/PRD.md) | Product requirements v2.0 — fitur, persona, non-fungsional, struktur DB |
| [`docs/AUDIT.md`](docs/AUDIT.md) | Audit keamanan & kualitas (Laravel + arsip audit legacy) |
| [`CHANGELOG.md`](CHANGELOG.md) | Riwayat lengkap perbaikan & pembaruan sistem |
| [`AGENTS.md`](AGENTS.md) | Panduan untuk AI agent — aturan wajib, struktur, peran agen |
| [`SECURITY.md`](SECURITY.md) | Kebijakan pelaporan kerentanan |

## 📝 Catatan Migrasi

- Model Eloquent tanpa `$fillable`/`$guarded` — controller memakai
  `forceFill()`/`DB::table()` (perilaku setara query lama).
- `key.php` lama (kunci hardcoded) sengaja tidak dimigrasi — digantikan
  `DISHUB_API_KEY` + middleware.
- Endpoint `get_*`/`read_*`/`tambah_*` API mempertahankan kontrak response
  legacy (scalar JSON, `{"error":...}` HTTP 200).
- Sebagian link hapus warisan masih GET + `?csrf_token=` (token sesi,
  kompat link lama); form baru memakai `@method('DELETE')`.
- Upload runtime lama disalin ke `storage/app/umum/templates` dan
  `public/assets/uploads/` + `public/assets/img/`.

## ✅ Verifikasi

```sh
php artisan route:list      # ±236 route
php artisan view:cache      # kompilasi semua Blade
php artisan config:clear
php -l app/... routes/...   # lint
```

Smoke test live (login `admin`): dashboard, laporan + cetak terminal/parkir
(A4 landscape, blok ttd petugas+NIP), PKB dashboard/cetak/riwayat, umum
admin (surat/disposisi/inventaris/lembar absen/cetak), pengaturan, lalin
CCTV — semua HTTP 200.

---

<p align="center">
  <sub>SIM Dishub — Dinas Perhubungan Kabupaten Fakfak · white-label multi-daerah</sub>
</p>
