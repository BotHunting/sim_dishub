# Product lens
Score: 5 | Vote: FUND IF

## What is strong
- **Bukan ide di kertas — sudah hidup di produksi** di Dishub Kab. Fakfak. Itu berarti "moment pertama pakai" nyata, bukan slide. Ada satu klien nyata yang bisa jadi referensi hidup.
- **Pengalaman kerja dipikirkan sebagai sistem utuh**: Admin Workspace (`views/layouts/admin_header.php`) menyatukan ~55 halaman tata usaha dalam satu navigasi konsisten (sidebar accordion, breadcrumb, auto-active menu, `tu_badge()`/`tu_cari_script()` di `_tu.php`). Ini langkah "own the whole experience" yang benar di sisi internal.
- **Craft pada detail yang sering diabaikan sudah dilakukan**: CSRF rollout penuh, `sim_require_login()`/`sim_require_kepala()`, prepared statement di handler utama, `sim_save_upload()` validasi file, audit log. Untuk produk kelas pemda, ini di atas rata-rata.
- **Modul PKB adalah "one thing" yang paling jelas**: alur verifikasi anti-duplikat, tanda tangan digital, riwayat kronologis, cetak surat rekomendasi siap-cetak. Ada satu kalimat yang bisa menjualnya: "permohonan PKB jalan elektronik tanpa tumpukan kertas."

## What would kill it (the top 3, most dangerous first)
1. **Tidak ada "satu hal" — terlalu banyak yang dikerjakan sekaligus.** Brief sendiri bilang target "semua pemda di Indonesia". Codebase menegaskannya: 11 modul, 33 tabel, portal publik + tata usaha + 4 domain transportasi + API Flutter + CCTV. Kalau pitch-nya butuh satu paragraf, produknya belum jelas (lensa Steve Jobs: kesederhanaan adalah bagian yang sulit). Di tender pemda, "semua bisa" justru berarti "tidak ada yang paling unggul" — dan vendor generik ikut menang karena sebanding.
2. **Seams — pengalaman dibelah di antara banyak hal.** Google Drive dipakai sebagai "penyimpanan file" via link mentah (PRD §4.3, §8.6), registrasi admin lewat WhatsApp manual, API Flutter adalah permukaan terpisah dengan auth key sendiri, penomoran uji dipegang 3 buku berbeda yang disatukan aplikasi. Setiap titik serah-terima itu adalah tempat customer melihat produk itu "belum jadi" — lampiran hilang link-nya, dokumen tersebar di Drive orang berbeda, data armada tidak nyambung dengan laporan. Own the whole experience gagal persis di seam.
3. **Craft di bagian yang tak terlihat — utang teknis yang akan terlihat saat demo/deploy kedua.** Relasi implisit tanpa FK, `pegawai` vs `pegawai_pkb`, `petugas` vs `petugas_parkir`, `gambar` BLOB vs VARCHAR, migrasi runtime idempotent di kode, shim `koneksi.php`/`config.php`, masih ada sisa interpolasi SQL, PHP native monolith tanpa framework/test suite. Di klien pertama ini bisa ditoleransi; di klien kedua/ketiga — yang justru menentukan apakah ini bisnis — setiap deploy baru membawa risiko regresi dan setiap demo evaluasi tender berpotensi menampilkan jalanan yang tidak rata. Lensa Jobs: bisnis yang memotong corner di tempat tak terlihat akan memotongnya juga di tempat yang terlihat.

## The questions I would ask the founder
- Kalau harus memilih SATU kemampuan yang membuat pemda lain bilang "ini yang kita butuhkan", apa itu? (Open question: segmentasi pemda — `/founder-consumer`.)
- Bagaimana pengalaman "5 menit pertama" customer baru: dari tanda tangan kontrak sampai staf pertama input data? Siapa yang harus ikut sesi tersebut, dan apa yang bisa di-skip?
- Untuk model HYBRID, bagian mana dari produk yang "tidak pernah dikustomisasi" — karena kalau semua modul bisa diubah per klien, tidak ada produk, hanya jasa.
- Bagaimana ketersediaan produk dilayani tanpa tim dev? PHP native + hosting sederhana itu keunggulan atau hutang saat skala?
- Di mana pengalaman user publik vs internal bertentangan (mis. portal transparansi vs privasi data armada)? Mana yang diprioritaskan?

## If FUND IF: the conditions
- **FUND IF** dengan syarat berikut:
  1. **Pilih satu flagship** (kandidat terkuat: PKB) dan posisikan seluruh produk sebagai "sistem PKB/transportasi yang tumbuh ke tata usaha" — bukan katalog 11 modul.
  2. **Definisikan onboarding 5 menit**: paket install + migrasi data + sesi pelatihan untuk klien kedua, ditulis dan diuji sebelum klien pertama selesai.
  3. **Bersihkan seam paling mahal**: ganti Google Drive-link dengan penyimpanan terkelola, konsolidasi tabel duplikat, kunci skema via migrasi resmi (bukan runtime).
  4. **Buktikan craft end-to-end**: satu demo flow penuh (pengajuan → verifikasi → tanda tangan → cetak) tanpa manual WhatsApp/Drive sebagai showcase kualitas.
