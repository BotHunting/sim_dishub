# AGENTS.md — Panduan untuk AI Agent di SIM Dishub (Laravel)

Baca `README.md` untuk peta modul, hardening, dan perintah verifikasi.
`legacy/` berisi codebase PHP native lama (arsip referensi — jangan dijadikan
acuan struktur baru). Dokumentasi aktif ada di `docs/` (`ARCHITECTURE.md`,
`PRD.md`, `AUDIT.md`).

## Konteks Proyek

- **SIM Dishub** — sistem informasi Dinas Perhubungan Kab. Fakfak.
- **Laravel 13.49 + PHP 8.6** (MVC), MySQL `dishub_sim` (skema existing, 33+ tabel).
- Document root = `public/` saja. `app/`, `config/`, `routes/`, `resources/`,
  `storage/`, `.env` tidak bisa diakses browser.
- Kode lama (PHP native) diarsip di `legacy/` — **jangan edit** kecuali untuk
  referensi port; perubahannya tidak berdampak ke aplikasi aktif.
- Bahasa UI dan komentar: **Bahasa Indonesia**. Pertahankan gaya ini.

## Struktur

- `app/Http/Controllers/<Modul>/` — controller per modul (Publik, Pkb, Terminal,
  Parkir, Lalin, Umum, Umum\Admin, Pengaturan, Api, Auth, Admin).
- `app/Models/` — 38 Eloquent model, `protected $table` + `$timestamps=false`.
- `app/Services/` — `AuditService`, `PkbService`, `TerminalService`,
  `TataUsahaService` (port helper `core/` lama).
- `app/Http/Middleware/` — `SecurityHeaders`, `RoleMiddleware` (`kepala`),
  `ApiKeyMiddleware` (`api.key`).
- `resources/views/` — Blade; layout `layouts.public` & `layouts.admin`;
  view cetak standalone (tanpa layout).
- `routes/modules/*.php` — route per modul, di-load `routes/web.php`;
  `routes/api.php` untuk endpoint Flutter.

## Aturan Wajib

1. **Jangan ubah skema `dishub_sim` langsung** — model memakai `$table` existing;
   perubahan skema via migrasi Laravel baru.
2. **Selalu validasi input** (`$request->validate()` / cast `(int)`), dan pakai
   Query Builder/Eloquent berparameter — jangan interpolasi SQL.
3. **Password** `Hash::make()`/`Hash::check()` — jangan plain.
4. **Jangan commit kredensial** — `.env` via `config/`; `DISHUB_API_KEY` untuk API.
5. **Handler tulis wajib `auth` middleware** (group route); aksi khusus Kepala
   tambah `->middleware('kepala')`.
6. **CSRF:** `@csrf` di semua form POST; hapus via `@method('DELETE')` +
   `Route::delete/match`. Jangan buat route GET yang mengubah data.
7. **Output Blade** `{{ }}` — `{!! !!}` hanya untuk HTML terkontrol (badge).
8. **Upload:** validasi mime + `getimagesize` + nama acak; simpan di
   `public/assets/img|uploads/` atau `storage/` untuk file sensitif.
9. **Endpoint `/api/*`** wajib middleware `api.key` + response JSON (kontrak
   scalar/`{"error":...}` mengikuti legacy — lihat `Api\*Controller`).
10. **Audit** mutasi data via `AuditService::log($modul, $aksi, $tabel, $id, $detail)`.
11. **Cetak A4:** view standalone tanpa layout, `@page` size tepat
    (portrait surat / landscape rekap), `.no-print` untuk tombol, blok tanda
    tangan dengan fallback `________________`.
12. Verifikasi: `php -l`, `php artisan route:list`, `php artisan view:cache`,
    smoke test via `php artisan serve`.

## Catatan Migrasi (deviasi disengaja dari legacy)

- `modules/pengaturan/key.php` (kunci hardcoded) **tidak** dimigrasi.
- Beberapa bug legacy diperbaiki saat port (mis. INSERT petugas parkir ke
  `petugas_parkir`, bukan `petugas`).
- `return=` redirect selalu disanitasi ke path internal (`TataUsahaService::
  safeReturnUrl` atau helper setara).
- File upload ANJAB/PDF disajikan via controller (`/umum/admin/view-file`,
  `/umum/view-file`, `/umum/templates/{folder}/{file}`) dengan proteksi traversal.

## Peran Agen (Agent Roles)

Pilih scope berdasarkan area yang disentuh; satu tugas = satu scope.

- **Publik/Pkb/Terminal/Parkir/Lalin/Umum/Pengaturan/Api** — controller +
  views + blok route di `routes/modules/<modul>.php` (jangan timpa blok agen
  lain — edit append di dalam blok berlabel atau blok baru).
- **Auth/admin** — `Auth\*Controller`, `Admin\DashboardController`,
  `Pengaturan\PanelController` (akun), `RoleMiddleware`.
- **Database** — `app/Models/`, `database/migrations/`, `.env` DB.
- **Security** — `SecurityHeaders`, `ApiKeyMiddleware`, validasi, escaping.

## Risiko yang Harus Diketahui

- **Route file race** — beberapa `routes/modules/*.php` pernah saling timpa
  saat dikerjakan paralel; selalu cek `route:list` setelah menambah route.
- **Model tanpa `$fillable`** — pakai `forceFill()`/`DB::table()` bila perlu;
  jangan edit massal model tanpa koordinasi.
- **Foto BLOB** — kolom `foto`/`gambar` menyimpan *filename string*, bukan
  binary; resolve via `basename()` + `asset('assets/img/...')`.
- **Bulan laporan** — filter `?month=Y-m` via `TataUsahaService::bulanUnik/
  applyBulan/bulanAktif`; nama bulan format `F Y` (Inggris, sesuai legacy).
- **PHP binary** Laragon tidak ada di PATH — gunakan
  `C:\laragon\bin\php\php-8.6-nts-Win32-vs18-x64\php.exe`.
