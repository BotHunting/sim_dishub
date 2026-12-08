## Ringkasan

<!-- Apa & mengapa perubahan ini dibuat. Jelaskan masalah yang dipecahkan, bukan hanya file yang diubah. -->

## Jenis Perubahan

- [ ] Bug fix
- [ ] Fitur baru
- [ ] Refactor / perapihan struktur
- [ ] Dokumentasi
- [ ] Perubahan skema database (sertakan file migrasi)

## Area yang Disentuh

<!-- Contoh: modules/terminal, modules/umum/admin, core/, assets/ -->

## Checklist Keamanan & Konvensi

- [ ] Query ke DB memakai prepared statement (`bind_param`/`sim_db()`)
- [ ] Handler tulis diguard `sim_require_login()`/`sim_require_kepala()`
- [ ] Form POST baru memakai `csrf_field()` + `csrf_verify()`
- [ ] Output ke HTML di-escape (`htmlspecialchars()`/`e()`)
- [ ] Password tetap `password_hash()`/`password_verify()`
- [ ] Tidak ada kredensial/secret yang di-commit
- [ ] Endpoint `modules/api/` tetap JSON + `sim_api_require_key()`
- [ ] Tidak ada copy `assets/vendor/` baru per modul
- [ ] `php -l` lolos untuk semua file PHP yang diubah

## Cara Uji

<!-- Langkah reproduksi/verifikasi manual. Sertakan URL halaman, input, hasil yang diharapkan. -->

## Terkait

<!-- Issue terkait: Fixes #123 / Refs #456 -->
