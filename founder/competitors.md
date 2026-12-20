# Peta Kompetitor — SIM Dishub sebagai produk bisnis

Riset 20 Desember 2026. Semua fakta dari sumber publik, link per baris di `competitors.csv`. Harga yang tidak dipublikasi ditandai apa adanya — pasar ini tidak transparan harga.

## 1. Tabel kompetitor (urut kedekatan kompetisi)

| Nama | Tipe | Apa yang dijual | Harga/item sejenis |
|---|---|---|---|
| **SIM PKB Fullcycle / BLUe Fullcycle (Kemenhub)** | Direct — regulasi | Sistem PKB terintegrasi nasional, WAJIB semua Dishub sejak 2 Jan 2026 (Permenhub 19/2021 Ps.78) | Gratis (milik Kemenhub); pemda hanya beli perangkat & SDM |
| SIM PKB Hybrid — Bhalendra Indonesia | Direct | Aplikasi SIM PKB integrasi BLUe + perangkat pendukung | Tidak dipublikasi (tender/INAPROC) |
| SIM PKB Blue Fullcycle — PT Sae Mitra Sejati | Direct | Software SIM PKB + perangkat smartcard/RFID | Tidak dipublikasi (tender) |
| SIUK-SIPENTOL — Global Intermedia Nusantara | Direct | Pendaftaran online uji kendaraan untuk Dishub | Tidak dipublikasi |
| SIDAHUB — SESASI | Direct | Platform terpadu Dishub (retribusi, kepegawaian, transportasi) custom per pemda | Project-based |
| SIMDISHUB Depok / SiKOTAK BIRU Aceh / SIDARA-BUNGAS Kalsel / SIM Angkutan+SIPANDU Jabar / SISPARMA Malang / SILAPORPAK / e-Dishub Surabaya-Pati-Pekalongan | Indirect | Sistem in-house per dinas — masing-masing menutup sebagian domain | Biaya internal/APBD |
| Dev shop custom (SESASI dkk.) | Indirect | Jasa bangun sistem per pemda | Fee proyek |
| Excel + buku + WA | Substitute | Cara kerja status quo | Rp0 |

## 2. Rentang harga

Tidak ada harga publik yang bisa dibandingkan apples-to-apples. Satu-satunya angka nyata adalah **nilai tender** paket sejenis:

- SIPANDU Jabar (Kab. Bekasi, 2026): **Rp100 jt** — paket kecil, satu fungsi.
- Peningkatan & pemeliharaan SIM Angkutan (Bekasi): **Rp148 jt** — jasa konsultansi.
- Sistem Informasi Perizinan Angkutan Penumpang (Dishub Jatim): **Rp600 jt** — paket besar provinsi.

Implikasi: budget riil pasar untuk satu modul/fitur ada di kisaran **Rp100–600 jt per paket tender**; paket lintas-modul seperti SIM Dishub kemungkinan masuk tier atas kisaran itu.

## 3. Peta posisi (harga × cakupan)

```
Cakupan luas ────────────────────────────────────────────────►
   │  SIM Dishub (11 modul, live Fakfak)
   │  SIDAHUB (Halmahera Timur, custom)
   │  SiKOTAK BIRU (Aceh, ERP internal)
   │  SIDARA-BUNGAS (Kalsel, GIS provinsi)
   │
   │        SIM PKB Fullcycle (wajib, nasional, gratis)
   │        Vendor hybrid PKB (Bhalendra, Sae MS, GIN)
   │
   │  e-Dishub/SIAP/SIEMON (app publik per kota)
   │  SISPARMA (parkir Malang)   SILAPORPAK (retribusi parkir)
   │
   └────────────────────────────────────────────────────────► Harga
   internal/gratis ──────────────────────── tender/vendor fee
```

## 4. Keluhan pelanggan (tema dari sumber publik)

Ulasan formal tidak tersedia untuk sistem pemerintah; tema di bawah dari dokumentasi resmi & berita, sebagian **thin** (<3 sumber):

- **Pungli & transaksi tunai** — motivasi utama lahirnya e-Dishub Surabaya dan SISPARMA Malang; masih jadi isu di banyak daerah. [sumber: unesa.ac.id, malangkota.go.id]
- **Rekap manual & dokumen tercecer** — masalah yang didokumentasikan penelitian UPT Terminal Bandung (Excel berulang, arsip fisik tidak rapi). [doi.org/10.37595/mediainfo.v21i1.108]
- **Data silos antar sistem** — Dishub dipaksa integrasi BLUe Fullcycle justru karena data uji tidak realtime dan antar-stakeholder terputus. [hubdat.dephub.go.id]
- **Kendala SDM & sosialisasi** — e-Dishub Surabaya dinilai "kurang maksimal dalam memberikan sosialisasi". [unesa.ac.id]

## 5. Gap yang bisa dimiliki

1. **Integrasi, bukan modul PKB.** BLUe Fullcycle sudah gratis & wajib — bersaing di PKB = bunuh diri. Gap-nya: SIM Dishub sebagai **lapisan di atas** BLUe (tata usaha, retribusi non-PKB, portal publik, audit lintas modul) yang tetap relevan justru karena PKB resmi sudah digital.
2. **Konektivitas Papua/barat & daerah kecil** — sistem in-house besar (Jabar, Kalsel) dibangun untuk provinsi kaya; Dishub kecil-menengah butuh sistem ringan, murah, on-premise. Fakfak sendiri buktinya.
3. **Kepemilikan penuh vs vendor asing/berbayar** — vendor PKB hybrid (Bhalendra, Sae MS) menagih perangkat + software; Dishub kecil tidak mampu. Produk "cukup baik, sangat murah, lokal" adalah gap nyata.

**Peringatan jujur:** kalau pitch tetap "kami punya modul PKB", gap ini tidak ada — Kemenhub sudah memberikannya gratis. Gap hanya ada kalau repositioning ke non-PKB + integrasi BLUe.

## 6. Ancaman copycat tercepat

1. **Kemenhub/Ditjen Hubdat sendiri** — kalau SIM PKB Fullcycle diperluas ke tata usaha/retribusi, seluruh pasar non-PKB ikut habis. Ini risiko eksistensial terbesar.
2. **Dev shop regional (SESASI dsb.)** — bisa meniru fitur dalam hitungan bulan; pertahanan hanya harga + kecepatan + relasi pemda.
3. **Vendor PKB existing** (Bhalendra, Sae MS, GIN) — sudah punya kanal INAPROC & pengalaman integrasi BLUe; menambah modul non-PKB relatif mudah.

## Implikasi untuk pack founder

- Board condition "pilih segmen kecil" makin tajam: **bukan "Dishub yang butuh PKB" — semua sudah dipaksa BLUe — melainkan "Dishub kecil-menengah yang butuh tata usaha + retribusi + transparansi di atas PKB resmi".**
- `/founder-consumer`: buyer persona harus Dishub kab/kota kecil, bukan provinsi.
- `/founder-pricing`: anchor ke nilai tender Rp100–600 jt, bukan harga SaaS.
