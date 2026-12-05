<?php
// Halaman publik: formulir hanya menyusun pesan WhatsApp, tidak ada mutasi data.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pegawai — Dishub Fakfak</title>
    <link rel="icon" href="../../assets/img/favicon.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.72), rgba(30, 58, 138, 0.65)), url('../../assets/img/register.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Poppins', 'Open Sans', sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
            padding: 2.5rem 2rem;
        }

        .auth-logo img {
            width: 84px;
            height: 84px;
            object-fit: contain;
        }

        .auth-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: .25rem;
        }

        .auth-sub {
            color: #64748b;
            font-size: .9rem;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            font-size: .85rem;
            color: #334155;
        }

        .form-control {
            padding: .7rem .9rem;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 .2rem rgba(24, 119, 242, .15);
        }

        .btn-submit {
            width: 100%;
            padding: .75rem;
            border-radius: 10px;
            background: #25d366;
            border: none;
            font-weight: 600;
            letter-spacing: .02em;
        }

        .btn-submit:hover {
            background: #1eb856;
        }

        .help-block {
            color: #dc2626;
            font-size: .8rem;
            margin-top: .3rem;
        }

        .auth-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            font-size: .85rem;
        }

        .auth-links a {
            color: #1877f2;
            text-decoration: none;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="auth-card">
        <div class="auth-logo text-center mb-3">
            <img src="../../assets/img/favicon.png" alt="Logo Dishub Fakfak">
        </div>
        <h1 class="auth-title text-center">Pendaftaran Pegawai</h1>
        <p class="auth-sub text-center">Ajukan akun baru melalui WhatsApp Admin — data akan diverifikasi sebelum diaktifkan.</p>

        <form id="formRegister" novalidate>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama lengkap pegawai" required>
                    <div class="help-block" id="err_nama"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="nip">NIP</label>
                    <input type="text" class="form-control" id="nip" name="nip" placeholder="Nomor induk pegawai" required>
                    <div class="help-block" id="err_nip"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="jabatan">Jabatan</label>
                    <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="Contoh: Staff / Kepala">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="telepon">No. WhatsApp</label>
                    <input type="tel" class="form-control" id="telepon" name="telepon" placeholder="08xxxxxxxxxx" required>
                    <div class="help-block" id="err_telepon"></div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success btn-submit">
                        <i class="bi bi-whatsapp me-1"></i> Kirim Pendaftaran via WhatsApp
                    </button>
                </div>
            </div>
            <div class="auth-links">
                <span>Sudah punya akun? <a href="login.php">Login di sini</a></span>
                <a href="../../index.php">&larr; Kembali</a>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('formRegister').addEventListener('submit', function (e) {
            e.preventDefault();

            // Reset pesan error
            ['nama', 'nip', 'telepon'].forEach(function (id) {
                document.getElementById('err_' + id).textContent = '';
            });

            var nama = document.getElementById('nama').value.trim();
            var nip = document.getElementById('nip').value.trim();
            var jabatan = document.getElementById('jabatan').value.trim();
            var telepon = document.getElementById('telepon').value.trim();
            var valid = true;

            if (!nama) { document.getElementById('err_nama').textContent = 'Nama lengkap wajib diisi.'; valid = false; }
            if (!nip) { document.getElementById('err_nip').textContent = 'NIP wajib diisi.'; valid = false; }
            if (!telepon) { document.getElementById('err_telepon').textContent = 'Nomor WhatsApp wajib diisi.'; valid = false; }
            else if (!/^[0-9+\-\s()]{8,20}$/.test(telepon)) { document.getElementById('err_telepon').textContent = 'Format nomor WhatsApp tidak valid.'; valid = false; }

            if (!valid) return;

            var message = 'Pendaftaran Pegawai Baru — Dishub Fakfak\n' +
                'Nama: ' + nama + '\n' +
                'NIP: ' + nip + '\n' +
                'Jabatan: ' + (jabatan || '-') + '\n' +
                'No. WhatsApp: ' + telepon;

            // Normalisasi nomor tujuan: 08xx -> 628xx
            var target = '+6281290320438';
            window.open('https://api.whatsapp.com/send?phone=' + encodeURIComponent(target) +
                '&text=' + encodeURIComponent(message), '_blank');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
