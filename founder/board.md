# SIM Dishub — Hasil rapat Board

**Vote: 3× FUND IF (0 pass) — rata-rata skor 4,3/10**
Offers 4 · Monopoly 4 · Product 5

## Risiko yang diangkat lebih dari satu anggota (urutan prioritas)

1. **Tidak ada offer** — harga, model bisnis (project/SaaS/OSS), dan segmen belum diputuskan. "Semua pemda di Indonesia" bukan segmen; ini penyebab pass paling umum di ketiga lensa.
2. **Tidak ada jalur distribusi** — tidak ada rencana konkret menjangkau 100 pelanggan pertama; siklus tender/APBD berbulan-bulan dan belum ada klien kedua atau harga.
3. **Tidak ada barrier/monopoli** — tidak ada network effect, skala, merek, atau teknologi 10x; PHP monolith CRUD mudah ditiru vendor lokal/incumbent dalam ~6 bulan.
4. **Produk terlalu luas, tanpa "satu hal"** — 11 modul/33 tabel; pitch butuh paragraf = produk belum jelas. Di tender, "semua bisa" berarti "tidak ada yang unggul".
5. **Seam merusak whole-experience** — Google Drive link mentah, registrasi via WhatsApp manual, API Flutter terpisah, penomoran PKB di 3 buku; titik serah-terima inilah yang terlihat "belum jadi".
6. **Utang teknis tak kasatmata** — relasi implisit tanpa FK, tabel duplikat (`pegawai`/`pegawai_pkb` dll.), migrasi runtime idempotent, sisa interpolasi SQL; akan terlihat saat deploy klien kedua/ketiga.

## Checklist kondisi (digabung, untuk ditandai pack berikutnya)

- [ ] Pilih SATU segmen kecil yang bisa didominasi (kandidat: Dishub se-provinsi — Papua Barat dulu; atau satu fungsi lintas pemda, mis. PKB/retribusi). Tulis dalam satu kalimat; "semua pemda" jadi roadmap ekspansi, bukan target.
- [ ] Pilih SATU flagship (kandidat terkuat: PKB) — posisikan produk sebagai "sistem PKB/transportasi yang tumbuh ke tata usaha".
- [ ] Tentukan model bisnis + satu angka harga untuk paket minimum viable.
- [ ] Bangun value equation eksplisit: dream outcome 90 hari, bukti likelihood (case study Fakfak + demo live), time-to-result dipersingkat (pilot 30–60 hari), effort pembeli dikurangi (migrasi data & training dibundel).
- [ ] Satu jaminan nyata (garansi hasil implementasi/uptime/refund tahap).
- [ ] Offer stack: bundel komponen murah-bernilai (portal transparansi, APK Flutter, template anjab/ket, training, audit log) sebagai bonus.
- [ ] Buktikan distribution: rencana konkret untuk 5 pelanggan pertama tanpa tender pasif — mis. pilot berbayar murah di 1–2 dinas tetangga untuk referensi kedua; sebutkan penghubung/pintu masuk.
- [ ] Definisikan onboarding 5 menit untuk klien kedua (install + migrasi + pelatihan), ditulis & diuji.
- [ ] Bersihkan seam termahal: penyimpanan terkelola menggantikan link Drive, konsolidasi tabel duplikat, skema dikunci via migrasi resmi.
- [ ] Satu demo flow penuh tanpa sentuhan manual (WA/Drive) sebagai showcase: pengajuan → verifikasi → tanda tangan → cetak.
- [ ] Identifikasi barrier yang bisa dibangun: data lintas pemda sebagai network effect (benchmark/pelaporan) atau know-how implementasi sebagai "secret sauce".

## Versi terkuat yang bisa dilihat board

