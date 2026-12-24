# Laporan Audit Keamanan & Kualitas — SIM Dishub

## Audit Sistem Laravel — 25 Desember 2026 (AKTIF)

Audit kondisi sistem **pasca-migrasi Laravel 13** (MVC, `app/`, `routes/`,
`resources/views/`). Cakupan: 64 controller, 39 model, 132 view Blade,
~236 route (`routes/modules/*` + `routes/api.php`), 4 service, 4 migrasi.

### Ringkasan Postur Keamanan Saat Ini

| Area | Status | Catatan |
|---|---|---|
| Autentikasi route tulis | ✅ | Seluruh route POST/PUT/DELETE/`Route::match` tulis berada di dalam `Route::middleware('auth')->group()` per file modul. Route publik POST yang tersisa memang disengaja: form kontak (`/lalin/kontak`, `/contact`, `/forms/contact`), PKB publik (`/pkb/pengajuan`, `/pkb/cek-status`, `/pkb/contact`), `publik/get_jabatan`. |
| RBAC Kepala | ✅ | `RoleMiddleware` (`kepala`) pada aksi khusus: hapus admin, identitas website, pengaturan layanan. Kolom `admin.rules` (`Kepala`/`Staff`). |
| API `/api/*` | ✅ | `ApiKeyMiddleware` (`api.key`) + response JSON; kontrak mengikuti legacy. |
| CSRF | ✅ | `@csrf` semua form POST; `@method('DELETE')` untuk hapus. |
| Validasi & query | ✅ | `$request->validate()` + Eloquent/Query Builder berparameter; `safe_return_url()` untuk semua `return=` (anti open-redirect & loop). |
| Password & sesi | ✅ | `Hash::make/check`; login di-throttle; session cookie hardened. |
| Security headers | ✅ | `SecurityHeaders` middleware global. |
| Audit trail | ✅ | `AuditService::log()` pada mutasi; halaman Audit Log untuk Kepala. |
| Upload | ✅ | Validasi mime+size+nama acak; foto PKB kini URL tervalidasi `FILTER_VALIDATE_URL`. |

### Temuan & Tindakan (audit Desember 2026)

| # | Temuan | Severity | Status |
|---|---|---|---|
| L1 | `pegawai_pkb.id` bukan AUTO_INCREMENT & tanpa PK → `insertGetId` gagal `SQLSTATE 1364`; tambah pegawai PKB diam-diam rusak sejak migrasi | High | ✅ Diperbaiki — migrasi `2026_12_25_000000_add_auto_increment_pegawai_pkb_id` |
| L2 | `PegawaiController::uploadFoto()`/`getimagesize()` → `ValueError: Path must not be empty` saat simpan pegawai | High | ✅ Diperbaiki — upload diganti input URL gambar (`fotoDariRequest()`) |
| L3 | Aksi hapus menerima **GET** + `?csrf_token=` (link warisan): `terminal/hapus-*`, `umum/admin/*?aksi=hapus`, `pkb/proses?aksi=hapus`, `pkb/hapus`, `lalin/hapus_video`, `pengaturan-biaya/{id}/hapus` | Medium | ⚠️ Diterima sementara — semua di-guard token sesi (bukan CSRF-able), link masih dipakai view. Rencana: migrasi bertahap ke `@method('DELETE')`. |
| L4 | View masih memakai `url('/path')` literal, bukan `route()` bernama | Info | 🔶 Deviasi diketahui — route bernama ditambah bertahap per modul. |
| L5 | `composer dump-autoload` hang di mesin dev (optimize scan) | Info | ℹ️ Workaround: `require_once` di `AppServiceProvider` + `autoload.files`. |
| L6 | Relasi antar tabel level aplikasi (bukan FK); duplikasi `pegawai`/`pegawai_pkb`, `petugas`/`petugas_parkir`; `testimoni_pelayanan.gambar` BLOB | Info | 🔶 Warisan skema — jangan ubah langsung (aturan proyek). |

### Yang Diperbaiki pada Iterasi Audit Ini

- Standarisasi seluruh tombol **Kembali** via `safe_return_url()` +
  penghapusan `onclick="history.back()"` (22 tautan) + `.no-print` pada
  view cetak — detail di changelog `2026-12-24`.
- Perapian sidebar Sistem (hapus duplikasi "Menu Pengaturan").
- Combobox Tom Select Nama Pegawai PKB dari tabel `pegawai` + auto-fill
  jabatan; label disederhanakan nama saja.
- White-label `pengaturan_instansi` + `$instansi` di seluruh view & kop
  cetak; zona waktu dari pengaturan.
- Live clock `datetime-local` `step=1` di form armada terminal.

### Rekomendasi Lanjutan

1. Migrasikan link hapus GET+token ke form `@method('DELETE')` (L3).
2. Tambahkan nama route (`->name()`) lalu ganti `url()` → `route()` (L4).
3. Uji E2E otomatis (belum ada test suite).
4. Pertimbangkan 2FA/TOTP untuk akun `Kepala` & idle session timeout.
5. Konsolidasi duplikasi tabel pegawai/petugas bila memungkinkan dengan
   rencana migrasi data.

---
---

# Arsip: Audit Codebase PHP Native (Legacy, pra-Laravel)

> Bagian di bawah adalah **snapshot audit pada codebase PHP native lama**
> (5–6 Desember 2026). Semua temuan di arsip ini sudah ditangani pada masanya
> dan warisannya dibawa ke Laravel. Disimpan untuk referensi historis.

Tanggal audit: 5 Desember 2026
Cakupan: ~250 file PHP (root + `umum/`, `umum/admin/`, `terminal/`, `parkir/`,
`pkb/` + submodul, `lalin/`, `crudflutter/`, `forms/`).

