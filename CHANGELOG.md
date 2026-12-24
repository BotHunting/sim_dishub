# Changelog — SIM Dishub

Riwayat seluruh perbaikan, pembaruan fitur, dan perubahan penting pada
SIM Dishub (Laravel). Entri terbaru di atas.

Format mengikuti tanggal `YYYY-MM-DD`.

---

### 2026-12-25 — Perbaikan Kontras Teks & Standardisasi Ukuran Gambar Lintas Modul

- **Akar masalah kontras**: `public/assets/css/modern.css` memiliki aturan global `h1, h2, h3, h4, h5, h6 { color: var(--sim-text); }` yang menimpa warna putih warisan `.hero`/`.page-title`, sehingga judul di atas foto/gradient gelap tampil gelap dan sulit dibaca.
- **Perbaikan kontras (`public/assets/css/modern.css`)**: aturan heading global diubah menjadi `color: inherit` (konten terang tetap gelap, wadah gelap mewarisi warna terang); ditambahkan aturan `color: #ffffff !important` + `text-shadow` halus untuk `.hero h1..h4`, `.hero p`, `.page-title h1..h4`, `.page-title p/.breadcrumb/.breadcrumbs`, dan `.banner.text-white`; gradient overlay hero diseragamkan menjadi `linear-gradient(120deg, rgba(15,23,42,.82) 0%, rgba(15,76,129,.65) 100%)`; footer `.copyright`/`.credits` dicerahkan (`#94a3b8`/`#cbd5e1`) dan grup menu sidebar admin dinaikkan kontrasnya (`rgba(255,255,255,.6)`); badge jabatan di `pkb/pegawai.blade.php` memakai `text-dark` untuk latar `info`/`warning`.
- **Utilitas gambar terpusat**: `.hero-banner-img` (`width:100%; min-height:420px; object-fit:cover; object-position:center`, mobile `320px`), `.card-photo` (`aspect-ratio:16/10; object-fit:cover; border-radius:12px 12px 0 0`), `.content-photo` (`aspect-ratio:16/10`), `.foto-pegawai` (`width:100%; aspect-ratio:1/1; object-fit:cover; object-position:top center`), `.foto-pegawai-sm` (tetap `64px` dengan `flex-shrink:0`), serta `.admin-thumb`/`.admin-thumb-sm` (`max-height:180px; object-fit:cover; border-radius:8px`) ditambahkan di `modern.css`; kelas admin padanannya dicerminkan di inline style `resources/views/layouts/admin.blade.php`.
- **Penerapan lintas modul**: kelas utilitas dipasang pada seluruh foto hero/kartu/avatar/thumbnail di view modul `public/home`, `umum` (`index`, `transparansi`), `parkir` (`index`, `public-tampil-parkir`, `public-tampil-petugas`, `info`, `crud-edit-parkir`, `crud-edit-petugas`), `terminal` (`index`, `tampil_terminal`, `tampil_petugas`, `laporan`, `terminal_form`, `petugas/form`), `pkb` (`index`, `courses`, `events`, `about`, `pegawai`, `pegawai-form`), `lalin` (`index`, `tentang_atcs`), `publik` (`courses`, `events`, `pegawai`, `tentang`), `pengaturan` (`layanan-index`, `layanan-edit`), dan `umum/admin` (`pengelolaan`, `laporan_inventaris`, `edit_barang`) serta `umum/pengelolaan`.
- **Fallback gambar rusak**: ditambahkan `public/assets/img/placeholder.svg` dan `public/assets/js/img-fallback.js` (listener error capture + deteksi gambar gagal saat `DOMContentLoaded`) yang dimuat di `layouts/public.blade.php` dan `layouts/admin.blade.php` via atribut `data-img-placeholder` pada `<body>`; foto eksternal PKB (`pkb/pegawai.blade.php`) dan preview URL di `pkb/pegawai-form.blade.php` mendapat `onerror` eksplisit ke placeholder.
- **Verifikasi**: `view:clear`, `config:clear`, dan `view:cache` sukses; smoke test seluruh route publik utama (`/`, `/transparansi`, `/umum`, `/umum/pelayanan`, `/info/terminal`, `/terminal*`, `/parkir*`, `/info/lalin`, `/lalin*`, `/pkb`, `/pkb/pengajuan`, `/pkb/cek-status`, `/publik/transparansi`, `/publik/pegawai`) HTTP 200; pengecekan browser Playwright desktop `1440×900` dan mobile `390×844` memastikan heading/paragraf hero & page-title `rgb(255,255,255)`, overlay gradient `.82/.65` aktif, kartu `16/10` `object-fit:cover` radius `12px 12px 0 0`, avatar `1/1`, avatar kecil admin `64×64`, tanpa overflow horizontal; uji gambar rusak berhasil jatuh ke `placeholder.svg`.

### 2026-12-25 — Fix 404 `%2F` pada `/umum/tambah-pelayanan` (Parameter `return` ke Query String)

