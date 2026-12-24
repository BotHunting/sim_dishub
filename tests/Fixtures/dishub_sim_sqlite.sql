-- Skema SQLite untuk pengujian (mirror database/dishub_sim.sql).
-- Dibuat manual dari dump MySQL; hanya dipakai test suite (:memory:).

CREATE TABLE IF NOT EXISTS "admin" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nip" TEXT NOT NULL,
  "nama" TEXT NOT NULL,
  "username" TEXT NOT NULL,
  "password" TEXT NOT NULL,
  "rules" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "audit_log" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "user_id" INTEGER DEFAULT NULL,
  "username" TEXT DEFAULT NULL,
  "role" TEXT DEFAULT NULL,
  "modul" TEXT NOT NULL,
  "aksi" TEXT NOT NULL,
  "target_tabel" TEXT DEFAULT NULL,
  "target_id" TEXT DEFAULT NULL,
  "ringkasan" TEXT,
  "ip_address" TEXT DEFAULT NULL,
  "created_at" TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS "bidang" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama_bidang" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "disposisi" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "tanggal" TEXT DEFAULT NULL,
  "pengirim" TEXT DEFAULT NULL,
  "penerima" TEXT DEFAULT NULL,
  "judul" TEXT DEFAULT NULL,
  "isi" TEXT,
  "file_google_drive" TEXT DEFAULT NULL,
  "status" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "jabatan" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama_jabatan" TEXT NOT NULL,
  "seksi" TEXT NOT NULL,
  "bidang" TEXT NOT NULL,
  "anjab" TEXT DEFAULT NULL,
  "jumlah_pegawai" INTEGER NOT NULL DEFAULT '0'
);

CREATE TABLE IF NOT EXISTS "kendaraan" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT NOT NULL,
  "jenis_kendaraan" TEXT NOT NULL,
  "waktu_masuk" TEXT NOT NULL,
  "lokasi_parkir" TEXT NOT NULL,
  "status" TEXT DEFAULT 'Masuk'
);