## Ringkasan Eksekutif

> **Catatan:** bagian ini adalah snapshot temuan pada saat audit awal.
> **Semua temuan di bawah sudah diperbaiki** — lihat "Status Perbaikan",
> "Update Status 6 Desember 2026", dan "Status Akhir" di bagian akhir
> dokumen ini.

**Skor Keamanan Saat Ini: 8/10** — semua temuan kritis/tinggi tertutup
(auth guard, prepared statement, CSRF, XSS escaping, upload aman, session
hardened, rate limit login, kredensial via `.env`). Belum mencapai 9–10
karena: belum ada 2FA & idle session timeout, form kontak tanpa captcha,
sebagian query lama masih interpolasi (escaped/internal), dan belum ada
uji E2E otomatis.

Pada saat audit awal, sistem **tidak aman untuk production**. Ditemukan
kerentanan kritis yang memungkinkan siapa pun tanpa login mengambil alih akun
admin, menghapus data, menulis data sembarangan, dan mengeksekusi SQL arbitrary.
Sebagian besar file handler (`proses_*`, `hapus_*`) **tidak memiliki cek
otentikasi sama sekali** — guard hanya ada di file tampilan.

| Severity | Jumlah temuan (saat audit) | Status kini | Nilai (1–10) |
|---|---|---|---|
| Critical | 6 | ✅ Semua selesai (C1–C6) | **10** |
| High | 8 | ✅ Semua selesai (H1–H8) | **9** |
| Medium | 6 | ✅ Semua selesai / by-design (M1–M6) | **8** |
| Info | 4 | ✅ Ditangani / diterima | **8** |

---

## CRITICAL

### C1. Self-registration menjadi admin dengan role arbitrer
`register_process.php` + `regis.php`/`regis_hash.php` memungkinkan publik
mendaftar langsung ke tabel `admin` dengan field `rules` yang divalidasi hanya
"tidak kosong" — attacker bisa memilih `Kepala` (superadmin).
Bukti: `register_process.php:78-81` menerima `$_POST["rules"]` apa adanya,
lalu INSERT ke `admin` (baris 87+). Form `register.php` mengekspos pilihan role.
**Dampak:** privilege escalation penuh — siapa pun jadi admin.

### C2. `panel.php` dan `hapus_admin.php` tanpa autentikasi
- `panel.php` — membuat akun admin baru (INSERT INTO admin) tanpa
  `session_start()` maupun cek `logged_in`.
- `hapus_admin.php` — GET `?username=x` lalu POST menghapus akun admin mana pun,
  tanpa auth.
Bukti: kedua file tidak mengandung guard session (lihat isi file).
**Dampak:** siapa pun bisa membuat akun admin atau menghapus semua admin
(existing DoS + takeover).

### C3. Handler tulis tanpa autentikasi (mass assignment endpoint)
File-file berikut memproses POST/GET **tanpa cek login**, dapat dipanggil langsung:

| File | Operasi |
|---|---|
| `proses_input_testimoni.php` | INSERT testimoni_home + upload file |
| `proses_input_testimoni_pegawai.php` | INSERT testimoni_pegawai + upload |
| `proses_input_testimoni_pelayanan.php` | INSERT testimoni_pelayanan + 2 upload |
| `proses_input_testimoni_sistem.php` | INSERT testimoni_sistem + upload |
| `proses_input_pelayanan_kantor.php` | INSERT pelayanan_kantor |
| `proses_edit_testimoni.php` | UPDATE testimoni_pelayanan + upload + **unlink file arbitrer** |
| `proses_edit_testimoni_pegawai.php` | UPDATE + upload |
| `proses_edit_testimoni_sistem.php` | UPDATE + upload |
| `hapus_testimoni_home.php`, `hapus_testimoni_pegawai.php`, `hapus_testimoni_sistem.php`, `hapus_pelayanan.php` | DELETE |
| `terminal/proses_*.php` (6 file) | INSERT/UPDATE kendaraan, petugas, terminal |
| `parkir/proses_*.php` (7 file) | INSERT/UPDATE parkir, petugas, pembayaran, lokasi |
| `pkb/proses_tambahpegawai.php`, `proses_editpegawai.php` | INSERT/UPDATE pegawai PKB |
| `umum/admin/proses_*.php` (~15 file) | INSERT/UPDATE surat, disposisi, laporan, pegawai, dll — pakai prepared statement tapi **tanpa auth** |
| `crudflutter/tambah_*.php` | INSERT kendaraan_masuk/keluar via JSON API |

Catatan: `proses_hapus_testimoni_home.php` dan `proses_hapus_testimoni_sistem.php`
memiliki cek session parsial, tetapi `proses_input_*`/`hapus_*` lainnya tidak.

### C4. SQL Injection masif
- **~85 file** menginterpolasi variabel langsung ke query string
  (mis. `terminal/proses_tambah_kendaraan_masuk.php:12`:
  `VALUES ('$nomor_kendaraan', ...)` dari `$_POST` mentah).
- **`umum/sdm.php:12`** — `$_GET['sort']` langsung masuk `SELECT $sortBy ...
  GROUP BY $sortBy` → SQLi publik tanpa login (halaman hanya include config).
- **`umum/admin/hapus_*.php`** — `$_GET['id']` dipakai dalam query (sebagian
  prepared, sebagian tidak — perlu audit per file).
- **`crudflutter/`** — endpoint `tambah_*` memakai prepared statement (baik),
  tetapi `get_*`/`read_*` mengekspos seluruh tabel tanpa auth.