- **Akar masalah**: `resources/views/umum/pelayanan.blade.php` memakai `url('/umum/tambah-pelayanan', ['return' => request()->getRequestUri()])`. Argumen kedua `url()` adalah *path parameter*, sehingga array `return` di-append sebagai path segment dengan slash ter-encode (`/umum/tambah-pelayanan/%2Fsim_dishub%2Fpublic%2Findex.php%2Fumum%2Fpelayanan`) → Apache 404, padahal route `GET /umum/tambah-pelayanan` di `routes/modules/umum.php` sudah tanpa `{return}`.
- **`resources/views/umum/pelayanan.blade.php`** — tautan **Tambah Pelayanan** diubah ke `route('umum.tambah-pelayanan', ['return' => request()->fullUrl()])` agar `return` dikirim sebagai query string `?return=...`. Tombol **Kembali** di `umum/tambah_pelayanan.blade.php` tetap memakai `safe_return_url(request('return'), '/umum/pelayanan')` (URL absolut eksternal ditolak → aman jatuh ke fallback `/umum/pelayanan`).
- **Audit view lain** — tidak ada lagi parameter `{return}` di path route manapun; seluruh `return` elsewhere sudah memakai query string `?return=...` + `safe_return_url()`. Perbaikan serupa: 3 tombol sortir di `resources/views/umum/sdm.blade.php` diubah dari `url('/umum/sdm', ['sort' => ...])` (yang menghasilkan path segment `/umum/sdm/nama_jabatan` 404) ke `route('umum.sdm', ['sort' => ...])` sesuai `$request->query('sort')` di `SdmController`.
- **Verifikasi**: `route:clear` + `view:clear` + `view:cache` sukses; `route:list` memuat `GET/POST umum/tambah-pelayanan` tanpa `{return}`; smoke test via `artisan serve` — `/umum/pelayanan` 200 → link `?return=http%3A%2F%2F...%2Fumum%2Fpelayanan` → `/umum/tambah-pelayanan` **HTTP 200**, tombol **Kembali** → `/umum/pelayanan` **HTTP 200**.

### 2026-12-25 — Modernisasi Tampilan Publik SIM Dishub (White-Label Modern)

- **Font self-hosted** — Plus Jakarta Sans (variable woff2, `public/assets/fonts/`) menggantikan Google Fonts Open Sans/Poppins/Raleway; `@font-face` + `font-display: swap` di `modern.css` — tetap patuh CSP `font-src 'self'`, tanpa request CDN eksternal.
- **`public/assets/css/modern.css`** (baru, dimuat setelah `main.css`) — design tokens `:root` (`--sim-primary:#0f4c81`, `--sim-accent:#0ea5e9`, `--sim-surface:#f8fafc`, radius 14–18px, shadow halus), tipografi modern, `::selection`/focus ring/scrollbar tematik, `prefers-reduced-motion`, dan komponen: navbar frosted glass, hero scrim gradient, KPI card, bento service card, `.page-title` gradient, polish card/tabel/button, `.sim-steps` stepper, footer profesional.
- **`public/assets/js/modern.js`** (baru) — toggle class `.scrolled` pada navbar sticky → efek frosted glass (`backdrop-filter: blur(12px)`, bg `rgba(255,255,255,.92)`) saat scroll.
- **`resources/views/layouts/public.blade.php`** — link Google Fonts dihapus; `modern.css` + `modern.js` dimuat dengan cache-busting `filemtime`; aturan Login Petugas hanya di `/` & Dashboard Kerja untuk user login tetap; `@yield('module_nav')` per modul utuh.
- **`resources/views/public/home.blade.php`** — hero dengan scrim gradient `linear-gradient(120deg, rgba(15,23,42,.82), rgba(15,76,129,.58))`, 2 CTA ("Ajukan / Cek Layanan" → `/umum`, "Transparansi Data" → `/publik/transparansi`), **5 quick chips** pintasan layanan (Cek Status PKB, Lokasi Parkir, Armada Terminal, Live CCTV, Pelayanan Umum); statistik menjadi **KPI card** berikon (`bi-people`, `bi-clipboard2-pulse`, `bi-patch-check`, `bi-box-seam`) + `tabular-nums`; 6 kartu layanan menjadi bento card dengan badge status ("Aktif"/"Terbuka") + hover `translateY(-4px)`; seksi Visi-Misi & 3 Pilar (why-us) mendapat whitespace lega + card styling.
- **Seluruh sub-modul publik** otomatis ikut modern karena memakai class shared: `.hero` (scrim baru), `.page-title` (gradient primary untuk `/umum`, `/terminal`, `/parkir/*`, `/lalin/*`, `/pkb/*`, `/publik/transparansi`), `.section-title`, `.card`, `.table`, `.features-item` — footer putih-label `$instansi` tetap 100%.
- **Verifikasi**: `view:cache` sukses; smoke test 12 halaman publik (`/`, `/umum`, `/terminal`, `/parkir`, `/lalin`, `/pkb`, `/publik/transparansi`, `/pkb/pengajuan`, `/pkb/cek-status`, `/parkir/daftar-parkir`, `/parkir/tampil-parkir`, `/lalin/live`) semua HTTP 200; aset `modern.css`/`modern.js`/font woff2 → 200; browser check — font Plus Jakarta Sans aktif, hero 57.6px/800, navbar `.scrolled` aktif saat scroll, 5 chips + 4 ikon KPI + 6 badge + 2 CTA ter-render; detector impeccable hanya menyisakan warning font (di-pin brief).

### 2026-12-25 — Pemisahan Changelog ke `CHANGELOG.md` + Refresh README

- **`CHANGELOG.md`** (baru) — seluruh riwayat perbaikan & pembaruan sistem dipindah dari `README.md` ke file tersendiri agar README ringkas dan CHANGELOG menampung histori lengkap.
- **`README.md`** — ditulis ulang dengan format khas repo GitHub: badge stack, fitur unggulan per modul, tabel tech stack & struktur proyek, quick start, ringkasan hardening, tautan dokumentasi (`docs/`), catatan migrasi, dan perintah verifikasi.

### 2026-12-25 — Migrasi Dokumentasi ke `docs/` + Audit & Update Dokumen Laravel

