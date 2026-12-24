<?php
/**
 * Guard autentikasi terpusat SIM Dishub.
 *
 * Sesi dianggap login bila salah satu flag berikut ada (modul-modul memakai
 * konvensi berbeda secara historis):
 *   $_SESSION['logged_in'] === true  -> root, terminal, parkir, umum
 *   $_SESSION['username']            -> umum, umum/admin, pkb, lalin
 *   $_SESSION['admin']               -> lalin (legacy)
 *
 * Karena session cookie bersifat global per-domain, login di satu modul
 * berlaku untuk semua modul.
 */

if (session_status() === PHP_SESSION_NONE) {
    // Konfigurasi cookie session yang aman — harus dipanggil SEBELUM session_start()
    // Secure: hanya lewat HTTPS (di produksi)
    // HttpOnly: tidak aksesible via JavaScript (mitigasi XSS)
    // SameSite=Lax: perlindungan CSRF dasar untuk navigasi normal
    $secure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!function_exists('sim_is_logged_in')) {
    function sim_is_logged_in(): bool
    {
        return (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true)
            || !empty($_SESSION['username'])
            || !empty($_SESSION['admin']);
    }
}

if (!function_exists('sim_require_login')) {
    /**
     * Wajib login. $login_url relatif terhadap direktori file yang memanggil.
     */
    function sim_require_login(string $login_url = 'login.php'): void
    {
        if (!sim_is_logged_in()) {
            header('Location: ' . $login_url);
            exit;
        }
    }
}

if (!function_exists('sim_require_kepala')) {
    /**
     * Wajib login dengan role 'Kepala'.
     * Role dicek dari $_SESSION['rules'] (bila ada) atau tabel admin via
     * assets/config.php ($koneksi global).
     */
    function sim_require_kepala(string $login_url = 'login.php'): void
    {
        sim_require_login($login_url);

        if (isset($_SESSION['rules']) && $_SESSION['rules'] === 'Kepala') {
            return;
        }

        // Konstanta DB_* bersifat global walau config di-include di dalam
        // function; buat koneksi sendiri agar tidak bergantung scope $koneksi.
        require_once __DIR__ . '/../assets/config.php';

        $username = $_SESSION['username'] ?? '';
        if ($username !== '' && defined('DB_HOST')) {
            $db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, defined('DB_PORT') ? DB_PORT : 3306);
            if ($db instanceof mysqli && !$db->connect_error) {
                $stmt = $db->prepare("SELECT rules FROM admin WHERE username = ? LIMIT 1");
                if ($stmt) {
                    $stmt->bind_param('s', $username);
                    $stmt->execute();
                    $stmt->bind_result($rules);
                    if ($stmt->fetch() && $rules === 'Kepala') {
                        $stmt->close();
                        $db->close();
                        return;
                    }
                    $stmt->close();
                }
                $db->close();
            }
        }

        http_response_code(403);
        exit('Akses ditolak: memerlukan hak akses Kepala.');
    }
}