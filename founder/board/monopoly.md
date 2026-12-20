# Monopoly lens
Score: 4 | Vote: FUND IF

## What is strong

- **Aset nyata, bukan ide.** Codebase SIM Dishub sudah live produksi di Dishub Kabupaten Fakfak dan mencakup cakupan fungsional yang luas (retribusi, PKB, tata usaha, parkir, CCTV, API, audit log). Ini bukan "zero" yang konvensional — engine-nya sudah berjalan.
- **Kemungkinan secret yang nyata.** Pengembangnya (atau tim) tahu persis bagaimana alur kerja Dishub Pemda berjalan: nama kolom yang aneh, kebiasaan petugas, format surat, kebutuhan PKB. Memahami domain birokrasi lokal dalam sedetail ini adalah persis jenis "know-how" yang menjadi fondasi monopoly — pertanyaannya, apakah itu terdokumentasi dan bisa di-scale.
- **Potensi kemerdekaan dari incumbent besar.** Sistem Monolith PHP + MySQL berjalan di hosting murah, tanpa dependensi vendor cloud mahal. Untuk konteks APBD pemda yang sering tidak bisa bayar SaaS mahal, itu bisa jadi "ten times better" pada dimensi biaya total kepemilikan — bukan pada fitur.

## What would kill it (the top 3, most dangerous first)

1. **Target "semua pemda Indonesia" — ini definisi pasar kompetitif, bukan pasar yang bisa didominasi.** Thiel: perusahaan yang bertumbuh dari "small to large" akhirnya berjuang di pasar yang sama dengan semua orang. Tanpa pemilihan segmen kecil yang bisa dimiliki dulu (mis. Dishub se-kabupaten, atau PKB-nya saja, atau retribusi terminalnya saja), ini adalah bisnis yang masuk ke tren kompetitif dari hari pertama — dan dengan harga belum ditentukan, tidak ada yang mengubah itu.
2. **Tidak ada jawabannya untuk distribution.** Penjualan ke pemda berjalan lewat tender, APBD, procurement — siklus berbulan-bulan, hubungan, dan reputasi. Brief tidak menyebut satu pun jalur ke 100 pelanggan pertama, belum ada klien kedua, belum ada harga. Produk bagus tanpa jalur distribusi bukan bisnis; di segmen ini distribusinya adalah pekerjaan utama, bukan ikutan.
3. **Durability lemah: tidak ada barrier yang terlihat.** Tidak ada network effect (setiap pemda adalah satu instance terisolasi), tidak ada economies of scale yang dominan, tidak ada merek, dan teknologinya (PHP monolith CRUD) adalah hal yang paling mudah ditiru di Indonesia. Incumbent BUMN/BUMD IT dan vendor lokal sudah punya hubungan tender dan bisa menyalin fitur. Six months copycat? Sangat mungkin — yang menahan mereka adalah biaya dan waktu, bukan barrier teknis.

## The questions I would ask the founder

- **Monopoly:** Segmen kecil mana yang bisa Anda kuasai 70%+ dalam 3 tahun? Kalau jawabannya masih "semua dishub" — founder belum menemukan monopoly-nya.
- **Secret:** Apa yang Anda tahu tentang pengadaan IT pemda yang tidak diketahui vendor lain? Siapa di Dishub Fakfak yang benar-benar membeli — bukan head-nya, tapi yang memutuskan? Apa yang akan mereka bilang kepada satu Dishub lain?
- **Distribution:** Berapa biaya dan berapa waktu untuk satu tender? Siapa yang memasukkan SIM Dishub ke daftar calon vendor? Siapa investor/penghubung yang membuka pintu dinas di kabupaten lain?
- **Engineering:** Mana satu fitur yang 10x lebih baik dari alternatif (Excel + vendor lokal)? Apakah PKB digital end-to-end adalah itu, atau hanya satu dari sepuluh modul?
- **Durability:** Dalam 10 tahun, apa yang tetap menjadi alasan pemda memutuskan untuk tetap memakai ini dan tidak migrasi ke produk generik?
- **Timing:** Mengapa sekarang? Apa yang berubah — aturan PKB digital, keterbukaan data pemda, tekanan reformasi birokrasi — yang membuat ini bisa menang hari ini dan tidak lima tahun lalu?

Skill yang menjawab open questions ini: `/founder-competitors` (siapa incumbent, apa yang mereka tawarkan, di mana celah), `/founder-cfo` (unit economics tender, biaya akuisisi per pemda, harga vs APBD), `/founder-consumer` (siapa buyer nyata dan bagaimana mereka memutuskan).

## If FUND IF: the conditions

1. **Pilih satu segmen kecil yang bisa dimonopoli dulu** — mis. Dishub se-provinsi (Papua Barat dulu), atau satu fungsi saja (PKB/retribusi) lintas pemda. Larangan eksplisit: tidak ada penjualan lintas provinsi sebelum satu provinsi mencapai dominasi. Target harus ditulis dalam satu kalimat.
2. **Tunjukkan 100 pelanggan pertama secara konkret** — jalur tender mana, siapa penghubungnya, berapa siklus dan biaya per deal. Tanpa rencana distribusi yang lebih spesifik dari "tender APBD", tidak ada funding.
3. **Tentukan harga dan model bisnis** (project / SaaS / open-source) untuk segmen itu, dengan unit economics yang masuk akal terhadap nilai retribusi yang dikelola modul itu.
4. **Tunjukkan barrier yang bisa dibangun**: apakah data lintas pemda bisa menjadi network effect (benchmark, pelaporan), ataukah know-how implementasi bisa menjadi "secret sauce" yang sulit ditiru? Tanpa jawaban, ini adalah agency bisnis yang bersaing di harga — bukan monopoly.
5. **Ubah "semua pemda" menjadi roadmap ekspansi** — dominasi segmen kecil dulu, baru scale. Ini bukan rekomendasi gaya, ini definisi cara Thiel membangun perusahaan.
