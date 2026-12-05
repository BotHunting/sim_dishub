# AGENTS.md — Panduan untuk AI Agent di SIM Dishub

Baca `docs/ARCHITECTURE.md` untuk peta modul dan detail arsitektur.
`PRD.md` berisi requirement produk; `SECURITY.md` berisi kebijakan keamanan;
`docs/AUDIT.md` berisi hasil audit keamanan & status perbaikannya.

## Konteks Proyek

- **SIM Dishub** — sistem informasi Dinas Perhubungan Kab. Fakfak.
- PHP Native (tanpa framework), MySQL (`dishub_sim`, 33 tabel), Bootstrap 5.
- Monolith file-per-halaman. Semua modul berada di `modules/`; layout publik di
  `views/layouts/`; helper inti di `core/`; konfigurasi terpusat di `config/`
  + `.env`.
- File `koneksi.php`/`config.php` di dalam modul hanyalah **shim** ke
  `config/database.php` — pertahankan pola ini untuk kompatibilitas.
- Bahasa UI dan komentar: **Bahasa Indonesia**. Pertahankan gaya ini.

## Aturan Wajib

1. **Jangan merusak file `.sql`** — `database/dishub_sim.sql` adalah dump skema;
   perubahan skema harus via file migrasi baru, bukan edit dump.
2. **Selalu pakai prepared statement** untuk query yang menyentuh input user
   (`$koneksi->prepare` + `bind_param`, atau `sim_db()`). Jangan menambah
   interpolasi SQL baru.
3. **Password** selalu `password_hash()`/`password_verify()`. Jangan pernah
   simpan atau log password plain.
4. **Jangan commit kredensial.** Kredensial dibaca dari `.env` via
   `config/app.php` + `config/database.php`. Jangan menambah secret baru ke repo.
5. **Handler tulis wajib auth guard** — panggil `sim_require_login()` atau
   `sim_require_kepala()` dari `core/auth.php` sebelum memproses `$_POST`/`$_GET`.
   Path login bersifat relatif terhadap file pemanggil (mis. `'../auth/login.php'`).
6. **CSRF:** untuk form POST baru, sertakan `csrf_field()` dan panggil
   `csrf_verify()` di handler (`core/Csrf.php`). Form lama belum semua dimigrasi.
7. **Output ke HTML** sebaiknya `htmlspecialchars()` untuk data dari DB/input.
8. Ikuti konvensi penamaan file: `proses_*` handler POST, `get_*` endpoint
   JSON/AJAX, `hapus_*`/`edit_*`/`tampil_*`/`daftar_*` CRUD, `cetak_*` laporan.
9. Endpoint `modules/api/` harus `json_encode` + guard `sim_api_require_key()`
   (`core/api_key.php`). Jangan tambahkan HTML di endpoint tersebut.
10. Frontend: Bootstrap 5 + `assets/css/main.css` + ikon `bi bi-*`. Link antar
    modul memakai path relatif (`../terminal/index.php`) atau `BASE_URL`.
11. Tidak ada test runner — verifikasi dengan `php -l <file>` untuk syntax check
    dan uji manual via browser.

## Peran Agen (Agent Roles)

Pilih scope berdasarkan area yang disentuh. Satu tugas = satu scope bila mungkin.

### `agent-frontend-public`
**Scope:** `index.php`, `modules/publik/*`, `modules/forms/*`,
`views/layouts/*`, `assets/css`, `assets/js`, `assets/img`.
**Tugas khas:** konten halaman publik, testimoni, layout, SEO dasar.
**Hindari:** logika auth, query tulis ke DB.

### `agent-auth-admin`
**Scope:** `modules/auth/*`, `modules/pengaturan/*`, `modules/dashboard/*`,
`core/auth.php`, `core/Csrf.php`.
**Tugas khas:** autentikasi, RBAC `rules` (`Staff`/`Kepala`), CRUD akun admin
(`panel.php`), testimoni & pengaturan pelayanan.
**Catatan:** `key.php` memakai kunci hardcoded — jangan perluas pola ini;
flag sebagai hutang keamanan.