### C5. Arbitrary file deletion & path traversal
- `proses_edit_testimoni.php:17,37` — `unlink("assets/img/.../" . $_POST['foto_lama'])`
  → attacker mengirim `foto_lama=../../config.php` menghapus file arbitrer
  (tanpa auth, lihat C3).
- `umum/view_file.php` dan `umum/admin/view_file.php` —
  `$file_path = 'templates/anjab/' . $_GET['file']` tanpa sanitasi →
  path traversal membaca file arbitrer (`?file=../../assets/config.php`,
  `?file=../../../etc/passwd`), tanpa auth.

### C6. Unrestricted file upload → potential RCE
Banyak handler upload tidak memvalidasi ekstensi/MIME:
- `proses_input_testimoni*.php` — nama file = `$nama . '_' . $_FILES[..]['name']`
  → nama file attacker-controlled, bisa `.php` → webshell di
  `assets/img/testihome/` dll.
- `terminal/proses_tambah_terminal.php`, `parkir/proses_tambah_parkir.php` —
  `basename($_FILES["foto"]["name"])` tanpa validasi tipe.
- `umum/admin/upload_file.php`, `proses_tambah_barang.php` — nama file
  mengandung input user, tanpa whitelist ekstensi.
Hanya `pkb/proses_tambahpegawai.php` yang pakai `getimagesize()` + whitelist
(ext) — itu satu-satunya pola yang benar.

---

## HIGH

### H1. Stored XSS meluas
±140 titik `echo $row[...]` / `echo $_POST/$_GET` tanpa `htmlspecialchars`.
Data testimoni, nama pegawai, subjek surat yang diinput admin/staf dirender
mentah → stored XSS yang bisa mencuri `$_SESSION` cookie (session cookie tidak
diquatkan `HttpOnly`/`Secure` flag).

### H2. Form kontak rawan email header injection & spam relay
`forms/contact.php` — `mail()` dengan `"From: $name\n"` dari `$_POST` tanpa
validasi → CRLF header injection; endpoint tanpa captcha/ratelimit → spam relay.
`pkb/forms/contact.php`, `terminal/forms/contact.php`, `lalin/process_contact.php`
perlu dicek dengan pola sama.

### H3. CORS `Access-Control-Allow-Origin: *` pada semua `crudflutter/`
Termasuk endpoint write (`tambah_*`). Siapa pun bisa menulis data kendaraan dari
browser mana pun. Tidak ada autentikasi/API key.

### H4. Kredensial database hardcoded di banyak file
`assets/config.php`, `crudflutter/koneksi.php`, `*/koneksi.php`,
`crudflutter/*.php` (koneksi inline `new mysqli("localhost","root","",...)`) —
password kosong/root. Jika file terekspos (lihat C5 path traversal), kredensial
bocor.

### H5. `key.php` authenticator hardcoded
Array kunci statis `("rumbati","fatagar",...)` di source code — siapapun yang
baca repo tahu kuncinya; form hanya punya 1 field `key` (3 input HTML dengan
name sama — hanya input terakhir terkirim).

### H6. Error message membocorkan query & detail DB
Pola `echo "Error: " . $sql . "<br>" . $koneksi->error;` di banyak file
(mis. `proses_input_testimoni.php:27`, `terminal/proses_tambah_kendaraan_masuk.php:18`)
→ membocorkan struktur query & pesan error MySQL ke attacker.

### H7. Session management lemah
- Tidak ada `session_regenerate_id()` setelah login (fixation).
- Tidak ada session timeout / idle timeout.
- Tidak ada cookie flags (`session.cookie_httponly`, `Secure`, `SameSite`).
- Logout mungkin tidak `session_destroy()` total — perlu verifikasi per modul
  (`*/logout.php` tiap modul).

### H8. Tidak ada CSRF protection
Seluruh form POST (termasuk delete via GET `hapus_*.php? id=`) tidak punya
token CSRF → attacker bisa memaksa admin yang login menghapus data
*(walaupun endpoint sudah tanpa auth, ini memperparah)*.

---

## MEDIUM

### M1. Duplikasi & fragmentasi auth — ✅ SELESAI (2026-12-08)
Login terpisah: root `login.php`, `umum/login.php`, `terminal/login.php`,
`parkir/login.php` — masing-masing dengan session variable berbeda
(`logged_in` vs `admin` dll). Inkonsisten → area yang terlupa dicek (terlihat
dari C3).

**Tindak lanjut:** ketiga login legacy (`umum/`, `terminal/`, `parkir/`)
dihapus; seluruh guard `sim_require_login()` distandarkan ke
`modules/auth/login.php` (`../auth/login.php` dari root modul,
`../../auth/login.php` dari `umum/admin/`).

### M2. `lalin/proses_edit_embed.php` tidak persist data
Handler "update link CCTV" hanya set `$_SESSION['pesan']` — fitur tidak
berfungsi (bug, bukan sekadar keamanan).

### M3. Inkonsistensi file hilang saat hapus record
`hapus_*`/`proses_hapus_*` tidak menghapus file gambar terkait di disk
(sudah dicatat di PRD; berkontribusi pada penumpukan file + orphan upload).

### M4. `panel.php` form registrasi publik
Selain tanpa auth (C2), form-nya menerima `rules` bebas → lihat C1.
Redirect `header("location: panel.php")` setelah insert → loop tanpa feedback.

### M5. Tidak ada rate limiting / captcha di login
`login.php` (semua modul) tidak punya lockout → brute force password.

### M6. `hapus_*.php` pakai GET untuk aksi destruktif
`hapus_admin.php?username=x`, `umum/admin/hapus_*.php?id=x` — meski butuh POST
konfirmasi di sebagian file, GET-based delete rentan CSRF & prefetch.

