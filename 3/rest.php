<?php
/**
 * REST API - Reset / Reboot Database Ucapan
 * Professional & Secure Grade
 */

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$inputData = file_get_contents('php://input');
$data = json_decode($inputData, true);

// DEFINE SECURE CREDENTIALS (Ganti ke hash di production jika diperlukan)
// Kita samakan dengan input default di admin.html lo: muhham7n
define('ADMIN_PASSWORD', 'muhham7n'); 

if (!$data || !isset($data['password']) || $data['password'] !== ADMIN_PASSWORD) {
    http_response_code(403);
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized: Akses ditolak. Password administrasi salah.'
    ]);
    exit();
}

$fileJson = 'ucapan.json';

// Menggunakan penulisan data kosong yang clean
if (file_put_contents($fileJson, json_encode([], JSON_PRETTY_PRINT))) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Initialization Success: Database ucapan berhasil dikosongkan.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Internal Server Error: Gagal memodifikasi berkas ucapan.json. Periksa permission folder.'
    ]);
}
?>
