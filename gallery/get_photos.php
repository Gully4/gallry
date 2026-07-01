<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: get_photos.php
 * Description: Mengambil daftar foto dari folder uploads secara real-time,
 * mengurutkannya dari yang terbaru, dan dilengkapi validasi keamanan.
 */

// 1. PENGATURAN HEADER & CORS SECURITY
// Mengizinkan akses dari domain mana pun (berguna jika front-end dan back-end terpisah domain)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// 2. KONFIGURASI DIREKTORI
$uploadDir = 'uploads/';

// Jalankan pengecekan apakah folder penyimpanan ada
if (!file_exists($uploadDir) || !is_dir($uploadDir)) {
    // Jika tidak ada, kirim response sukses namun dengan array kosong + pesan status
    echo json_encode([
        "status" => "empty",
        "message" => "Direktori penyimpanan 'uploads/' belum dibuat atau kosong.",
        "photos" => []
    ]);
    exit;
}

// 3. SCANNING FILE DENGAN FILTER EKSTENSI GAMBAR (ANTI-HACKING FILTER)
// Menggunakan GLOB_BRACE untuk menangkap ekstensi .jpg, .jpeg, .JPG, maupun .JPEG
$files = glob($uploadDir . '*.{jpg,jpeg,JPG,JPEG}', GLOB_BRACE);

$photoList = [];

if (!empty($files) && is_array($files)) {
    
    // 4. SORTING ENGINE (Mengurutkan berdasarkan waktu modifikasi file - Terbaru di paling atas)
    usort($files, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });

    // 5. ITERASI DATA & VALIDASI INTEGRITAS FILE
    foreach ($files as $file) {
        
        // Memastikan file benar-benar ada dan ukurannya tidak nol (bukan file korup)
        if (file_exists($file) && filesize($file) > 0) {
            
            // Mengambil timestamp waktu upload foto
            $timestamp = filemtime($file);
            
            // Struktur data mendetail untuk setiap foto
            $photoList[] = [
                "url" => $file,                                 // Path file untuk tag <img src="...">
                "filename" => basename($file),                  // Nama file asli (contoh: wedding_17181920.jpg)
                "uploaded_at" => date("Y-m-d H:i:s", $timestamp), // Format tanggal manusiawi
                "timestamp" => $timestamp,                      // Unix timestamp untuk hitungan JavaScript
                "size_kb" => round(filesize($file) / 1024, 2)   // Ukuran file dalam satuan Kilobytes
            ];
        }
    }
}

// 6. OUTPUT JSON RESPONSE
// Bungkus ke dalam objek utama agar pengolahan data di JavaScript jauh lebih rapi dan aman
echo json_encode([
    "status" => "success",
    "total_photos" => count($photoList),
    "last_updated" => date("Y-m-d H:i:s"),
    "photos" => $photoList
]);
exit;
