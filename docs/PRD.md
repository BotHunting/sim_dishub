# Product Requirements Document: SIM Dishub

**Versi:** 2.0 (Laravel)
**Tanggal:** 25 Desember 2026
**Penulis:** Nobyta Nobi

> Versi 2.0 merefleksikan kondisi sistem **setelah migrasi ke Laravel 13**.
> Dokumen versi 1.0 (30 Mei 2024, PHP native) menjadi basis; seluruh
> referensi teknis diperbarui.

---

## 1. Pendahuluan

SIM Dishub adalah sistem informasi manajemen berbasis web yang dirancang
untuk menjadi platform terpusat bagi Dinas Perhubungan (Dishub)
Kabupaten/Kota. Sistem ini bertujuan untuk mendigitalkan, mengintegrasikan,
dan mengoptimalkan berbagai proses kerja, mulai dari administrasi internal,
manajemen kepegawaian, hingga pelayanan publik di bidang transportasi dan
perhubungan.

Sejak migrasi ke **Laravel 13 (PHP 8.6, arsitektur MVC)**, sistem ini menjadi
**white-label multi-daerah**: identitas instansi (nama dinas, alamat, kontak,
logo, zona waktu) dikelola lewat halaman **Identitas Website** tanpa mengubah
kode — sehingga dapat dipakai Dishub kabupaten/kota mana pun.

## 2. Sasaran dan Tujuan

- **Meningkatkan Efisiensi Operasional:** Mengotomatiskan proses manual seperti
  surat-menyurat, disposisi, pengelolaan inventaris, dan pelaporan.
- **Meningkatkan Pelayanan Publik:** Portal online bagi masyarakat untuk
  informasi dan pengajuan layanan (PKB, kontak, transparansi).
- **Sentralisasi Data:** Integrasi data unit kerja (Umum, Terminal, Parkir,
  Lalin, PKB) dalam satu database `dishub_sim`.
- **Meningkatkan Transparansi:** Data operasional (statistik pegawai,
  real-time terminal/parkir, informasi layanan) ditampilkan publik;
  `/publik/transparansi` menyediakan akses data.
- **Mempermudah Pengawasan dan Pelaporan:** Monitoring CCTV/ATCS, laporan
  harian/bulanan siap cetak A4.
- **Reusabilitas Antar Daerah:** White-label via `pengaturan_instansi`.

## 3. Pengguna Sistem (User Personas)

1. **Publik / Masyarakat Umum**
   - Kebutuhan: informasi umum, direktori pegawai, jenis layanan, pengajuan
     layanan online (PKB, kontak), cek status permohonan.
   - Akses: halaman publik tanpa login.

2. **Staf / Operator (kolom `admin.rules` = `Staff`)**
   - Kebutuhan: mengelola data operasional sesuai bidang (armada terminal,
     parkir, inventaris, surat/disposisi, testimoni).
   - Akses: wajib login; hak akses operasional modul.

3. **Pimpinan (kolom `admin.rules` = `Kepala`)**
   - Kebutuhan: pantau seluruh data, setujui/tolak, kelola akun admin,
     kelola identitas website, akses audit log.
   - Akses: login + middleware `kepala`; semua modul + menu Sistem.

## 4. Fitur dan Fungsionalitas

### 4.1 Portal Publik & Manajemen Konten
- **Beranda:** statistik ringkas, layanan populer, testimoni — seluruh teks
  identitas dari `$instansi`.
- **Profil/Tentang, Layanan, Kontak:** konten dinamis + peta lokasi.
- **Transparansi:** `/publik/transparansi` — akses data publik terstruktur.
- **Manajemen Testimoni & Menu Pelayanan:** CRUD testimoni (home/pegawai/
  pelayanan/sistem), menu layanan, dan jadwal pelayanan kantor — dikelola di
  **Pengaturan → Pengaturan Layanan & Testimoni**.

### 4.2 Manajemen Pengguna, Akses & Identitas
- **Login/Logout:** otentikasi `admin` (username+password, `Hash`), throttle.
- **Manajemen Akun Admin:** CRUD akun `Staff`/`Kepala` (Kepala only).
- **Identitas Website (white-label):** CRUD `pengaturan_instansi` — nama
  singkat navbar, nama dinas/pemda/daerah, tagline, visi, alamat, kode pos,
  telepon, email, website, zona waktu (WIB/WITA/WIT), logo, favicon, nama &
  NIP kepala dinas (fallback kop/tanda tangan cetak). Favicon & logo
  tervalidasi mime+2MB, nama acak, file lama dihapus.
- **Audit Log:** seluruh mutasi dicatat via `AuditService` ke `audit_log`;
  halaman Audit Log Aktivitas untuk Kepala.