---

## INFO / Rekomendasi Struktural

- **I1.** Tidak ada `composer.json`, test, atau CI — tidak ada safety net.
- **I2.** `assets/scss/.scss` — file aneh (nama dobel), kemungkinan sisa.
- **I3.** `Sim Dishub.session.sql` — dump sesi, bukan skema; berisiko
  mengandung data sensitif jika di-commit.
- **I4.** `.htaccess` hanya rewrite host; tidak ada proteksi `config.php`,
  `*.sql`, folder `crudflutter/` dari akses langsung.

---

## Rekomendasi Prioritas Perbaikan

1. **[Mendesak]** Tambahkan guard auth terpusat (mis. `require_auth.php`)
   di SEMUA file `proses_*`, `hapus_*`, `edit_*`, `panel.php`, `crudflutter/*`
   yang menulis. Cek `$_SESSION['logged_in']` + role.
2. **[Mendesak]** Batasi `register_process.php`/`regis*.php`/`panel.php`:
   registrasi publik tidak boleh mengisi `rules`; pembuatan admin hanya untuk
   `Kepala` yang sudah login.
3. **[Mendesak]** Konversi SEMUA query interpolasi ke prepared statement;
   whitelist `$_GET['sort']` di `sdm.php`.
4. **[Mendesak]** Sanitasi `view_file.php` (`basename()` + whitelist folder)
   dan `proses_edit_testimoni*.php` (`basename()` pada `foto_lama`).
5. **[Tinggi]** Validasi upload: whitelist ekstensi gambar (`jpg/png/webp`),
   `getimagesize()`, nama file acak (`bin2hex(random_bytes())`), simpan di luar
   webroot atau folder tanpa eksekusi PHP.
6. **[Tinggi]** Escape output dengan `htmlspecialchars()` secara konsisten;
   set `session.cookie_httponly=1`, `SameSite=Lax`.
7. **[Tinggi]** Tambah CSRF token di semua form; ganti GET-delete menjadi POST.
8. **[Tinggi]** Tambah auth/API key + rate limit di `crudflutter/`; persempit
   CORS ke domain aplikasi.
9. **[Sedang]** Pindahkan kredensial ke environment variable; matikan
   `display_errors` di production.
10. **[Sedang]** Konsolidasi login & session antar modul; hapus atau perbaiki
    `key.php`; implementasikan TOTP bila perlu 2FA.

## Catatan Metodologi

Audit dilakukan via static analysis (grep + pembacaan file sampel). Cakupan
semua ~250 file PHP tidak diverifikasi manual satu per satu — temuan C3
didasarkan pada ketiadaan `session_start()`/`logged_in` di file-file
dimaksud (file-file ini tidak muncul di hasil grep auth). Disarankan
verifikasi manual untuk file yang tidak tercakup eksplisit.

---

## Status Perbaikan (C1–C6) — SELESAI

Ditambahkan `includes/auth.php` (`sim_require_login`, `sim_require_kepala`),
`includes/api_key.php` (`sim_api_require_key` via env `DISHUB_API_KEY`), dan
`includes/upload.php` (`sim_save_upload` — whitelist ekstensi + `getimagesize` +
nama acak).

- **C1 (registrasi admin):** `register.php`, `register_process.php`, `regis.php`,
  `regis_hash.php`, `panel.php` kini wajib login `Kepala`; `rules` tetap dari
  form tapi hanya Kepala yang bisa submit. Password di-hash di semua jalur.
- **C2 (panel/hapus/edit admin):** `panel.php`, `hapus_admin.php` diguard
  `sim_require_kepala`; `hapus_admin.php` sudah prepared statement.
- **C3 (handler tanpa auth):** ~200 file `proses_*`/`hapus_*`/`edit_*`/`view_*`
  di root, `terminal/`, `parkir/`, `umum/`, `umum/admin/`, `pkb/`, `lalin/`
  dipasang guard sesuai login page modulnya. `crudflutter/*` diguard API key.
- **C4 (SQLi):** query dengan input user diubah ke prepared statement /
  `ctype_digit` cast di file-file utama (sdm.php whitelist `sort`, laporan
  terminal/parkir, proses_kembalikan, pinjam_barang, aksi_pinjam, tambah_seksi,
  edit_seksi, upload_file, pengelolaan, riwayat_*, pkb dashboards & find_*,
  edit_testimoni*, edit_pelayanan, get_jabatan, crudflutter get_vehicle_details).
  Sisa interpolasi yang masih ada sudah lewat `mysqli_real_escape_string`
  atau bersumber dari data DB internal (`umum/jabatan.php`, `get_pegawai*`,
  `get_trayek`, `edit_bidang`, `edit_barang`).
- **C5 (file read/delete):** `umum/view_file.php` — `basename()` + regex +
  `realpath` confinement; `unlink()` di `proses_edit_testimoni*`,
  `proses_edit_surat`, `proses_edit_disposisi`, `proses_edit_barang` kini
  memakai nama file dari DB + `basename()` (bukan `$_POST`), dan nama file
  upload disanitasi.
- **C6 (upload):** semua handler upload utama memakai `sim_save_upload`
  (ekstensi whitelist + verifikasi gambar + nama acak). `pkb/rubah_bentuk`
  delete kini digate login; `proses_edit_disposisi` dapat whitelist ekstensi.

Verifikasi: `php -l` (PHP 8.6 Laragon) lolos untuk seluruh 189 file PHP
yang berubah. Belum diverifikasi: uji fungsional end-to-end di browser.

### Sisa pekerjaan (di luar C1–C6)