- **Pemindahan file:** `legacy/docs/{ARCHITECTURE,AUDIT,PRD}.md` → `docs/` (lokasi standar proyek Laravel); `legacy/docs/` kini kosong — `legacy/` tetap arsip kode PHP native.
- **`docs/ARCHITECTURE.md`** — ditulis ulang penuh untuk kondisi Laravel 13: 64 controller, 39 model, 132 view, ~236 route per `routes/modules/*`, services (`AuditService`, `PkbService`, `TerminalService`, `TataUsahaService`), middleware (`auth`/`kepala`/`api.key`/`SecurityHeaders`), `safe_return_url()`, white-label `$instansi`, dan tabel deviasi yang diketahui (GET+token untuk link hapus warisan, `url()` vs `route()`).
- **`docs/PRD.md`** — diperbarui ke **v2.0**: stack Laravel 13/PHP 8.6, fitur white-label `pengaturan_instansi`, audit log, live clock armada, combobox PKB, foto URL, standardisasi tombol Kembali; bagian "Ruang Lingkup Masa Depan" direvisi — migrasi Laravel & hardening inti ditandai selesai, sisa hutang didokumentasikan.
- **`docs/AUDIT.md`** — ditambah bagian **"Audit Sistem Laravel — 25 Desember 2026"** di atas: postur keamanan route/middleware terkini, temuan L1–L6 (termasuk fix `pegawai_pkb.id` AUTO_INCREMENT & `ValueError` foto PKB), rekomendasi lanjutan; konten audit PHP native lama dipertahankan sebagai arsip di bagian bawah.
- **Referensi diperbarui:** `AGENTS.md`, `README.md`, dan link `legacy/README.md` kini menunjuk `docs/` (bukan `legacy/docs/`).
- **Hasil audit route:** seluruh route tulis terverifikasi di dalam grup `middleware('auth')`; endpoint POST publik yang tersisa memang disengaja (kontak, pengajuan & cek status PKB, `get_jabatan`).

### 2026-12-24 — Penyatuan Input Cari & Dropdown Kendaraan menjadi Combobox (Terminal & Parkir)

- **`public/assets/vendor/tom-select/`** (baru, self-hosted v2.3.1) — `tom-select.complete.min.js` + `tom-select.bootstrap5.min.css` (tema Bootstrap 5, tanpa jQuery, tanpa CDN runtime → tetap patuh CSP `script-src 'self'`).
- **`resources/views/layouts/admin.blade.php`** — memuat CSS Tom Select di `<head>` dan JS sebelum `searchable-select.js`.
- **`public/assets/js/searchable-select.js`** — ditulis ulang: auto-init `new TomSelect()` pada `select[data-searchable]` dengan `create:false`, `allowEmptyOption`, `maxOptions:1000`, plugin **`clear_button`** (tombol silang reset), placeholder dari opsi kosong, `no_results` Bahasa Indonesia, dan **custom `score`** yang mencari ke `text` + `value` + peta `data-cari` per option (case-insensitive, normalisasi spasi). Input `<input>` pencarian terpisah yang sebelumnya disisipkan JS **dihapus** — kini 1 kolom combobox.
- **`terminal/partials/form_keluar.blade.php`** & **`parkir/crud-pembayaran.blade.php`** — tidak perlu diubah lagi; atribut `data-searchable`/`data-cari` yang sama kini diproses Tom Select.
- **Auto-fill terjaga**: Tom Select memicu event `change` native pada `<select>` asli → handler existing (XHR `get-trayek`, `get-asal-terminal`, dll. di terminal; pengisian `waktu_masuk`/`lokasi`/tarif di parkir) tetap berjalan.
- **Verifikasi browser**: `/terminal/armada` — ketik `kokas` di combobox → 3 opsi (W1932E, PB9999F, PB8524F), `setValue('W1932E')` → `trayek=E`, `asal_terminal=TERMINAL KOKAS` terisi; `/parkir/pembayaran` — ketik `mobil` → W3894T, tombol clear tampil, pilih kendaraan → `waktu_masuk`+`lokasi_parkir` terisi. `view:clear` bersih; ketiga aset 200.

### 2026-12-24 — Pencarian Keyword pada Dropdown "Pilih Kendaraan" (Terminal & Parkir)

- **`public/assets/js/searchable-select.js`** (baru) — enhancement vanilla JS tanpa dependensi: auto-init pada `select[data-searchable]`, menyisipkan input `type=search` di atas select, memfilter `<option>` real-time (case-insensitive, normalisasi spasi, cocok ke `data-cari` option atau `textContent`). Opsi placeholder (`value=""`) selalu tampil.
- **`resources/views/layouts/admin.blade.php`** — memuat `searchable-select.js` sebelum `@stack('scripts')` (berlaku untuk semua halaman admin).
- **Terminal** — `terminal/partials/form_keluar.blade.php`: select `nomor_kendaraan` diberi `data-searchable` + placeholder "Cari nomor / trayek / asal terminal..."; tiap option membawa `data-cari` (gabungan nomor + jenis + trayek + asal). `app/Http/Controllers/Terminal/KendaraanController.php::nomorMasukDenganJenis()` kini menyertakan `trayek` & `asal_terminal` terbaru per nopol (dari `kendaraan_masuk`, fallback `jenis` dari `kendaraan_keluar`) sehingga pencarian menjangkau trayek & asal terminal, bukan hanya plat nomor. Berlaku di `/terminal/armada` & `/terminal/tambah-kendaraan` (partial dipakai `kendaraan/form` + `tambah`).
- **Parkir** — `parkir/crud-pembayaran.blade.php`: select `#kendaraan` (form pembayaran/retribusi) diberi `data-searchable` + `data-cari` = nomor + jenis + lokasi parkir. Audit select lain di modul parkir: tidak ada picker kendaraan lain (tambah-kendaraan pakai input teks).
- **Verifikasi browser**: `/terminal/armada` — ketik `kokas` → 3 kendaraan (cocok `asal_terminal`), `w12` → W1255L, spasi/kase diabaikan; auto-fill AJAX (`trayek`, `asal_terminal`, `waktu_kedatangan`, `jenis_angkutan`) tetap jalan normal. `/parkir/pembayaran` — ketik `motor` → 3 dari 4 kendaraan tersaring. `php -l` controller 0 error; `view:clear` bersih.