CREATE TABLE IF NOT EXISTS "kendaraan_keluar" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT NOT NULL,
  "jenis_angkutan" TEXT DEFAULT NULL,
  "trayek" TEXT NOT NULL,
  "waktu_keberangkatan" TEXT NOT NULL,
  "jumlah_penumpang_keluar" INTEGER NOT NULL,
  "tujuan_terminal" TEXT NOT NULL,
  "retribusi" NUMERIC NOT NULL,
  "waktu_kedatangan" TEXT DEFAULT NULL,
  "jumlah_penumpang_masuk" INTEGER DEFAULT NULL,
  "asal_terminal" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "kendaraan_masuk" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT NOT NULL,
  "jenis_angkutan" TEXT DEFAULT NULL,
  "trayek" TEXT NOT NULL,
  "waktu_kedatangan" TEXT NOT NULL,
  "jumlah_penumpang_masuk" INTEGER NOT NULL,
  "asal_terminal" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "laporan" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_surat" TEXT NOT NULL,
  "tanggal" TEXT DEFAULT NULL,
  "jenis_laporan" TEXT DEFAULT NULL,
  "isi" TEXT,
  "status" TEXT NOT NULL,
  "file_google_drive" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "laporan_parkir" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "id_kendaraan" INTEGER NOT NULL,
  "nomor_kendaraan" TEXT NOT NULL,
  "jenis_kendaraan" TEXT NOT NULL,
  "waktu_masuk" TEXT NOT NULL,
  "waktu_keluar" TEXT DEFAULT NULL,
  "biaya_parkir" NUMERIC DEFAULT NULL,
  "status" TEXT DEFAULT 'Masuk',
  "bulan_laporan" INTEGER NOT NULL,
  "tahun_laporan" INTEGER NOT NULL,
  "nama" TEXT DEFAULT NULL,
  "lokasi_parkir" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "mutasi_keluar" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT NOT NULL,
  "nomor_uji" TEXT NOT NULL,
  "nama_pemilik" TEXT NOT NULL,
  "tujuan" TEXT NOT NULL,
  "nomor_surat" TEXT NOT NULL,
  "link_file_gdrive" TEXT NOT NULL,
  "status_verifikasi" TEXT NOT NULL DEFAULT 'pending',
  "alasan_status" TEXT,
  "verified_by" TEXT DEFAULT NULL,
  "updated_status_at" TEXT DEFAULT NULL,
  "created_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP,
  "ditandatangani" INTEGER NOT NULL DEFAULT '0',
  "penandatangan" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "mutasi_masuk" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT DEFAULT NULL,
  "nomor_uji" TEXT DEFAULT NULL,
  "nama_pemilik" TEXT DEFAULT NULL,
  "tujuan" TEXT DEFAULT NULL,
  "nomor_surat" TEXT DEFAULT NULL,
  "link_file_gdrive" TEXT DEFAULT NULL,
  "status_verifikasi" TEXT NOT NULL DEFAULT 'pending',
  "alasan_status" TEXT,
  "verified_by" TEXT DEFAULT NULL,
  "updated_status_at" TEXT DEFAULT NULL,
  "created_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP,
  "ditandatangani" INTEGER NOT NULL DEFAULT '0',
  "penandatangan" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "numpanguji_keluar" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT NOT NULL,
  "nomor_uji" TEXT NOT NULL,
  "nama_pemilik" TEXT NOT NULL,
  "tujuan" TEXT NOT NULL,
  "nomor_surat" TEXT NOT NULL,
  "link_file_gdrive" TEXT NOT NULL,
  "status_verifikasi" TEXT NOT NULL DEFAULT 'pending',
  "alasan_status" TEXT,
  "verified_by" TEXT DEFAULT NULL,
  "updated_status_at" TEXT DEFAULT NULL,
  "created_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP,
  "ditandatangani" INTEGER NOT NULL DEFAULT '0',
  "penandatangan" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "numpanguji_masuk" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT NOT NULL,
  "nomor_uji" TEXT NOT NULL,
  "nama_pemilik" TEXT NOT NULL,
  "tujuan" TEXT NOT NULL,
  "nomor_surat" TEXT NOT NULL,
  "link_file_gdrive" TEXT NOT NULL,
  "status_verifikasi" TEXT NOT NULL DEFAULT 'pending',
  "alasan_status" TEXT,
  "verified_by" TEXT DEFAULT NULL,
  "updated_status_at" TEXT DEFAULT NULL,
  "created_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP,
  "ditandatangani" INTEGER NOT NULL DEFAULT '0',
  "penandatangan" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "parkir" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "lokasi" TEXT NOT NULL,
  "alamat" TEXT NOT NULL,
  "keterangan" TEXT NOT NULL,
  "foto" BLOB NOT NULL
);

CREATE TABLE IF NOT EXISTS "pegawai" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "pangkat" TEXT NOT NULL,
  "nip" TEXT NOT NULL,
  "jabatan" TEXT NOT NULL,
  "seksi" TEXT DEFAULT NULL,
  "bidang" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "pegawai_pkb" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "jabatan" TEXT NOT NULL,
  "deskripsi" TEXT NOT NULL,
  "foto" TEXT NOT NULL,
  "twitter" TEXT DEFAULT '',
  "facebook" TEXT DEFAULT '',
  "instagram" TEXT DEFAULT '',
  "linkedin" TEXT DEFAULT ''
);

