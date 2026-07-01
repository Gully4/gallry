<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight request untuk mengamankan CORS browser
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$uploadDir = 'uploads/';

// Membuat folder uploads otomatis jika belum ada di server
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// 1. PROSES INPUT/UNGGAH FOTO DARI KAMERA TAMU (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image'])) {
    $imgData = $_POST['image'];
    
    // SOLUSI AMAN: Memotong header base64 baik format jpg maupun jpeg secara fleksibel
    $imgData = preg_replace('#^data:image/[^;]+;base64,#', '', $imgData);
    $imgData = str_replace(' ', '+', $imgData);
    $decodedData = base64_decode($imgData);
    
    // Penamaan file unik berdasarkan timestamp agar tidak saling menimpa
    $fileName = 'wedding_' . time() . '_' . rand(100, 999) . '.jpg';
    $filePath = $uploadDir . $fileName;
    
    if (file_put_contents($filePath, $decodedData)) {
        echo json_encode([
            "status" => "success",
            "message" => "Foto berhasil disimpan!",
            "file" => $filePath
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menulis file. Cek permission folder uploads."
        ]);
    }
    exit;
}

// Jika ada request nyasar tanpa parameter yang jelas
echo json_encode([
    "status" => "error",
    "message" => "Metode request tidak dikenali atau parameter salah."
]);