### 2026-12-24 — Hapus Fitur Absensi, Sisakan Lembar Absen Khusus Cetak

- **Konteks**: pencatatan absensi diambil alih kepegawaian/BKD; fitur **Lembar Absen** dipertahankan hanya untuk cetak cadangan bila aplikasi BKD error. Tabel `riwayat_absensi` **tidak** di-drop — data historis aman.
- **Route dihapus** (`routes/modules/umum.php`): `GET/POST /umum/admin/absensi` (input+hapus), `/umum/admin/laporan-absensi`, `/umum/admin/cetak-laporan-absensi`.
- **Route dipertahankan**: `/umum/admin/absensi-form` (form lembar absen) dan `/umum/admin/cetak-absensi` (cetak A4 daftar hadir, POST-driven).
- **`app/Http/Controllers/Umum/Admin/AbsensiController.php`** — dirampingkan: method `absensi()`, `laporanAbsensi()`, `cetakLaporanAbsensi()`, helper `acakWaktuPagi/Sore`, dan import `RiwayatAbsensi`/`AuditService`/`Validator` dihapus; tersisa `absensiForm()` + `cetakAbsensi()` (query `pegawai` + urutan seksi untuk cetak).
- **View dihapus**: `umum/admin/{absensi,laporan_absensi,cetak_laporan_absensi}.blade.php`.
- **`umum/admin/pegawai.blade.php`** — tombol **Absensi** dihapus; tombol **Lembar Absen** diganti label **"Lembar Absen (Cetak)"**.
- **`umum/admin/laporan.blade.php`** — tombol/link **Absensi** ke `laporan-absensi` dihapus.
- **`umum/admin/absensi_form.blade.php`** — judul → "Lembar Absen (Cetak)"; kedua link Kembali kini ke `/umum/admin/pegawai` (tujuan lama sudah tidak ada).
- **`DashboardController`** — teks kartu Kepegawaian "…& absensi" → "…& lembar absen".
- **Catatan**: `PublikController` (transparansi) tetap menampilkan count `riwayat_absensi` sebagai data statistik publik — bukan tautan ke fitur absensi.
- **Verifikasi**: `php -l` 0 error; `route:list` hanya menyisakan `absensi-form` + `cetak-absensi`; live test login admin → `/umum/admin/absensi-form` 200, `/umum/admin/absensi` & `/laporan-absensi` 404, `/pegawai` 200 dengan tombol "Lembar Absen (Cetak)".

### 2026-12-24 — Fix Undefined Variable `$isStaff` di `umum/admin/pelayanan`

- **Akar masalah**: `resources/views/umum/admin/pelayanan.blade.php` memakai `@if (! $isStaff)` (baris 17, tombol Riwayat khusus non-Staff) tetapi `Umum\Admin\PelayananController@index` tidak mengirim variabel `isStaff` — audit seluruh `app/Http/Controllers/Umum/Admin/` menunjukkan hanya controller ini yang melewatkannya (13 controller lain sudah mengirim `isStaff`).
- **`app/Http/Controllers/Umum/Admin/PelayananController.php`** — `index()` kini mengirim `'isStaff' => auth()->user()->rules === 'Staff'` (pola sama dengan `isKepala` dan controller lain).
- **`resources/views/umum/admin/pelayanan.blade.php`** — pengaman `@php $isStaff = $isStaff ?? (auth()->user()?->rules === 'Staff'); @endphp` di awal `content` agar tidak pernah `Undefined variable` bila dirender dari route lain.
- **Verifikasi**: audit 20 view `umum/admin/` — tidak ada pemakaian `$isStaff` lain tanpa controller yang mengirimnya; `view:cache` kompilasi sukses; login admin → `GET /umum/admin/pelayanan` **HTTP 200** normal.

### 2026-12-25 — PKB Pegawai: Foto Upload → Link Gambar URL + Label Combobox Disederhanakan + Fix `ValueError`

- **`app/Http/Controllers/Pkb/PegawaiController.php`** — `uploadFoto()`/`getimagesize()` **dihapus** (sumber `ValueError: Path must not be empty` pada baris 122). Input `foto` kini **link gambar URL** opsional via `fotoDariRequest()`: kosong → `''`; wajib `http(s)://` + `FILTER_VALIDATE_URL`, selain itu ditolak dengan `flash_error`. `simpan` menyimpan URL apa adanya; `update` kosong = tidak diganti, valid = ganti (file lokal legacy tetap dihapus via `hapusFoto` yang kini mengabaikan URL).
- **`database/migrations/2026_12_25_000000_add_auto_increment_pegawai_pkb_id.php`** — fix bug pre-existing: `pegawai_pkb.id` tidak AUTO_INCREMENT/PRIMARY KEY sehingga `insertGetId` selalu gagal `SQLSTATE 1364` (tambah pegawai tidak pernah berhasil sejak migrasi). `ALTER TABLE ... MODIFY id INT AUTO_INCREMENT PRIMARY KEY` (11 baris existing, id unik — aman).
- **`resources/views/pkb/pegawai-form.blade.php`** — `<input type="file">` → `<input type="url" name="foto">` + preview gambar live (JS `input` event, hanya untuk `http(s)`); `enctype` multipart dihapus; foto lama tetap tampil (URL langsung / file lokal via `asset()` + `onerror` hide).
- **`resources/views/pkb/pegawai-form.blade.php` (combobox)** — label `<option>` disederhanakan menjadi **nama saja**; `data-jabatan`/`data-nip` tetap ada sehingga auto-fill Jabatan tidak berubah.
- **`resources/views/pkb/pegawai.blade.php`** — resolver `$resolveFoto()`: URL `http(s)` dipakai langsung, nama file lokal lama → `asset('assets/img/trainers/...')`, kosong/tidak valid → inisial placeholder (sudah ada).
- **Verifikasi** (tinker, data uji dihapus setelahnya): simpan URL → `foto='https://example.com/foto-pegawai.jpg'`; simpan kosong → `foto=''`; invalid `'bukan-url'` → ditolak 0 baris; update URL → ganti, kosong → tetap. Baris uji `id=1` sempat tertimpa saat uji update dan **sudah dipulihkan** ke nilai dump (`Pensiun`/`-`/nama file lama). `php -l` 0 error, `view:cache` sukses.