CREATE TABLE IF NOT EXISTS "pelayananumum" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "tanggal" TEXT NOT NULL,
  "nama_layanan" TEXT DEFAULT NULL,
  "deskripsi" TEXT,
  "file_google_drive" TEXT DEFAULT NULL,
  "pemohon" TEXT NOT NULL,
  "status" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "pelayanan_kantor" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "jadwal" TEXT NOT NULL,
  "keterangan" TEXT NOT NULL,
  "foto" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "pengaturan_instansi" (
  "id" INTEGER PRIMARY KEY DEFAULT 1,
  "nama_singkat" TEXT NOT NULL DEFAULT 'DISHUB FAKFAK',
  "nama_dinas" TEXT NOT NULL DEFAULT 'Dinas Perhubungan',
  "nama_pemda" TEXT NOT NULL DEFAULT 'Pemerintah Kabupaten Fakfak',
  "nama_daerah" TEXT NOT NULL DEFAULT 'Kabupaten Fakfak',
  "tagline_hero" TEXT NOT NULL DEFAULT 'Menuju Fakfak yang Terhubung dan Nyaman: Bersinergi Mewujudkan Sistem Transportasi yang Aman, Efisien, dan Berkelanjutan',
  "visi_singkat" TEXT,
  "alamat" TEXT NOT NULL DEFAULT 'Jl. Jenderal Sudirman, Fakfak, Papua Barat',
  "kode_pos" TEXT DEFAULT '98611',
  "telepon" TEXT DEFAULT '(0956) 222-xxx',
  "email" TEXT DEFAULT 'dishub@fakfakkab.go.id',
  "website" TEXT DEFAULT 'https://dishub.fakfakkab.go.id',
  "zona_waktu" TEXT NOT NULL DEFAULT 'Asia/Jayapura',
  "logo_path" TEXT DEFAULT NULL,
  "favicon_path" TEXT DEFAULT NULL,
  "nama_kepala" TEXT DEFAULT NULL,
  "nip_kepala" TEXT DEFAULT NULL,
  "updated_by" TEXT DEFAULT NULL,
  "updated_at" TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS "pengawasan" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_surat" TEXT NOT NULL,
  "jenis_pengawasan" TEXT DEFAULT NULL,
  "tanggal" TEXT DEFAULT NULL,
  "deskripsi" TEXT NOT NULL,
  "status" TEXT NOT NULL,
  "file_google_drive" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "pengelolaan" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_inventaris" TEXT NOT NULL,
  "nama_barang" TEXT DEFAULT NULL,
  "jumlah" INTEGER DEFAULT NULL,
  "kondisi" TEXT DEFAULT NULL,
  "tahun" INTEGER NOT NULL,
  "foto" BLOB
);

CREATE TABLE IF NOT EXISTS "petugas" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "nip" TEXT NOT NULL,
  "jabatan" TEXT NOT NULL,
  "jadwal_kerja" TEXT NOT NULL,
  "telepon" TEXT DEFAULT NULL,
  "foto" BLOB NOT NULL
);

CREATE TABLE IF NOT EXISTS "petugas_parkir" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "nip" TEXT NOT NULL,
  "jabatan" TEXT NOT NULL,
  "jadwal_kerja" TEXT NOT NULL,
  "telepon" TEXT DEFAULT NULL,
  "foto" BLOB NOT NULL
);

CREATE TABLE IF NOT EXISTS "pinjaman" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "id_barang" INTEGER NOT NULL,
  "id_pegawai" INTEGER NOT NULL,
  "waktu_pinjam" TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  "waktu_kembali" TEXT DEFAULT NULL,
  "status" TEXT NOT NULL DEFAULT 'Belum Dikembalikan'
);