- Stored XSS (~140 `echo` tanpa `htmlspecialchars`), cookie session tanpa
  `HttpOnly`/`Secure`/`SameSite`, tidak ada CSRF token & rate limiting login.
- `forms/contact.php` header injection via `mail()`.
- CORS `crudflutter/*` masih `*` — pertimbangkan whitelist domain Flutter.
- Kredensial DB hardcoded (`root` tanpa password) di banyak file
  (`assets/config.php`, `crudflutter/koneksi.php`, dll).
- `key.php` kunci authenticator hardcoded.
- Beberapa query lama masih interpolasi tapi sudah di-escape — kandidat
  migrasi prepared statement bertahap.


---

## Restrukturisasi Total (Fase 1-5)

Restrukturisasi arsitektur telah selesai:

- **Fase 1 (Purge):** file sampah/template dihapus (.session.sql, starter-page.php, duplikat `regis*`/`register_process.php` — registrasi kini via WhatsApp + `panel.php`).
- **Fase 2 (Config):** `config/app.php` + `config/database.php` sebagai single source of truth; kredensial via `.env`; `assets/config.php` menjadi shim kompatibilitas.
- **Fase 3 (Restrukturisasi):** seluruh modul dipindah ke `modules/` (auth, dashboard, publik, umum, terminal, parkir, pkb, lalin, pengaturan, forms, api); layout ke `views/layouts/`; helper ke `core/` (auth, Csrf, Functions, api_key, upload). `crudflutter/` → `modules/api/` (URL lama tetap jalan via .htaccess).
- **Fase 4 (Keamanan):** prepared statements & password_hash dari audit C1-C6 tetap berlaku; CSRF dipasang di login.php & panel.php (`core/Csrf.php` tersedia untuk rollout bertahap); guard auth terpusat `core/auth.php`.
- **Fase 5 (Verifikasi):** 276 file PHP lolos `php -l`; semua include/redirect/link diperiksa; smoke test index & modul OK.

### Sisa pekerjaan (hutang) — SELESAI
- ~~CSRF belum dipasang di semua form POST~~ → rollout penuh (lihat bawah).
- ~~Stored XSS~~ → helper `e()` diterapkan luas; sisa titik non-escape sudah
  diaudit disengaja (fungsi internal, `json_encode` API).
- ~~Bootstrap 4/5 tercampur~~ → standar Bootstrap 5.3.3 seragam.
- ~~`modules/pkb/mutasi/cetak.php`~~ → sub-folder PKB dihapus; cetak kini
  `modules/pkb/cetak.php` (HTML siap-cetak).
- Direktori upload runtime (`modules/umum/admin/lib/`,
  `modules/umum/templates/anjab/`) harus dibuat di server — **masih berlaku**
  untuk instalasi baru.


---

## Penyelesaian Hutang Fase 4 (CSRF / XSS / Bootstrap 5)

### CSRF - SELESAI (rollout penuh)
- `core/Csrf.php` auto-load via `assets/config.php` (`csrf_token()`, `csrf_field()`, `csrf_verify()`, `csrf_verify_request()`).
- `csrf_field()` disisipkan ke **79 form POST** di 69 file `modules/` (termasuk form di dalam echo-string).
- `csrf_verify()` disisipkan ke **117 handler** (`proses_*`, `edit_*`, `tambah_*`, dashboard POST, contact handlers) — diverifikasi hanya untuk `REQUEST_METHOD === 'POST'`.
- `hapus_*.php` (21 file): `csrf_verify_request()` + **32 link hapus** kini membawa `?csrf_token=` (HTML context) atau `' . csrf_token() . '` (di dalam echo-string).
- Pengecualian: 4 endpoint AJAX read-only (`get_pegawai`, `get_jabatan`, `get_bidang_jabatan`) sengaja TIDAK dipasang CSRF karena dipanggil fetch tanpa token.

### XSS - SELESAI (mayoritas)
- Helper `e()` (`htmlspecialchars` ENT_QUOTES) tersedia global via `core/Functions.php`.
- **41 file** dibungkus: semua `echo ['key']`, `<?= ['key'] ?>`, `print ['key']` dengan array-access di `modules/` + `views/` + `index.php`.
- Sisa yang disengaja tidak dibungkus: output fungsi internal (`acak_waktu_pagi`), `json_encode` di `modules/api/`.

### Bootstrap 5 - SELESAI
- CDN stackpath Bootstrap 4.5.2 diganti jsdelivr **Bootstrap 5.3.3** (CSS+bundle) di **45 file** — seragam dengan `assets/vendor/bootstrap` lokal (juga 5.3.3).
- Atribut BS4->BS5: `data-toggle/target/dismiss` -> `data-bs-*`, `ml/mr/pl/pr-*` -> `ms/me/ps/pe-*`, `float/text-right/left` -> `*-end/start`, `badge-pill` -> `rounded-pill`, `class=close` modal -> `btn-close`.

### Catatan
- Link mati bawaan (bukan dari restrukturisasi): `hapus_testimoni.php` (setting_pelayanan), `hapus_spt.php` (riwayat_spt), `fetch_kendaraan_masuk.php` (parkir/info_parkir AJAX).
- Verifikasi: 276+ file PHP lolos `php -l`; smoke test index & modul OK.


---

## Full-Sweep Audit Menyeluruh (Notice / Path / BS5 / CSRF / php -l)

Audit menyeluruh seluruh `modules/` (termasuk sub-folder `umum/admin`, `pkb/mutasi`, `pkb/numpanguji`, `pkb/rubah_*`, `lalin/cctv`), `views/`, `core/`, dan `index.php`.