### 2026-12-24 — Combobox "Nama Pegawai" PKB dari Tabel `pegawai` (Tom Select + Auto-fill Jabatan)

- **`app/Http/Controllers/Pkb/PegawaiController.php`** — `create()` & `edit()` kini mengirim `daftarPegawai` (`Pegawai::orderBy('nama')`, kolom `id/nama/nip/jabatan`).
- **`resources/views/pkb/pegawai-form.blade.php`** — input teks `nama` diganti `<select data-searchable data-search-create="1">`: 1 kolom combobox Tom Select (label `Nama — Jabatan (NIP)`, `data-jabatan`/`data-nip` per option); **auto-fill Jabatan/Tugas** saat memilih dari daftar; mode `create` tetap bisa mengetik nama baru (submit sebagai `nama`); dukungan `old('nama')` + option sintetik untuk nama di luar daftar (mode edit); validasi wajib via JS submit-guard (hindari error "form control not focusable" pada select tersembunyi Tom Select).
- **`public/assets/js/searchable-select.js`** — atribut baru `data-search-create="1"` → `create:true` + `createFilter` (input kosong tidak bisa dibuat); combobox lain tidak terdampak (`create:false` default).
- **Verifikasi browser** (login admin): `/pkb/tambah-pegawai` memuat **62 pegawai**; ketik `muti` → 1 hasil (ABDUL MUTI RUMADAN); pilih pegawai → `jabatan` terisi otomatis; ketik `TEST NAMA BARU` → opsi "Add" muncul dan nilai tersimpan sebagai `nama`; `view:cache` sukses.

### 2026-12-24 — Tambah Tombol "Kembali" ke Sub-Halaman yang Belum Punya

Audit ulang seluruh view: landing page modul (`/parkir/info`, `/parkir/laporan`, `/parkir/pengaturan-biaya`, `/terminal/info`, `/terminal/laporan`, `/terminal/armada`, `/pkb/dashboard`, `/umum/admin/*`, halaman publik dengan navbar) memang destinasi sidebar — tidak perlu Kembali. Yang ditambah hanya **sub-halaman** tanpa navigasi induk:

- **`parkir/crud-pembayaran`** (Proses Pembayaran) — Kembali → `/parkir/info` via `safe_return_url`.
- **`parkir/crud-daftar-lokasi`** — Kembali → `/parkir/info`.
- **`parkir/crud-daftar-petugas`** — Kembali → `/parkir/info`.
- **`pkb/pegawai`** (Data Pegawai PKB) — Kembali → `/pkb/dashboard`.
- **`pengaturan/akun/hapus`** (konfirmasi hapus admin) — Kembali → `route('pengaturan.akun')` di header.

Semua memakai `safe_return_url(request('return'), fallback)` agar konsisten dengan audit sebelumnya. Verifikasi: `view:cache` kompilasi sukses.

### 2026-12-24 — Audit & Standardisasi Semua Tombol "Kembali" Lintas Modul (`safe_return_url`)

- **Helper global baru** `app/Support/helpers.php` → `safe_return_url(?string $candidate, string $fallback)`: delegasi ke `TataUsahaService::safeReturnUrl` (tolak kosong/eksternal/`javascript:`/traversal) **plus** penolakan URL yang sama dengan halaman aktif (anti redirect loop). Dimuat via `require_once` di `AppServiceProvider::register()` dan terdaftar di `composer.json` `autoload.files`.
- **`TataUsahaService::safeReturnUrl`** — whitelist regex diperluas agar query string internal (`?status=aktif&return=...`) tidak ikut ter-reject (sebelumnya `=`/`&` ditolak → return ke daftar terfilter selalu jatuh ke fallback).
- **Helper privat yang dilemahkan disatukan** ke `safe_return_url`: `TerminalService::safeReturnUrl`, `ParkirCrudHelpers::parkirReturnUrl`, `UmumPublicController::safeReturnUrl`, `InventarisController::safeReturn`, `LaporanTuController::safeReturn`, `Pkb\DashboardController::safeKembali` (tetap dibatasi prefix `/pkb/dashboard`).
- **View — pola `onclick="history.back()"` dihapus** (22 tautan): `history.back()` mengabaikan href yang disanitasi dan bisa kembali ke halaman eksternal; kini semua tombol Kembali/Batal memakai `href="{{ safe_return_url(request('return'), '<fallback>') }}"` dengan fallback ke induk modul. File: `terminal/terminal_form`, `terminal/kendaraan/{edit_keluar,edit_masuk,form,tambah}`, `terminal/petugas/form`, `umum/admin/{bidang_form,jabatan_form,seksi_form,pegawai_form,edit_barang,tambah_barang,pinjam_barang,peminjaman,laporan_inventaris}`, `umum/tambah_pelayanan`.
- **View parkir** — `crud-{edit-lokasi,edit-parkir,tambah-parkir,edit-petugas,tambah-petugas}`: `href="{{ $return_url }}"` → `safe_return_url(request('return'), ...)` (fallback `/parkir/info` atau `/parkir/daftar-lokasi`).
- **Cetak A4** — `umum/admin/cetak_absensi` & `cetak_inventaris`: tombol Kembali diberi class `no-print` + rule `@media print .no-print{display:none}` (parkir/terminal/pkb cetak sudah punya `no-print`).
- **Hasil audit target** — semua tautan Kembali hardcode diverifikasi ke `route:list`: `/umum/laporan`, `/lalin/cctv`, `/pkb/dashboard`, `/pkb`, `/pkb/pegawai`, `/terminal/laporan`, `/parkir/laporan`, `/umum/admin/*`, `/pengaturan/layanan`, `/dashboard` semuanya route valid (tidak ada 404/loop; `pengaturan/layanan-index` → hub `/pengaturan/layanan` sudah benar).
- **Verifikasi**: `php -l` 9 file 0 error; `view:clear`+`view:cache` sukses; `safe_return_url` diuji via tinker (path internal lolos, `https://evil.com`/`javascript:`/kosong → fallback); smoke `/` & `/umum/pelayanan` HTTP 200.