SIM Dishub versi board bukan "sistem informasi Dishub untuk semua pemda" — melainkan **produk flagship PKB/retribusi untuk Dishub kabupaten/kota kecil-menengah di Indonesia Timur**, dijual project-based dengan paket pilot 30–60 hari, dibuktikan oleh case study Dishub Fakfak yang sudah live, dan ditutup dengan garansi implementasi + onboarding 1 halaman. Model hybrid (project + SaaS + OSS) tetap terbuka, tapi urutannya: kuasai satu provinsi/domain dulu, baru scale. Yang membuat ini layak didanai bukan breadth 11 modulnya — justru sebaliknya, board meminta luas itu dipangkas jadi satu kalimat yang bisa dibeli.

## Langkah berikutnya yang disarankan pack

`/founder-competitors` — petakan incumbent (vendor BUMN/BUMD IT, produk generic) dan celah yang bisa dimiliki → menjawab open question terbesar ketiga lensa.

---

## REVISI — setelah `/founder-competitors` (20 Des 2026)

Riset kompetitor (`founder/competitors.md`) mengubah dua asumsi fundamental board:

### Temuan yang mengubah vote

1. **Modul PKB bukan aset jual — itu komoditas ter-regulasi.** Kemenhub memberlakukan **SIM PKB Fullcycle / BLUe Fullcycle secara nasional sejak 2 Jan 2026** (Permenhub 19/2021 Ps.78) — wajib untuk semua Dishub, gratis, terintegrasi pusat data Ditjen Hubdat. Vendor komersial (Bhalendra, Sae Mitra Sejati, GIN/SIUK-SIPENTOL) sudah menjual hybrid PKB lewat INAPROC. **Menawarkan "modul PKB" berarti bersaing dengan sistem gratis yang diwajibkan negara.**
2. **Pasar non-PKB justru fragmented dan in-house** — mayoritas sistem sejenis dibangun internal per dinas (Depok, Aceh, Kalsel, Jabar, Malang, Bekasi/Gowa, Surabaya, Pati, Pekalongan). Tidak ada produk komersial dominan → celah nyata, tapi juga berarti "saingan" utama adalah tim internal + Excel/WA, bukan vendor.
3. **Anchor harga riil**: tender sejenis Rp100–600 jt/paket. Market membayar untuk *jasa + sistem*, bukan langganan SaaS.

### Dampak ke checklist kondisi

- [ ] **DIREVISI — flagship**: PKB dikeluarkan dari posisi jual. Flagship baru: **tata usaha + retribusi (terminal/parkir) + portal transparansi di atas PKB resmi (integrasi BLUe sebagai nilai tambah, bukan pengganti)**. PKB internal tetap berguna sebagai integrasi/walk-in, bukan modul jual.
- [ ] **DIREVISI — segmen**: bukan "Dishub yang butuh PKB" (semua sudah dipaksa BLUe) melainkan **Dishub kab/kota kecil-menengah yang butuh back-office & retribusi non-PKB dengan budget terbatas** — persis profil Dishub Fakfak.
- [x] Harga: anchor ke nilai tender **Rp100–600 jt per paket**; model project-based + maintenance lebih masuk akal daripada SaaS untuk segmen ini (keputusan akhir tetap di `/founder-cfo`).
- [ ] **BARU — integrasi BLUe Fullcycle**: kemampuan impor/ekspor data dengan SIM PKB Kemenhub menjadi syarat masuk, bukan diferensiasi.
- [ ] **BARU — ancaman Kemenhub**: monitor apakah SIM PKB diperluas ke tata usaha/retribusi — risiko eksistensial terbesar; mitigasi = dominasi segmen non-PKB lebih cepat dari ekspansi regulasi.

### Vote setelah revisi

Tetap **3× FUND IF**, tapi tesis berubah: dari "jual sistem informasi Dishub" menjadi **"jual back-office digital untuk Dishub kecil yang PKB-nya sudah diambil alih negara"**. Skor tidak naik karena distribusi tender dan barrier tetap belum terjawab — itu sekarang ranah `/founder-cfo` (unit economics tender) dan `/founder-consumer` (buyer persona Dishub kecil).
