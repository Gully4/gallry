<?php
/**
 * SISI PENGIRIM: Mengubah Foto Photographer menjadi Base64
 */
header('Content-Type: application/json');
date_default_timezone_set('Asia/Jakarta');

$dir = 'uploads_photographer/';
$files = file_exists($dir) ? glob($dir . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) : [];

if (empty($files)) {
    echo json_encode(["status" => "empty", "message" => "Belum ada foto fotografer."]);
    exit;
}

// Urutkan berdasarkan waktu modifikasi (terbaru di atas)
usort($files, function($a, $b) { return filemtime($b) - filemtime($a); });

$latestFile = $files[0];
$fileName = basename($latestFile);
$fileData = file_get_contents($latestFile);

// Proses Enkripsi Gambar -> Teks Base64
$base64Text = base64_encode($fileData);
$fileMime = mime_content_type($latestFile);

echo json_encode([
    "status" => "success",
    "channel" => "photographer",
    "filename" => $fileName,
    "mime" => $fileMime,
    "base64_data" => $base64Text
]);
?>
