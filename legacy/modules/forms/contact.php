<?php
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
// Tetapkan alamat email penerima
$receiving_email_address = 'dishubfakfak@mailnesia.com';

// Ambil data dari formulir kontak
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Sanitasi: tolak input kosong / email tidak valid
if ($name === '' || $subject === '' || $message === '') {
    http_response_code(422);
    exit('Semua field harus diisi.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    exit('Alamat email tidak valid.');
}

// Bangun pesan email — strip CRLF agar tidak bisa injeksi header
$clean = fn($s) => str_replace(["\r", "\n"], ' ', $s);
$mail_message = "From: " . $clean($name) . "\n";
$mail_message .= "Email: " . $clean($email) . "\n";
$mail_message .= "Message:\n$message";

// Kirim email dengan subject yang sudah dibersihkan
$mail_sent = mail($receiving_email_address, $clean($subject), $mail_message);

// Cek apakah email berhasil dikirim
if ($mail_sent) {
  echo "Email berhasil dikirim!";
} else {
  echo "Gagal mengirim email. Silakan coba lagi.";
}
