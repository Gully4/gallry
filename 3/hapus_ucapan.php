<?php
// ========================================================
// ENGINE PHP: HAPUS UCAPAN TAMU TERTENTU BY ID
// ========================================================
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Ambil payload dari JavaScript admin
$inputData = file_get_contents('php://input');
$data = json_decode($inputData, true);

// 1. Validasi Password Keamanan Admin
if (!$data || $data['password'] !== 'admin123') { 
    echo json_encode([
        'status' => 'error',
        'message' => 'Akses ditolak! Password admin salah, bro.'
    ]);
    exit();
}

$idHapus = isset($data['id']) ? $data['id'] : null;
if (!$idHapus) {
    echo json_encode([
        'status' => 'error',
        'message' => 'ID ucapan yang mau dihapus tidak ditemukan, bro!'
    ]);
    exit();
}

$fileJson = 'ucapan.json';

if (!file_exists($fileJson)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'File ucapan.json belum terbentuk di server.'
    ]);
    exit();
}

// 2. Baca basis data ucapan saat ini
$fileData = file_get_contents($fileJson);
$databaseLokal = json_decode($fileData, true);

if (!is_array($databaseLokal)) {
    $databaseLokal = [];
}

// 3. Filter array untuk membuang ID yang dicari
$databaseBaru = [];
$ketemu = false;

foreach ($databaseLokal as $item) {
    if ($item['id'] == $idHapus) {
        $ketemu = true; // Tandai kalau data berhasil dilewati (dihapus)
        continue; 
    }
    $databaseBaru[] = $item;
}

if (!$ketemu) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Ucapan gagal dihapus karena ID tidak cocok di database json.'
    ]);
    exit();
}

// 4. Tulis kembali data terbaru ke ucapan.json
if (file_put_contents($fileJson, json_encode($databaseBaru, JSON_PRETTY_PRINT))) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Ucapan tamu berhasil dihapus dari server, bro!'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal memperbarui file ucapan.json. Cek permission CHMOD file lo.'
    ]);
}
?>