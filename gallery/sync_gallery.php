<?php
// SELIPKAN INI DI KODE BARIS PERTAMA SYNC_GALLERY.PHP UNTUK PROTEKSI SESSION
require_once 'auth_check.php';
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: sync_gallery.php
 * Description: File Utility Sinkronisasi & Detektor File Foto Ghaib / Rusak
 */

// 1. PENGATURAN HEADER & CORS SECURITY
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Content-Type: application/json; charset=UTF-8");

// Memaksa browser dan server untuk tidak menyimpan cache data halaman ini (Anti Cache Keras)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Set zona waktu agar sinkron dengan waktu upload Indonesia
date_default_timezone_set('Asia/Jakarta');

// 2. KONFIGURASI DIREKTORI (Sama dengan upload.php & get_photos.php)
$uploadDir = 'uploads/';

// Jalankan pengecekan apakah folder penyimpanan ada di server
if (!file_exists($uploadDir) || !is_dir($uploadDir)) {
    echo json_encode([
        "status" => "error",
        "message" => "FATAL: Direktori penyimpanan '" . $uploadDir . "' tidak ditemukan di server Anda.",
        "sync_info" => [
            "total_file_nyata_di_folder" => 0,
            "total_file_korup_terdeteksi" => 0
        ],
        "daftar_file_nyata" => [],
        "daftar_file_korup" => []
    ]);
    exit;
}

// 3. SCANNING FILE FISIK DENGAN FILTER EKSTENSI (Gunakan pola GLOB yang sama seperti get_photos.php)
$filesOnServer = glob($uploadDir . '*.{jpg,jpeg,JPG,JPEG}', GLOB_BRACE);

$photoSehat = [];
$photoBermasalah = [];

if ($filesOnServer && is_array($filesOnServer)) {
    
    // 4. SORTING ENGINE (Urutkan berdasarkan waktu modifikasi file terbaru di paling atas)
    usort($filesOnServer, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });

    // 5. VALIDASI INTEGRITAS TIAP FILE FOTO
    foreach ($filesOnServer as $file) {
        $filename = basename($file);
        $size = filesize($file);

        // Jika file ada secara fisik dan ukurannya lebih besar dari 0 Byte, maka file tersebut Sehat
        if (file_exists($file) && $size > 0) {
            $timestamp = filemtime($file);
            $photoSehat[] = [
                "url" => $file,
                "filename" => $filename,
                "uploaded_at" => date("Y-m-d H:i:s", $timestamp),
                "timestamp" => $timestamp,
                "size_kb" => round($size / 1024, 2)
            ];
        } else {
            // Jika file berukuran 0 Byte atau tidak terbaca sistem, dikategorikan Bermasalah/Korup
            $photoBermasalah[] = [
                "url" => $file,
                "filename" => $filename,
                "reason" => "File rusak / Korup / Berukuran 0 KB"
            ];
        }
    }
}

// 6. OUTPUT JSON RESPONSE UNTUK INTEGRASI DAN PENGECEKAN ADMIN
echo json_encode([
    "status" => "success",
    "sync_info" => [
        "total_file_nyata_di_folder" => count($photoSehat),
        "total_file_korup_terdeteksi" => count($photoBermasalah),
        "pesan_analisis" => "Jika angka total_file_nyata_di_folder bernilai " . count($photoSehat) . " (Sesuai isi folder), tetapi di website utama Photobooth.html muncul lebih dari itu, itu artinya browser HP user menduplikasi tampilan akibat Hard Cache data lama dari sesi sebelumnya."
    ],
    "daftar_file_nyata" => $photoSehat,
    "daftar_file_korup" => $photoBermasalah
]);
exit;