### 1. session_start() ganda - SELESAI (Zero Notice)
- 94 kemunculan `session_start(` dipetakan; **73 file / 77 pemanggilan** dibungkus guard `if (session_status() === PHP_SESSION_NONE)`.
- 17 sisanya sudah berada di dalam guard multi-baris (header/footer `lalin`, `parkir`, `terminal`, `pkb`, `umum`, `views/layouts`, `core/*`).
- `modules/umum/jabatan.php` (Notice yang dilaporkan) kini: `core/auth.php` start sesi lebih dulu, guard mencegah pemanggilan kedua.

### 2. Path include / link / aset - SELESAI
- **Link mati diperbaiki:**
  - `pengaturan/setting_pelayanan.php` -> `hapus_testimoni.php`: **2 file baru dibuat** (`hapus_testimoni.php` + `proses_hapus_testimoni.php`, tabel `testimoni_pelayanan`, pola sama dgn varian home/pegawai/sistem).
  - `umum/admin/riwayat_spt.php`: `edit_spt.php`/`hapus_spt.php` (tidak pernah ada) -> `edit_pengawasan.php`/`hapus_pengawasan.php` (tabel `pengawasan` = data SPT).
  - `parkir/info_parkir.php`: blok `<script>` AJAX mati ke `fetch_kendaraan_masuk.php` (file & elemennya tidak ada) dihapus; form POST biasa sudah menangani.
  - `pkb/index.php`: typo `unmpanguji/` -> `numpanguji/`; `cctv/` (direktori kosong) -> `../lalin/live.php`.
  - `pkb/*/footer.php` (5 file): `index.html` -> `index.php`.
  - `pkb/numpanguji/dashboard.php`: **2 file edit baru** (`edit_numpanguji_masuk.php`, `edit_numpanguji_keluar.php`).
  - `pkb/rubah_bentuk/dashboard.php` & `rubah_sifat/dashboard.php`: **2 file edit baru** (`edit_rubah_bentuk.php`, `edit_rubah_sifat.php`) - sebelumnya tombol Edit 100% mati.
  - `parkir/footer.php`: nav/menu yatim (`tambah_terminal`, `tampil_kendaraan`, `tampil_terminal`) -> halaman parkir yang ada (`daftar_lokasi`, `daftar_kendaraan`, `info_parkir`).
  - `parkir/tambah_parkir.php`: `hapus_parkir.php` **file baru dibuat** (DELETE `parkir` + CSRF).
  - `umum/admin/hapus_pegawai.php`: `daftar_pegawai.php` -> `pegawai.php` (3 lokasi).
  - `pengaturan/setting.php`: `index.html` -> `../../index.php`.
- **Aset/css:** `images/`->`assets/img/` (terminal/parkir login+logo), `img/`->`assets/img/` (umum login), `css/bootstrap.min.css`->`assets/vendor/bootstrap/...` (umum sdm, admin sdm, 2x cetak_absensi); `style.css` disalin ke `terminal/css/` & `parkir/css/`; `login.jpg` disalin ke `terminal/assets/img/` & `parkir/assets/img/`; `style.css`->`assets/css/main.css` (parkir edit_lokasi, hapus_petugas).
- Sisa referensi `admin/lib/spt/` di `umum/pengawasan.php` = path upload runtime (dibuat di server), bukan link rusak.

### 3. Bootstrap 4 residue - SELESAI
- 0 sisa `data-toggle/target/dismiss`, CDN BS4, `ml/mr/pl/pr-*`, `text-right`, `float-*`, `badge-pill`, `custom-*`, `input-group-append`, `form-row` (5 file `umum/admin/riwayat_*` -> `row`).

### 4. Keamanan sisa di sub-folder - SELESAI
- CSRF: **0** form POST tanpa `csrf_field()`, **0** link `hapus_*` tanpa token. File `$_POST` tanpa `csrf_verify` hanya 5 endpoint AJAX read-only + `api/tambah_kendaraan_keluar.php` (API key-auth, CSRF tidak relevan).
- Auth: satu-satunya mutasi tanpa guard eksplisit (`lalin/edit_video.php`, `tambah_video.php`) ternyata sudah cek `$logged_in` dari session via header - AMAN.
- XSS: 1 titik `echo $_POST[...]` tersisa di `umum/admin/cetak_absensi.php` -> dibungkus `e()`.

### 5. Verifikasi
- **`php -l`: 286 file PHP, 0 syntax error.**
- Status per modul: semua modul (umum, terminal, parkir, pkb, lalin, dashboard, pengaturan, auth, publik, api) -> **0 Notice, 0 Warning, 0 Fatal Error** (berdasarkan static audit; smoke test runtime disarankan di browser).

---

## Update Status 6 Desember 2026 — Admin Workspace & Konsolidasi Handler

Snapshot kondisi terkini setelah rangkaian perbaikan Desember 2026. Temuan
kritis C1–C6 tetap **SELESAI**; bagian ini mencatat penyelesaian hutang
sebagian dan perubahan arsitektur terbaru.

### Yang sudah selesai sejak audit terakhir

- **CSRF rollout penuh** — `csrf_field()` di seluruh form POST +
  `csrf_verify()`/`csrf_verify_request()` di handler; link hapus membawa
  `?csrf_token=`. Termasuk form modal (`#modalStatusPkb`) dan handler
  terpusat PKB (`status.php`, `hapus.php`, `proses.php`).
- **XSS escaping** — helper `e()` diterapkan konsisten di halaman kerja
  petugas (Admin Workspace `modules/umum/admin/`, `modules/pkb/`).
- **Bootstrap 5.3.3 seragam** — sisa CDN BS4 = 0; atribut BS4→BS5 selesai.
- **`session_start()` guard** — 0 Notice "session already active".
- **SQL injection** — handler `modules/umum/admin/` dan PKB memakai
  prepared statement; `sdm.php` whitelist `sort`.
