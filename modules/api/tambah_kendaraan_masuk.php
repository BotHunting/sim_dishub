<?php
require_once '../../core/api_key.php';
sim_api_require_key();
sim_api_cors_headers();
header('Content-Type: application/json; charset=UTF-8');
include_once '../../assets/config.php';

// Handle preflight
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    exit;
}

// Support both JSON and form-data input
$input = [];
if (str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
} else {
    $input = $_POST;
}

$nomor_kendaraan = $input['nomor_kendaraan'] ?? '';
$trayek = $input['trayek'] ?? '';
$waktu_kedatangan = $input['waktu_kedatangan'] ?? '';
$jumlah_penumpang_masuk = (int)($input['jumlah_penumpang_masuk'] ?? 0);
$asal_terminal = $input['asal_terminal'] ?? '';

// Validasi data
if (empty($nomor_kendaraan) || empty($trayek) || empty($waktu_kedatangan) || empty($asal_terminal)) {
    http_response_code(400);
    echo json_encode(["message" => "Field wajib: nomor_kendaraan, trayek, waktu_kedatangan, asal_terminal"]);
    exit;
}

$stmt = $koneksi->prepare("INSERT INTO kendaraan_masuk (nomor_kendaraan, trayek, waktu_kedatangan, jumlah_penumpang_masuk, asal_terminal) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssds", $nomor_kendaraan, $trayek, $waktu_kedatangan, $jumlah_penumpang_masuk, $asal_terminal);

if ($stmt->execute()) {
    echo json_encode(['message' => 'Data berhasil disimpan!']);
} else {
    error_log("API tambah_kendaraan_masuk error: " . $stmt->error);
    http_response_code(500);
    echo json_encode(['message' => 'Gagal menyimpan data!']);
}

$stmt->close();
$koneksi->close();
?>