### 2026-12-24 — Perapian Duplikasi Menu "Menu Pengaturan" vs "Pengaturan Layanan & Testimoni"

- **`resources/views/layouts/admin.blade.php`** — tautan **Menu Pengaturan** (`/pengaturan`, halaman hub kartu yang isinya sama dengan menu layanan) **dihapus** dari sidebar grup Sistem; tersisa **Manajemen Akun Admin**, **Audit Log Aktivitas**, **Identitas Website**, dan **Pengaturan Layanan & Testimoni**. Route `GET /pengaturan` tetap ada (halaman hub masih bisa diakses langsung), namun tidak lagi didaftarkan di sidebar sehingga tidak ada kebingungan duplikat.
- **`resources/views/pengaturan/layanan-menu.blade.php`** — tombol "← Kembali ke Pengaturan" → "← Kembali ke Dashboard" (`/dashboard`).
- **`resources/views/pengaturan/identitas.blade.php`** — tombol Kembali → `/pengaturan/layanan` (bukan lagi hub `/pengaturan`).
- **`resources/views/layouts/public.blade.php`** — tautan "Setting" pada dropdown Profil & Kontak (user non-Staff) → `/pengaturan/layanan`.
- **Active state** — `/pengaturan/layanan*` hanya menyalakan item `sistem-layanan` (sudah benar via `activeMenu` dari `LayananController`); tidak ada item sidebar lain yang ikut aktif.
- **Verifikasi**: `route:list` 12 route GET `/pengaturan*` (semua route layanan/testimoni dipertahankan); `view:cache` kompilasi sukses; tidak ada lagi tautan view yang mengarah ke `/pengaturan`.

### 2026-12-24 — CRUD Identitas Website & Instansi (White-Label Multi-Daerah)

- **`app/Models/PengaturanInstansi.php`** (baru) — model `pengaturan_instansi` (single row `id=1`, `$timestamps=false`); `DEFAULTS` bawaan; `current()` mengambil baris id=1 dan **meng-cache array atribut** via `Cache::rememberForever('pengaturan_instansi')` (bukan objek model — menghindari `__PHP_Incomplete_Class` saat unserialize); `clearCache()` dipanggil tiap perubahan.
- **`app/Providers/AppServiceProvider.php`** — `View::share('instansi', ...)` di `boot()` (try/catch + fallback `DEFAULTS`) sehingga `$instansi` tersedia di **semua view** publik, admin, dan cetak A4.
- **Routes** (`routes/modules/pengaturan.php`, grup `auth`+`kepala`) — `GET /pengaturan/identitas`, `POST /pengaturan/identitas`, `POST /pengaturan/identitas/reset`.
- **`app/Http/Controllers/Pengaturan/IdentitasController.php`** (baru) — `edit`/`update`/`reset`: validasi semua field teks, `email`/`url`, `zona_waktu` whitelist (`Asia/Jakarta|Makassar|Jayapura`); upload **logo & favicon** (`png,jpg,jpeg,webp,ico` maks 2 MB) ke `public/uploads/instansi/` nama acak + hapus file lama; `reset` mengembalikan `DEFAULTS` + hapus upload kustom; semua mutasi dicatat `AuditService::log('pengaturan', ...)`.
- **`resources/views/pengaturan/identitas.blade.php`** (baru) — form 3 kartu (Identitas Daerah & Dinas / Kontak & Zona Waktu / Logo-Favicon-Pimpinan) + preview gambar + tombol **Simpan** & **Reset ke Default** (konfirmasi).
- **`resources/views/layouts/admin.blade.php`** — menu **Identitas Website** di grup Sistem (khusus Kepala); `<title>` & brand sidebar kini `{{ $instansi->nama_singkat }}`.
- **`resources/views/layouts/public.blade.php`** — `<title>`/meta default, favicon (`$instansi->favicon_path` fallback), brand navbar `nama_singkat`, footer alamat/telepon/email/website dari `$instansi`, copyright `nama_dinas + nama_daerah`.
- **~48 view Blade** — seluruh teks hardcode `DISHUB FAKFAK`, `Dishub Fakfak`, `Kabupaten Fakfak`, `Dinas Perhubungan [Kabupaten] Fakfak`, alamat (`Jl. Imam Bonjol`/`Jenderal Sudirman`), telepon `(0956) ...`, email `dishub*@...`, tagline hero, dan kop cetak A4 (`PEMERINTAH KABUPATEN FAKFAK` dst.) diganti ke `$instansi` — baris `@section()` memakai konkatenasi PHP, lainnya `{{ }}`. URL medsos/maps/play-store dibiarkan (di luar field yang tersedia).
- **Zona waktu** — `TerminalService::resolveWaktu()` dan `PembayaranController` kini memakai `PengaturanInstansi::current()->zona_waktu` (fallback `Asia/Jayapura`) untuk `now()` server-side.
- **Verifikasi**: `php -l` 0 error; `route:list` memuat 3 route; `view:cache` sukses; smoke test `/`, `/umum`, `/pkb/about`, `/terminal`, `/parkir`, `/lalin`, `/publik/transparansi` → 200 dengan `<title>` dinamis benar; login admin → `/pengaturan/identitas` 200; POST update mengubah DB + `audit_log`; POST reset mengembalikan DEFAULTS.