### 4.3 Modul Administrasi Umum (Tata Usaha)
- **Kepegawaian:** data pegawai, jabatan, pangkat, seksi, bidang (admin).
- **Surat-Menyurat & Disposisi:** status Draft/Sent; Pending/Approved/Rejected;
  lampiran via link Google Drive; riwayat + cetak.
- **Inventaris & Peminjaman:** CRUD barang, pinjam/kembali dengan status;
  laporan inventaris cetak A4.
- **Absensi:** lembar absen cetak A4 (`.no-print` untuk tombol), riwayat
  absensi pegawai.
- **Pelayanan, SDM, Pengawasan:** halaman publik + admin sesuai scope.

### 4.4 Modul Layanan Transportasi
- **Terminal:** kendaraan masuk/keluar (armada), petugas, lokasi terminal,
  tarif/retribusi, laporan + cetak A4.
  - **Waktu live clock:** field `datetime-local` `step=1` bergulir per detik
    mengikuti jam lokal perangkat; non-Kepala dipaksa `now()` zona
    `$instansi->zona_waktu` server-side (+audit bila manual selisih >60 dtk).
- **Parkir:** lokasi, petugas, kendaraan, pembayaran retribusi, laporan &
  cetak; tarif/biaya di pengaturan.
- **PKB (Pengujian Kendaraan Bermotor):** 6 layanan — Numpang Uji, Mutasi,
  Rubah Bentuk, Rubah Sifat (masing-masing masuk/keluar).
  - **Alur verifikasi:** `pending`/`approve`/`reject` + `alasan_status`,
    `verified_by`, `updated_status_at`, `ditandatangani`, `penandatangan`.
  - **Anti-duplikat:** 1 permohonan per nomor uji dalam 3 bulan terakhir,
    kecuali sebelumnya `reject`.
  - **Mode Kepala:** antrean "Siap Ditandatangani" & "Sudah Ditandatangani".
  - **Pegawai PKB:** combobox Tom Select dari tabel `pegawai`
    (filter nama/NIP/jabatan, auto-fill jabatan, mode ketik-nama-baru);
    foto berupa **URL gambar** (bukan upload file).
  - Cetak surat rekomendasi HTML siap-cetak (kop `$instansi`).

### 4.5 Monitoring, Laporan & API
- **Lalin/ATCS:** embed video CCTV, layanan, kontak, tentang ATCS.
- **Laporan:** harian/bulanan per modul, filter `?month=Y-m`, cetak A4.
- **API Flutter:** `/api/read-*`, `/api/tambah-*`, `/api/get-*` — JSON,
  wajib `X-API-Key` (`DISHUB_API_KEY`).

## 5. Persyaratan Non-Fungsional

- **Keamanan:**
  - Password `Hash::make`/`Hash::check`; login di-throttle.
  - Semua route tulis dalam `middleware('auth')`; aksi Kepala via `kepala`.
  - CSRF `@csrf` di semua form POST; endpoint `/api/*` via `api.key`.
  - `SecurityHeaders` middleware; output Blade `{{ }}` (escaping default).
  - Validasi input `$request->validate()` + query berparameter.
  - Upload file: validasi mime + `getimagesize` + nama acak; file sensitif
    via controller dengan proteksi traversal.
  - `safe_return_url()` untuk semua redirect `return=` (anti open-redirect
    & loop).
  - `.env` untuk kredensial; `APP_DEBUG=false` di produksi.
- **Kinerja:** query dioptimalkan; `PengaturanInstansi` di-cache
  (`rememberForever`); live clock client-side.
- **Skalabilitas:** MVC modular per domain; penambahan modul = controller +
  view + blok route di `routes/modules/<modul>.php`.
- **Ketersediaan:** single-server PHP-FPM/Apache + MySQL; tanpa dependensi
  layanan eksternal untuk operasional inti.

## 6. Spesifikasi Teknis

```
Backend:   Laravel 13.x, PHP 8.6 (MVC)
Frontend:  Blade, Bootstrap 5.3, Bootstrap Icons, Tom Select, vanilla JS
Database:  MySQL / MariaDB (dishub_sim, 39+ tabel)
Web Server: Apache/Nginx (document root: public/)
API:       REST-ish JSON /api/* (untuk Flutter), X-API-Key auth
Eksternal: Google Drive (link lampiran), WhatsApp (wa.me)
Paket:     composer (tanpa dependensi frontend build)
```

## 7. Status vs Roadmap (dari v1.0)

