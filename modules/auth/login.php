<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../core/Csrf.php';

// Ambil parameter redirect yang aman (hanya path relatif internal)
$redirect_to = $_REQUEST['redirect'] ?? '';
if (!preg_match('#^(\.\./)?[a-zA-Z0-9_./-]+\.php$#', $redirect_to)) {
    $redirect_to = '';
}

// Cek apakah admin sudah login, jika sudah redirect ke halaman dashboard
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
  header("Location: " . ($redirect_to !== '' ? $redirect_to : "../dashboard/index.php"));
  exit;
}

// Validasi CSRF untuk request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  csrf_verify();
}

// Rate limiting: maks 5 percobaan gagal -> kunci 60 detik (berbasis sesi)
$max_attempts   = 5;
$lock_seconds   = 60;
$login_attempts = (int)($_SESSION['login_attempts'] ?? 0);
$lock_until     = (int)($_SESSION['login_lock_until'] ?? 0);
$login_locked   = ($lock_until > time());
if ($login_locked) {
    $form_err = "Terlalu banyak percobaan login. Coba lagi dalam " . ($lock_until - time()) . " detik.";
}

// Sertakan file koneksi.php
include_once '../../assets/config.php';

// Definisikan variabel kosong untuk menyimpan pesan error
$username = $password = "";
$username_err = $password_err = $form_err ?? "";

// Tangani form submission saat admin mencoba untuk login (lewati bila terkunci)
if ($_SERVER["REQUEST_METHOD"] == "POST" && !$login_locked) {
  // Validasi username
  if (empty(trim($_POST["username"]))) {
    $username_err = "Mohon masukkan username.";
  } else {
    $username = trim($_POST["username"]);
  }

  // Validasi password
  if (empty(trim($_POST["password"]))) {
    $password_err = "Mohon masukkan password.";
  } else {
    $password = trim($_POST["password"]);
  }

  // Periksa apakah tidak ada error sebelum melanjutkan proses login
  if (empty($username_err) && empty($password_err)) {
    // Query SQL untuk memeriksa keberadaan admin di database
    $sql = "SELECT nip, username, password, rules FROM admin WHERE username = ?";

    if ($stmt = $koneksi->prepare($sql)) {
      // Bind variabel ke prepared statement sebagai parameter
      $stmt->bind_param("s", $param_username);

      // Set parameter
      $param_username = $username;

      // Mencoba mengeksekusi statement
      if ($stmt->execute()) {
        // Bind result variables
        $stmt->bind_result($nip, $db_username, $hashed_password, $rules);
        if ($stmt->fetch()) {
          // Memeriksa apakah password cocok
          if (password_verify($password, $hashed_password)) {
            // Regenerasi ID sesi mencegah session fixation
            session_regenerate_id(true);

            // Menyimpan data di session variables
            unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
            $_SESSION["logged_in"] = true;
            $_SESSION["username"] = $username;
            $_SESSION["rules"] = $rules;

            // Redirect ke halaman tujuan (default: dashboard utama)
            header("Location: " . ($redirect_to !== '' ? $redirect_to : "../../index.php"));
            exit();
          } else {
            // Tampilkan pesan error jika password tidak valid
            $password_err = "Password yang Anda masukkan tidak valid.";
          }
        } else {
          // Tampilkan pesan error jika username tidak valid
          $username_err = "Username yang Anda masukkan tidak valid.";
        }
      } else {
        $form_err = "Terjadi kesalahan sistem. Silakan coba lagi nanti.";
      }

      // Tutup statement
      $stmt->close();
    }

    // Catat percobaan kredensial salah (bukan error validasi kosong)
    if ($username_err === "Username yang Anda masukkan tidak valid." || $password_err === "Password yang Anda masukkan tidak valid.") {
      $_SESSION['login_attempts'] = $login_attempts + 1;
      if ($_SESSION['login_attempts'] >= $max_attempts) {
        $_SESSION['login_lock_until'] = time() + $lock_seconds;
        $_SESSION['login_attempts'] = 0;
      }
    }
  }

  // Tutup koneksi database
  $koneksi->close();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Dishub Fakfak</title>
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
      background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.72), rgba(30, 58, 138, 0.65)), url('../../assets/img/login.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      font-family: 'Poppins', 'Open Sans', sans-serif;
    }

    .auth-card {
      width: 100%;
      max-width: 420px;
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

    .btn-login {
      width: 100%;
      padding: .75rem;
      border-radius: 10px;
      background: #1877f2;
      border: none;
      font-weight: 600;
      letter-spacing: .02em;
    }

    .btn-login:hover {
      background: #166fe5;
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
    <h1 class="auth-title text-center">Masuk ke Sistem</h1>
    <p class="auth-sub text-center">Sistem Informasi Dinas Perhubungan Kabupaten Fakfak</p>

    <?php if (!empty($form_err)): ?>
      <div class="alert alert-danger py-2"><?php echo e($form_err); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_success'])): ?>
      <div class="alert alert-success py-2"><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
      <div class="alert alert-danger py-2"><?php echo e($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?></div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
      <?php echo csrf_field(); ?>
      <?php if ($redirect_to !== ''): ?>
        <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect_to); ?>">
      <?php endif; ?>
      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" value="<?php echo e($username); ?>" placeholder="Masukkan username" required>
        <div class="help-block"><?php echo e($username_err); ?></div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
        <div class="help-block"><?php echo e($password_err); ?></div>
      </div>
      <button type="submit" class="btn btn-primary btn-login">Login</button>
      <div class="auth-links">
        <span>Belum punya akun? <a href="register.php">Daftar Sekarang</a></span>
        <a href="../../index.php">&larr; Kembali ke Beranda</a>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