### 2026-12-24 — Live Clock Real-Time + Kunci Role pada Input Waktu (Terminal & Parkir)

- **`public/assets/js/live-clock.js`** (baru, dimuat di `layouts/admin.blade.php`) — helper reusable untuk `input[data-live-clock]`: update tiap 1 detik; format `time` (HH:mm:ss) atau `datetime` (YYYY-MM-DDTHH:mm:ss untuk `datetime-local`, auto-detect dari nilai atribut/`type`); nilai diambil dari **`new Date()` waktu lokal perangkat** (bukan `toISOString`/UTC); **`data-live-clock-locked`** → `readonly` permanen + gaya `bg-light` + tooltip kunci (role non-Kepala); tanpa locked (Kepala) input tetap bisa diedit — `focus`/`input`/`change` menghentikan auto-update input itu agar nilai manual tidak tertimpa.
- **Terminal** (`resources/views/terminal/partials/form_masuk.blade.php`, `form_keluar.blade.php`) — `waktu_kedatangan` (masuk) & `waktu_keberangkatan` (keluar) diberi `data-live-clock="true"` + **`step="1"`** sehingga detik terlihat dan bergulir terus tiap detik mengikuti jam setempat; non-Kepala mendapat `data-live-clock-locked readonly`; JS set-sekali bawaan dihapus (digantikan live clock).
- **Parkir** (`resources/views/parkir/crud-pembayaran.blade.php`) — `waktu_keluar` memakai `data-live-clock` (format jam); Kepala bisa edit (auto-update pause saat mengetik), Staff `readonly`+locked; `updateClock()` inline lama dihapus.
- **`app/Services/TerminalService.php`** — helper `resolveWaktu()`: `simpanMasuk`/`simpanKeluar` memaksa `now()` **Asia/Jayapura (WIT)** untuk non-Kepala (menutup bypass inspect-element); Kepala boleh nilai manual — selisih >60 detik dari now dicatat `AuditService::log('terminal','ubah-waktu-manual',...)`. `waktu_kedatangan` di form keluar tetap historis (tidak di-lock).
- **`app/Http/Controllers/Parkir/PembayaranController.php`** — `store()` menerima `waktu_keluar` manual hanya untuk Kepala (helper `parseWaktuKeluar` menerima `Y-m-d H:i:s`, `Y-m-dTH:i[:ss]`, atau `H:i[:ss]` = hari ini WIT); selisih >60 detik diaudit (`parkir/ubah-waktu-keluar`); non-Kepala selalu `now()`.
- **Verifikasi**: `php -l` 0 error, `view:cache` sukses; browser admin → jam berdetak & pause saat diedit (parkir & terminal); login Staff → kedua field `readonly`+`bg-light`+locked dan tetap berdetak; tinker transaction test — non-Kepala waktu dipaksa now(), Kepala manual `2020-01-01 10:00` tersimpan + audit_log tercatat.

### 2026-12-24 — Pemisahan "Lokasi Parkir" vs "Daftar Parkir" (Modul Parkir)

- **Rute baru** `GET /parkir/daftar-parkir` (`parkir.daftar-parkir`) di `routes/modules/parkir.php` (area publik, tanpa auth) → `Parkir\DaftarParkirController@index`.
- **`app/Http/Controllers/Parkir/DaftarParkirController.php`** (baru) — mengambil `Parkir::orderBy('id')` + `TarifParkir::orderBy('id')`; menyusun ringkasan tarif jam pertama per jenis kendaraan ("Motor Rp2.000 • Mobil Rp3.000 • Truk/Bus Rp5.000").
- **`resources/views/parkir/daftar-parkir.blade.php`** (baru) — halaman **Daftar Parkir**: kotak pencarian instan (filter client-side per baris + counter hasil), tabel **No | Nama Lokasi | Alamat | Kapasitas | Informasi Tarif**, dan tabel rincian **Tarif Retribusi Parkir** (jenis, jam pertama, per jam, maks 24 jam, >24 jam) dari `tarif_parkir`.
- **`/parkir/tampil-parkir` tetap galeri kartu foto** lokasi parkir (menu **Lokasi Parkir**) — tidak diubah.
- **Navbar modul Parkir** — item "Daftar Parkir" di `module_nav` keempat view (`parkir/{index,public-tampil-parkir,public-tampil-petugas,crud-daftar-kendaraan}`) kini mengarah ke `/parkir/daftar-parkir` dengan state `active` sendiri; "Lokasi Parkir" tetap ke `/parkir/tampil-parkir`.
- **Verifikasi**: `php -l` controller 0 error; `route:list` memuat `parkir/daftar-parkir`; `view:clear` bersih; kelima halaman parkir HTTP 200 dengan menu aktif yang benar (`/parkir/daftar-parkir` menampilkan 5 lokasi + tarif Motor/Mobil/Truk-Bus).