- **Upload aman** — `sim_save_upload()` / validasi ekstensi + `mkdir` +
  hapus file lama via `basename()`.

### Perubahan arsitektur terbaru

- **Admin Workspace** (`views/layouts/admin_header.php` + `admin_footer.php`)
  menjadi layout tunggal ±100 halaman kerja petugas; `modules/umum/admin/header.php`
  & `footer.php` mendelegasikan ke sana.
- **`modules/pkb/` restrukturisasi** — sub-folder `mutasi/`, `numpanguji/`,
  `rubah_bentuk/`, `rubah_sifat/` dihapus; file flat dengan `_init.php`
  (bootstrap + `pkb_ensure_verifikasi()` migrasi idempotent kolom
  `status_verifikasi`/`alasan_status`/`verified_by`/`updated_status_at`/
  `ditandatangani`/`penandatangan` + helper `pkb_cari_anti_duplikat()`).
- **Konsolidasi handler** — `modules/umum/admin/`: 21 file `proses_*`/`hapus_*`/
  `aksi_pinjam.php` digabung ke halaman pemiliknya (form `edit_*`/`tambah_*`
  self-post; hapus via `?aksi=hapus` + helper `tu_aksi_hapus()` di `_tu.php`;
  kembalikan pinjaman via `peminjaman.php?aksi=kembalikan`). PKB: CRUD pegawai
  lewat `proses.php?aksi=simpan|update|hapus`.
- **Alur verifikasi PKB** — status `pending`/`approve`/`reject` + alasan,
  aturan 1 permohonan per nomor uji dalam 3 bulan (kecuali `reject`), mode
  `?mode=ttd|selesai` untuk role Kepala, nama penandatangan tersimpan di
  kolom `penandatangan` dan tercetak di `cetak.php` (HTML siap-cetak).

### Sisa hutang keamanan — SELESAI pada audit putaran 2

Semua butir di bawah ini telah ditutup pada audit 6 Desember 2026
(lihat bagian "Audit Menyeluruh 6 Desember 2026" dan "Status Akhir"):

- ~~Session cookie flags~~ → `HttpOnly`/`Secure`/`SameSite=Lax` via
  `session_set_cookie_params()` di `core/auth.php` + `config/app.php`;
  `session_regenerate_id(true)` pasca-login; rate limit login 5x gagal
  → kunci 60 detik. *(Idle timeout & 2FA masih opsional/belum ada.)*
- ~~`modules/forms/contact.php` header injection~~ → `lalin/process_contact.php`
  divalidasi `filter_var` + strip CRLF; `modules/pkb/forms/` (mail yatim)
  dihapus. Spam relay tanpa captcha tetap risiko rendah yang diterima.
- ~~`modules/pengaturan/key.php` hardcoded~~ → kunci dari env
  `DISHUB_AUTH_KEYS`.
- ~~CORS `modules/api/` `*`~~ → whitelist `DISHUB_API_ALLOWED_ORIGINS`
  via `sim_api_cors_headers()` di `core/api_key.php`.
- ~~Kredensial DB hardcoded di `modules/api/*`~~ → `new mysqli(...)` inline
  diganti `assets/config.php` (`.env`).
- ~~Interpolasi SQL sisa~~ → `get_trayek`/`get_pegawai` prepared statement;
  `bersihkanInput()` dihapus; sisanya internal/escaped (by design).
- ~~`SELECT *` di `modules/api/read_*`~~ → kolom eksplisit (least-privilege).

Verifikasi: `php -l` seluruh file yang diubah — 0 syntax error. Uji
fungsional end-to-end via browser direkomendasikan sebelum rilis.

---

## Audit Menyeluruh 6 Desember 2026 (putaran 2)

Audit ulang seluruh lini: kebocoran data, SQLi, XSS, injeksi header, upload,
CORS, dan endpoint publik.

### Diperbaiki pada audit ini

- **`modules/lalin/process_contact.php`** — header injection via
  `Reply-To: ['email']` mentah + field tanpa validasi diperbaiki:
  validasi wajib + `filter_var` email + strip CRLF + `From:` dummy tetap.
- **`modules/pkb/forms/`** — dihapus (3 file `php-email-form` yatim,
  `contact@example.com`, path include rusak `../assets/vendor/`;
  vektor spam relay tidak terpakai).

### Temuan putaran 2 — status penyelesaian

Semua temuan di bawah **sudah ditutup** (perbaikan oleh maintainer +
tindak lanjut sesi audit yang sama):

- **TINGGI — `modules/api/read_*.php` (4 file) + `tambah_kendaraan_masuk.php`**
  ~~`new mysqli("localhost","root","","dishub_sim")` hardcoded~~ → kini
  memakai `assets/config.php` (`.env`); `SELECT *` diganti kolom eksplisit
  (least-privilege): `kendaraan` (6), `kendaraan_masuk` (7), `pegawai` (7),
  `pelayananumum` (7 kolom).
- **SEDANG — inkonsistensi koneksi API** → seluruh `modules/api/*`
  seragam via `koneksi.php` shim → `config/database.php`.
- **SEDANG — `modules/pengaturan/key.php`** → kunci dari env
  `DISHUB_AUTH_KEYS` (bukan hardcoded lagi).
- **SEDANG — login tanpa rate limit** → `modules/auth/login.php`:
  maks 5x gagal → kunci 60 detik (`login_attempts`/`login_lock_until`);
  `session_regenerate_id(true)` pasca-`password_verify`; counter reset
  saat login berhasil.