### `agent-modul-umum`
**Scope:** `modules/umum/` termasuk `admin/` (disposisi, surat_menyurat,
laporan, pengawasan, pengelolaan, pinjaman, sdm, pelayanan, jabatan,
absensi, inventaris/barang).
**Tugas khas:** surat-menyurat digital, inventaris & peminjaman, absensi.
**Catatan:** `admin/` memakai Admin Workspace — handler `proses_*`/`hapus_*`
sudah dikonsolidasikan ke halaman pemiliknya (form self-post; hapus via
`?aksi=hapus` + helper `tu_aksi_hapus()`/`tu_badge()`/`tu_cari_script()` di
`_tu.php`). Jangan membuat file `proses_*`/`hapus_*` baru.

### `agent-modul-terminal`
**Scope:** `modules/terminal/` (kendaraan masuk/keluar, petugas, terminal,
laporan, cetak_laporan, info_terminal).
**Tugas khas:** retribusi, data armada realtime, laporan pendapatan.

### `agent-modul-parkir`
**Scope:** `modules/parkir/` (lokasi, kendaraan parkir, pembayaran, laporan,
cetak, info_parkir).
**Tugas khas:** hitung durasi/biaya parkir, laporan pendapatan bulanan.

### `agent-modul-pkb`
**Scope:** `modules/pkb/` (pegawai PKB + submodul `mutasi/`, `numpanguji/`,
`rubah_bentuk/`, `rubah_sifat/`).
**Tugas khas:** rekomendasi PKB, integrasi link Google Drive, cetak FPDF
(`mutasi/fpdf/`).

### `agent-modul-lalin`
**Scope:** `modules/lalin/` (video CCTV/ATCS embed, layanan, kontak,
tentang_atcs, proses_edit_embed).

### `agent-api-flutter`
**Scope:** `modules/api/` (read_*, tambah_*, get_*, koneksi.php shim).
**Tugas khas:** endpoint JSON untuk aplikasi Flutter; konsistenkan format
response; API key via `DISHUB_API_KEY`; waspadai CORS `*` di produksi.

### `agent-database`
**Scope:** `database/dishub_sim.sql`, `config/database.php`, `assets/config.php`,
semua shim `*/koneksi.php`/`config.php`, query di seluruh repo.
**Tugas khas:** skema, relasi (mayoritas implisit di aplikasi), inkonsistensi
yang tercatat di PRD §8.6. Selalu cek PRD sebelum mengubah skema.

### `agent-security`
**Scope:** lintas modul — audit auth, SQL injection, upload file, session,
CSRF, XSS, CORS, kredensial.
**Prioritas temuan:** sisa interpolasi SQL; `key.php` hardcoded; session
cookie flags; CSRF rollout; stored XSS (~140 `echo` belum di-escape).

## Alur Kerja yang Disarankan untuk AI Agent

1. Identifikasi scope → baca `header.php`/`footer.php`/`koneksi.php` modul
   terkait dulu untuk memahami include chain.
2. Untuk perubahan DB: cek `database/dishub_sim.sql` dan PRD §8 untuk nama
   kolom persis.
3. Edit → `php -l` pada file yang diubah → review diff.
4. Perubahan yang menyentuh >1 modul: koordinasikan — shim `koneksi.php`/
   `config.php` adalah *by design*, jangan "diperbaiki" dengan menghapusnya.
5. Path file PHP baru di `modules/<mod>/` yang meng-include `core/` atau
   `assets/` memakai `../../` (modul) atau `../../../` (submodul seperti
   `modules/umum/admin/`, `modules/pkb/mutasi/`).

## Risiko yang Harus Diketahui

- **Sisa SQL interpolation** — banyak query masih string interpolation;
  jangan menambah pola ini, dan catat saat menemukan.
- **Auth session lintas modul** — `sim_is_logged_in()` mengenali 3 konvensi
  session (`logged_in`, `username`, `admin`); login di satu modul berlaku global.
- **Inkonsistensi nama file/kolom** — verifikasi nama kolom aktual di dump SQL,
  jangan andalkan nama file.
- **File gambar dihapus tidak dihapus dari disk** — saat menghapus record
  konten, ikut hapus file di `assets/img/` yang direferensikan.
- **Direktori upload runtime** — `modules/umum/admin/lib/`,
  `modules/umum/templates/anjab/` dibuat di server, tidak di-track git.