- ✅ **Migrasi ke framework modern** — selesai: Laravel 13 MVC (2026).
- ✅ **CSRF protection** — `@csrf` + middleware VerifyCsrfToken global.
- ✅ **Prepared statement / query aman** — Eloquent/Query Builder
  berparameter di seluruh controller.
- ✅ **Upload aman** — validasi mime+size+nama acak; foto PKB → URL.
- ✅ **Konsolidasi registrasi** — login admin saja; registrasi publik via
  formulir WhatsApp; `key.php` legacy tidak dimigrasi.
- ✅ **White-label multi-daerah** — `pengaturan_instansi` + `$instansi`.
- ✅ **Audit trail** — `audit_log` + halaman Audit Log Aktivitas.
- ✅ **Standardisasi navigasi** — `safe_return_url` lintas modul.
- 🔶 **Sisa:** GET+`?csrf_token=` untuk link hapus warisan (compat, token-
  guarded); view masih banyak `url()` literal vs `route()`; relasi antar
  tabel level aplikasi (bukan FK); duplikasi `pegawai`/`pegawai_pkb`,
  `petugas`/`petugas_parkir`; `testimoni_pelayanan.gambar` BLOB.

## 8. Struktur Database

Database `dishub_sim` menampung seluruh data operasional (skema existing;
perubahan hanya via migrasi Laravel). Detail per tabel:

#### 8.1 Manajemen Pengguna & Kepegawaian
- **`admin`**: akun pengguna sistem (username, password hash, `rules`:
  `Kepala`/`Staff`).
- **`pegawai`**: master pegawai Dishub (NIP, nama, pangkat, jabatan,
  bidang, seksi) — sumber combobox Pegawai PKB.
- **`pegawai_pkb`**: pegawai khusus PKB (foto = URL/gambar, jabatan,
  deskripsi, sosmed); `id` AUTO_INCREMENT (diperbaiki migrasi
  `2026_12_25`).
- **`jabatan`**, **`bidang`**, **`seksi`**: master organisasi.
- **`riwayat_absensi`**: log absensi harian.
- **`petugas`**, **`petugas_parkir`**: petugas terminal & parkir.

#### 8.2 Administrasi & Pelaporan
- **`suratmenyurat`**: arsip surat keluar + link Google Drive.
- **`disposisi`**: disposisi surat masuk + status persetujuan.
- **`laporan`**: laporan umum (Harian/Mingguan) + status + lampiran.
- **`pengawasan`**: surat tugas pengawasan.
- **`pengelolaan`**: inventaris/aset kantor.
- **`pinjaman`**: log pinjam/kembali aset (satu-satunya FK constraint).

#### 8.3 Terminal & Parkir
- **`terminal`**: master lokasi terminal.
- **`kendaraan_masuk`/`kendaraan_keluar`**: log armada + retribusi +
  penumpang.
- **`tarif_terminal`**: tarif retribusi (auto-seed via controller).
- **`parkir`**: master lokasi parkir.
- **`kendaraan`**: kendaraan yang sedang parkir (dihapus saat keluar).
- **`laporan_parkir`**: riwayat transaksi selesai → laporan pendapatan.

#### 8.4 PKB
- **`mutasi_masuk/keluar`**, **`numpanguji_masuk/keluar`**,
  **`rubah_bentuk`**, **`rubah_sifat`**: permohonan PKB dengan kolom
  verifikasi (`status_verifikasi`, `alasan_status`, `verified_by`,
  `updated_status_at`, `ditandatangani`, `penandatangan`).

#### 8.5 Konten Publik & Sistem
- **`pelayananumum`**: permohonan layanan masyarakat online.
- **`pelayanan_kantor`**: konten jadwal/jenis pelayanan.
- **`testimoni_home`**, **`testimoni_pegawai`**,
  **`testimoni_pelayanan`**, **`testimoni_sistem`**: konten testimoni.
- **`video_cctv`**: lokasi + embed CCTV.
- **`pengaturan_instansi`**: identitas white-label (single row id=1).
- **`audit_log`**: jejak audit seluruh mutasi.

#### 8.6 Catatan & Inkonsistensi Database
- **Redundansi:** `pegawai` vs `pegawai_pkb`; `petugas` vs `petugas_parkir`.
- **Penyimpanan file:** campuran nama file lokal dan link Google Drive;
  foto PKB kini URL.
- **Inkonsistensi kolom:** `testimoni_pelayanan.gambar` BLOB (seharusnya
  VARCHAR) — belum diubah (larangan ubah skema langsung).
- **Relasi implisit:** relasi antar tabel di level aplikasi, bukan FK
  (kecuali `pinjaman`).
- **Fragmentasi historis:** skema PKB berasal dari dump terpisah
  (`rekom_pkb.sql`) yang sudah terintegrasi.