- **RENDAH — session cookie flags** → `session_set_cookie_params()`
  `HttpOnly`/`Secure`/`SameSite=Lax` di `core/auth.php` + `config/app.php`.
- **RENDAH — CORS `Access-Control-Allow-Origin: *`** → whitelist
  `DISHUB_API_ALLOWED_ORIGINS` via `sim_api_cors_headers()`.
- **RENDAH — `modules/umum/admin/tambah_barang.php` upload** →
  `sim_save_upload()` (whitelist ekstensi + `getimagesize` + nama acak).
- **INFO — `SELECT *` API** → kolom minimal (lihat butir TINGGI).

### Diverifikasi aman

- SQLi: `cek_status.php` (LIKE via prepared), `pk_count()` (tabel/where
  literal internal), endpoint `get_*` API (`bind_param`), seluruh
  `proses_*`/handler memakai prepared statement atau whitelist.
- `view_file.php` (umum + admin): basename + regex nama + `realpath`
  confinement — aman dari path traversal.
- `core/api_key.php`: `hash_equals` + env `DISHUB_API_KEY` — solid.
- `sim_save_upload()`: whitelist ekstensi + `getimagesize` + nama acak.
- `config/app.php`: `display_errors=0` kecuali `APP_DEBUG=true`.
- `.htaccess` memblokir `.env`, direktori config/includes, dan file
  `.sql/.log/.md`.
- Backtick interpolasi SQL: semua sudah whitelist nama tabel/kolom tetap.

### Tindak lanjut (sesi yang sama)

- **`modules/auth/login.php`** — rate limiting brute-force: maks 5x gagal
  -> kunci 60 detik (`login_attempts`/`login_lock_until`);
  `session_regenerate_id(true)` setelah `password_verify` sukses
  (anti session-fixation); counter di-reset saat login berhasil.
- **`modules/api/read_*.php` (4 file)** — `SELECT *` diganti daftar kolom
  eksplisit (least-privilege): `kendaraan` (6 kolom), `kendaraan_masuk`
  (7 kolom), `pegawai` (7 kolom), `pelayananumum` (7 kolom).

---

## Status Akhir — 6 Desember 2026

Seluruh temuan audit (C1–C6, H1–H8, M1–M6, putaran 2) **sudah tertutup**.
Ringkasan kondisi terkini:

- **Auth & sesi**: guard `sim_require_login()`/`sim_require_kepala()` di
  semua handler tulis; registrasi khusus Kepala; session cookie hardened
  (`HttpOnly`/`Secure`/`SameSite=Lax`) + `session_regenerate_id` +
  rate limit login 5x/60 detik.
- **Data**: prepared statement untuk input user; `SELECT *` API → kolom
  eksplisit; `key.php` → env `DISHUB_AUTH_KEYS`.
- **Upload/file**: `sim_save_upload()` (whitelist + `getimagesize` + nama
  acak); `view_file.php` realpath confinement; unlink via `basename()`.
- **Web**: CSRF rollout penuh; escaping `e()` konsisten; Bootstrap 5.3.3
  seragam; CORS API whitelist env; `display_errors=0` non-debug.
- **Struktur**: monolith `modules/*` + layout `views/layouts/` + helper
  `core/`; handler `umum/admin/` terkonsolidasi (self-post + `?aksi=`);
  PKB flat + `_init.php`; `modules/api/*` pakai `assets/config.php`.

### Perubahan non-keamanan pasca-audit (saat ini)

- **UX navigasi**: `sim_safe_return_url()` (anti-open-redirect) di 30+
  file — tombol "Kembali"/"Batal" kontekstual + `history.back()`;
  `pengelolaan.php` dirapikan.
- **Publik**: tombol Login hanya di `index.php` root; statistik parkir
  (`Petugas`/`Lokasi`/`Parkir`/`Keluar`) diperbaiki via `pk_count()`;
  halaman publik parkir/lalin dibuat read-only tanpa guard admin;
  brandingDishub Fakfak menormalkan sisa "UPT PKB Gresik"; login/register
  redesign + register via WhatsApp.
- **Skema**: `database/dishub_sim.sql` disinkronkan — kolom
  `jenis_angkutan` + 6 kolom verifikasi PKB + tabel `tarif_parkir`/
  `tarif_terminal`.

### Sisa risiko yang diterima (by design / low)

- Tidak ada idle session timeout & 2FA — opsional.
- Form kontak tanpa captcha — risiko spam relay rendah.
- Sebagian query lama masih interpolasi tapi escaped/internal — jangan
  menambah pola baru (aturan AGENTS.md).
- File gambar yatim pada sebagian `hapus_*` lama — tidak menghapus file
  disk (dampak: penumpukan file, bukan keamanan).
- `key.php` memakai env `DISHUB_AUTH_KEYS` — tetap rahasia, jangan
  di-commit.

**Status: AMAN untuk deployment dengan catatan** — isi `.env` produksi,
set `APP_DEBUG=false`, dan uji fungsional end-to-end via browser.

### Tindak lanjut audit web — 6 Desember 2026

- **SEDANG — konfigurasi cookie sesi pada login**: `modules/auth/login.php`
  kini memuat `config/app.php` sebelum `core/Csrf.php`, sehingga sesi dimulai
  setelah cookie `HttpOnly`, `Secure` (saat HTTPS), dan `SameSite=Lax`
  dikonfigurasi.
- **SEDANG — akses direktori repositori**: `.htaccess` kini menolak akses
  HTTP ke `.git` dan isinya. Tetap pastikan aturan ini diterapkan oleh Apache
  (`mod_rewrite` aktif dan `AllowOverride` mengizinkan `.htaccess`) atau
  gunakan aturan setara pada konfigurasi virtual host.
