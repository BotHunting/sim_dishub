# Panduan Kontribusi — SIM Dishub

Terima kasih telah berminat berkontribusi pada SIM Dishub. Dokumen ini
merangkum alur kerja, konvensi kode, dan standar pull request.

> Sebelum mulai, baca dulu [`AGENTS.md`](AGENTS.md) (aturan wajib untuk
> contributor & AI agent), [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md)
> (peta modul), dan [`docs/AUDIT.md`](docs/AUDIT.md) (status audit
> keamanan). Untuk laporan bug keamanan, **jangan** buat issue publik —
> ikuti [`SECURITY.md`](SECURITY.md).

## Persiapan Environment

1. **Stack**: PHP Native (tanpa framework) + MySQL + Bootstrap 5.
   Direkomendasikan XAMPP/Laragon atau `php -S localhost:8000`.
2. **Database**: import `database/dishub_sim.sql` ke MySQL
   (nama database: `dishub_sim`).
3. **Environment**: salin `.env.example` → `.env`, isi kredensial DB dan
   minimal `DISHUB_API_KEY` acak. Jangan pernah commit `.env`.
4. **Akses**: `http://localhost/sim_dishub/` atau document root folder ini.
   Folder upload (`assets/img/`, `modules/umum/templates/`,
   `modules/umum/admin/lib/`) harus writable.

## Struktur Proyek

```text
config/      Konfigurasi terpusat (.env loader, koneksi mysqli)
core/        Helper inti: auth, CSRF, upload, API key, audit log
modules/     Satu folder per modul (auth, dashboard, publik, umum,
             terminal, parkir, pkb, lalin, pengaturan, forms, api)
views/       Layout publik bersama (header/footer/admin workspace)
assets/      CSS/JS/gambar + vendor bersama (satu-satunya copy)
database/    Dump skema `dishub_sim.sql` — JANGAN diedit langsung
docs/        PRD, arsitektur, dan laporan audit
```

File `koneksi.php`/`config.php` di dalam modul adalah **shim** ke
`config/database.php` — pertahankan pola ini.

## Aturan Kode (wajib)

- **Prepared statement** untuk semua query yang menyentuh input user
  (`$koneksi->prepare` + `bind_param`). Dilarang menambah interpolasi SQL.
- **Password**: selalu `password_hash()`/`password_verify()`.
- **Auth guard**: handler tulis wajib `sim_require_login()` atau
  `sim_require_kepala()` dari `core/auth.php`. Path login relatif terhadap
  file pemanggil (`../auth/login.php` dari root modul,
  `../../auth/login.php` dari `modules/umum/admin/`).
- **CSRF**: form POST baru wajib `csrf_field()` + `csrf_verify()`
  (`core/Csrf.php`).
- **Output HTML**: `htmlspecialchars()`/`e()` untuk data dari DB/input.
- **Upload file**: lewat `sim_save_upload()` (`core/upload.php`) —
  whitelist ekstensi + nama file acak.
- **Endpoint `modules/api/`**: `json_encode` + `sim_api_require_key()`
  (`core/api_key.php`), tanpa output HTML.
- **Penamaan file**: `proses_*` (handler POST), `get_*` (JSON/AJAX),
  `hapus_*`/`edit_*`/`tampil_*`/`daftar_*` (CRUD), `cetak_*` (laporan).
- **Bahasa UI & komentar**: Bahasa Indonesia.
- **Aset vendor**: gunakan `assets/vendor/` root via path relatif
  (`../../assets/vendor/...` dari `modules/<mod>/`). Jangan menambah copy
  vendor baru per modul.

## Perubahan Database

- `database/dishub_sim.sql` adalah dump skema — **jangan diedit**.
- Perubahan skema via file migrasi baru; verifikasi nama kolom aktual di
  dump (inkonsistensi nama file/kolom pernah terjadi — cek PRD §8).
- Tabel `audit_log` diisi otomatis via `sim_audit_log()` untuk aksi penting.

## Verifikasi Sebelum PR

Tidak ada test runner — minimal:

```bash
# Syntax check semua file PHP yang diubah
find modules config core views -name '*.php' -print0 | xargs -0 -n1 php -l
```

- Uji manual alur yang disentuh via browser (login → aksi → logout).
- Untuk endpoint API: pastikan response JSON valid dan header
  `X-API-Key` diperlukan.
- Untuk perubahan UI: cek desktop & mobile, pastikan tidak ada 404 aset.

## Proses Pull Request

1. Buat branch dari `main` (`fix/...` atau `feat/...`).
2. Commit dengan pesan jelas (bahasa Indonesia/Inggris, gaya
   imperatif). Sertakan "Generated with Devin" hanya untuk perubahan
   yang memang dibuat agent.
3. Isi [pull request template](.github/pull_request_template.md) —
   jelaskan **kenapa**, bukan hanya apa.
4. Satu PR = satu scope. Perubahan lintas modul besar sebaiknya dipecah.
5. Jangan sertakan `.env`, dump DB besar, atau file upload runtime.
6. Reviewer akan cek: prepared statement, auth guard, CSRF, escaping
   output, dan tidak ada file vendor duplikat.

## Area yang Sering Jadi Sumber Masalah

- **Shim `koneksi.php`/`config.php`** — by design, jangan "dirapikan".
- **Session lintas modul** — `sim_is_logged_in()` mengenali 3 konvensi
  session; login di satu modul berlaku global.
- **File gambar yatim** — saat menghapus record konten, hapus juga file
  di `assets/img/` yang direferensikan.
- **`modules/umum/admin/`** — handler sudah dikonsolidasikan ke halaman
  pemiliknya (self-post + `?aksi=`); jangan membuat `proses_*`/`hapus_*`
  baru di sana.

## Butuh Bantuan?

- Bug & permintaan fitur: [GitHub Issues](../../issues)
- Kerentanan keamanan: ikuti [`SECURITY.md`](SECURITY.md) — **jangan**
  buat issue publik.
- Pertanyaan arsitektur: baca [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md)
  atau diskusi di issue.