### 2026-12-24 — Menu Navigasi Spesifik per Modul Publik & Counter Beranda

- **`resources/views/layouts/public.blade.php`** — navbar kini mendukung `@section('module_nav')`: bila view mendefinisikannya, item menu diganti menu khusus modul (pola `@hasSection`/`@yield` di dalam `<ul>`); view tanpa section tetap memakai menu umum. Aturan Login Petugas hanya di `/` tetap berlaku — halaman turunan tidak menampilkan tombol Login berulang.
- **Menu modul publik (24 view)** — `@section('module_nav')` ditambahkan dengan status `active` via `request()->is()`:
  - **Parkir** (`parkir/{index,public-tampil-parkir,public-tampil-petugas,crud-daftar-kendaraan}`): Beranda, Lokasi Parkir, Daftar Parkir, Daftar Petugas, Daftar Kendaraan → `/parkir`, `/parkir/tampil-parkir`, `/parkir/tampil-petugas`, `/parkir/daftar-kendaraan` (semua route GET publik existing, data aktual `parkir`/`petugas_parkir`/`kendaraan`).
  - **Terminal** (`terminal/{index,tampil_terminal,tampil_kendaraan,tampil_petugas}`): Beranda, Daftar Terminal, Armada Masuk/Keluar, Petugas → `/terminal/tampil-*`.
  - **Lalin** (`lalin/{index,live,layanan,kontak,tentang_atcs}`): Beranda, Live CCTV, Layanan, Kontak & Pengaduan → `/lalin/live|layanan|kontak`.
  - **Umum** (`umum/{index,pelayanan,transparansi,tambah_pelayanan}`): Beranda, Pelayanan Masyarakat, Transparansi Data, Kontak → `/umum/*` + `/publik/kontak`.
  - **PKB** (`pkb/{index,about,courses,events,contact,pengajuan,cek-status}`): Beranda, Pengajuan, Cek Status → `/pkb`, `/pkb/pengajuan`, `/pkb/cek-status`.
- **`app/Http/Controllers/Public/HomeController.php`** — counter **Pelayanan** kini `Pelayananumum::count() + PelayananKantor::count()` (10 = 8 + 2); Pegawai (62), Selesai/Approved (4), Inventaris/`pengelolaan` (4) sudah membaca tabel aktual.
- **`resources/views/public/home.blade.php`** — teks fallback angka asli ditempatkan di dalam `<span class="purecounter">` sehingga statistik tampil benar bahkan tanpa JavaScript; animasi PureCounter tetap berjalan saat scroll.
- **Verifikasi**: 19 halaman menu modul semua HTTP 200 dengan nav modul yang benar dan tanpa tombol Login; `/` tetap menu umum + Login; `route:list` 234 route; `view:clear`+`config:clear` bersih.

### 2026-12-24 — Pemulihan & Penyelarasan Tampilan Halaman Publik Laravel

- **`resources/views/layouts/public.blade.php`** — tombol **Login Petugas** kini hanya tampil di halaman indeks `/` (aturan legacy `sim_is_root_index`); Dashboard Kerja/Logout tetap untuk user login. Footer dirapikan: heading "We Services"→"Layanan Kami", tautan "About us"/"Services"→Bahasa Indonesia, Services mengarah ke `/publik/courses`.
- **Alias route** (`routes/web.php`) — `/info/terminal`, `/info/parkir`, `/info/lalin` → redirect ke halaman modul; `/transparansi` → `/publik/transparansi`.
- **Nested `<main>` dihapus** di 11 view publik (layout sudah menyediakan `<main class="main">`): `terminal/{index,tampil_terminal,tampil_kendaraan,tampil_petugas}`, `pkb/{index,about,courses,events,contact,pengajuan,cek-status}` — HTML kini valid, tanpa padding dobel.
- **Terminal/Parkir/Lalin** — label hero "Get Started"→Bahasa Indonesia ("Lihat Terminal", "Tambah Kendaraan", dst.); bug URL `/parkir/kendaraan/tambah`→`/parkir/tambah-kendaraan`; counter statistik real (terminal 2/5/2, parkir 6/7/9, lalin CCTV 7); halaman `tampil_*` publik utuh dengan AJAX realtime.
- **PKB publik** — kelas hero `dark-background` dihapus (kelas tidak ada; overlay via `.hero:before`); teks Inggris→Indonesia (About→Tentang, placeholder form kontak, heading Why Us); harga `$` sisa template dihapus; testimoni placeholder Latin→Bahasa Indonesia; form pengajuan & modal riwayat cek-status diselaraskan.
- **Umum/Publik/Home** — link mati `href="#"` dipetakan ke modul nyata (layanan→`/parkir`/`/terminal`/`/pkb`, Read More→`/umum/transparansi`, Learn More→`/publik/tentang`); blok ikon media sosial kosong di `publik/pegawai` dihapus; breadcrumb "Home"→"Beranda"; form `tambah_pelayanan` diberi judul/breadcrumb + ringkasan error + CAPTCHA badge.
- **Aset** — gambar `trainers/trainer-*.jpg` (testimoni) disalin dari `legacy/modules/pkb/assets/img/trainers/` ke `public/assets/img/trainers/`; seluruh aset layout diverifikasi 200.
- **CSP** — `font-src` ditambah `data:` di `SecurityHeaders` (font bootstrap-icons embedded sebelumnya diblokir, console error hilang).
- **Verifikasi**: 33 halaman publik (/, /umum, /info/*, /transparansi, /terminal, /parkir, /lalin, /pkb/*, /publik/*, /umum/*, tampil_*) semua HTTP 200 dengan tepat satu `<main>`; `view:cache` kompilasi sukses; tidak ada gambar rusak/console error.

