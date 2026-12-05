<?php
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data
    $name = trim((string)($_POST['nama'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $subject_input = trim((string)($_POST['subjek'] ?? ''));
    $message = trim((string)($_POST['pesan'] ?? ''));

    // Validasi: field wajib + format email + tolak CRLF pada header
    if ($name === '' || $subject_input === '' || $message === '') {
        header("Location: kontak.php?message=" . urlencode("Semua field harus diisi."));
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: kontak.php?message=" . urlencode("Format email tidak valid."));
        exit();
    }

    // Prepare email content
    $body = "Nama: $name\n";
    $body .= "Email: $email\n";
    $body .= "Subjek: $subject_input\n\n";
    $body .= "Pesan:\n$message";

    // Send email notification
    $to = "dishubfakfak.lalulintas@gmail.com";
    $subject = "Pesan dari Kontak ATCS";
    // Strip CRLF agar tidak bisa injeksi header email
    $email_clean = str_replace(["\r", "\n"], '', $email);
    $headers = "From: Dishub Fakfak <noreply@dishubfakfak.local>\r\n";
    $headers .= "Reply-To: $email_clean\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8";

    if (mail($to, $subject, $body, $headers)) {
        $message = "Terima kasih atas pesan Anda. Kami akan segera menghubungi Anda.";
    } else {
        $message = "Maaf, terjadi kesalahan saat mengirim pesan. Silahkan coba lagi nanti.";
    }

    // Redirect back to contact page with a message
    header("Location: kontak.php?message=" . urlencode($message));
    exit();
} else {
    // Access denied - should not be here if form is submitted properly
    header("Location: kontak.php?message=Akses Ditolak");
    exit();
}