CREATE TABLE IF NOT EXISTS "riwayat_absensi" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "pangkat" TEXT NOT NULL,
  "nip" TEXT NOT NULL,
  "jabatan" TEXT NOT NULL,
  "bidang" TEXT NOT NULL,
  "waktu_pagi" TEXT NOT NULL,
  "waktu_sore" TEXT NOT NULL,
  "keterangan" TEXT NOT NULL,
  "tanggal_absensi" TEXT NOT NULL,
  "created_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS "rubah_bentuk" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT NOT NULL,
  "nomor_uji" TEXT NOT NULL,
  "nama_pemilik" TEXT NOT NULL,
  "rubah_bentuk_ke" TEXT NOT NULL,
  "nomor_surat" TEXT NOT NULL,
  "link_file_gdrive" TEXT,
  "status_verifikasi" TEXT NOT NULL DEFAULT 'pending',
  "alasan_status" TEXT,
  "verified_by" TEXT DEFAULT NULL,
  "updated_status_at" TEXT DEFAULT NULL,
  "created_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP,
  "ditandatangani" INTEGER NOT NULL DEFAULT '0',
  "penandatangan" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "rubah_sifat" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_kendaraan" TEXT NOT NULL,
  "nomor_uji" TEXT NOT NULL,
  "nama_pemilik" TEXT NOT NULL,
  "rubah_sifat" TEXT NOT NULL,
  "nomor_surat" TEXT NOT NULL,
  "link_file_gdrive" TEXT,
  "status_verifikasi" TEXT NOT NULL DEFAULT 'pending',
  "alasan_status" TEXT,
  "verified_by" TEXT DEFAULT NULL,
  "updated_status_at" TEXT DEFAULT NULL,
  "created_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP,
  "updated_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP,
  "ditandatangani" INTEGER NOT NULL DEFAULT '0',
  "penandatangan" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "seksi" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama_seksi" TEXT NOT NULL,
  "bidang" TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS "suratmenyurat" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nomor_surat" TEXT DEFAULT NULL,
  "tanggal" TEXT DEFAULT NULL,
  "pengirim" TEXT DEFAULT NULL,
  "penerima" TEXT DEFAULT NULL,
  "subjek" TEXT DEFAULT NULL,
  "isi" TEXT,
  "status" TEXT DEFAULT NULL,
  "file_google_drive" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "tarif_parkir" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "jenis_kendaraan" TEXT NOT NULL,
  "tarif_jam_pertama" INTEGER NOT NULL DEFAULT '0',
  "tarif_per_jam" INTEGER NOT NULL DEFAULT '0',
  "batas_maksimal_24jam" INTEGER NOT NULL DEFAULT '0',
  "tarif_lebih_24jam" INTEGER NOT NULL DEFAULT '0',
  "updated_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS "tarif_terminal" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "jenis_kendaraan" TEXT NOT NULL,
  "tarif_masuk" INTEGER NOT NULL DEFAULT '0',
  "tarif_keluar" INTEGER NOT NULL DEFAULT '0',
  "tarif_inap" INTEGER NOT NULL DEFAULT '0',
  "keterangan" TEXT DEFAULT NULL,
  "updated_at" TEXT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS "terminal" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "lokasi" TEXT NOT NULL,
  "alamat" TEXT NOT NULL,
  "keterangan" TEXT NOT NULL,
  "foto" BLOB NOT NULL
);

CREATE TABLE IF NOT EXISTS "testimoni_home" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "jabatan" TEXT NOT NULL,
  "keterangan" TEXT NOT NULL,
  "foto" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "testimoni_pegawai" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "jabatan" TEXT NOT NULL,
  "keterangan" TEXT NOT NULL,
  "foto" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "testimoni_pelayanan" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "sebutan" TEXT NOT NULL,
  "harga" INTEGER NOT NULL,
  "nama" TEXT NOT NULL,
  "keterangan" TEXT NOT NULL,
  "pejabat" TEXT NOT NULL,
  "foto" TEXT DEFAULT NULL,
  "gambar" BLOB NOT NULL
);

CREATE TABLE IF NOT EXISTS "testimoni_sistem" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "nama" TEXT NOT NULL,
  "jabatan" TEXT NOT NULL,
  "keterangan" TEXT NOT NULL,
  "foto" TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS "video_cctv" (
  "id" INTEGER PRIMARY KEY AUTOINCREMENT,
  "lokasi" TEXT NOT NULL,
  "link_embed" TEXT NOT NULL
);

