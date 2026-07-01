<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: api_auto_receiver.php
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$targetDir = "uploads_photographer/";
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $fileName = $_FILES['photo']['name'];
    $fileTmp  = $_FILES['photo']['tmp_name'];
    
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    // Penamaan unik microtime anti-bentrok
    $newFileName = "AUTO_" . sprintf("%014.4f", microtime(true)) . "_" . rand(100, 999) . "." . $ext;
    $targetPath = $targetDir . $newFileName;
    
    // 🔥 PROSES AUTO-COMPRESS DI SERVER PHP GD
    // Mengubah file raksasa kiriman background app menjadi maksimal lebar 1600px saja
    list($width, $height, $type) = getimagesize($fileTmp);
    
    if ($type === IMAGETYPE_JPEG || $type === IMAGETYPE_PNG) {
        $maxDim = 1600;
        if ($width > $maxDim || $height > $maxDim) {
            $ratio = $width / $height;
            if ($ratio > 1) {
                $newWidth = $maxDim;
                $newHeight = $maxDim / $ratio;
            } else {
                $newHeight = $maxDim;
                $newWidth = $maxDim * $ratio;
            }
            
            $src = ($type === IMAGETYPE_JPEG) ? imagecreatefromjpeg($fileTmp) : imagecreatefrompng($fileTmp);
            $dst = imagecreatetruecolor($newWidth, $newHeight);
            
            // Pertahankan transparansi jika PNG
            if ($type === IMAGETYPE_PNG) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
            }
            
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            
            // Simpan dengan kompresi kualitas 75%
            if ($type === IMAGETYPE_JPEG) {
                imagejpeg($dst, $targetPath, 75);
            } else {
                imagepng($dst, $targetPath, 7);
            }
            
            imagedestroy($src);
            imagedestroy($dst);
            
            echo json_encode(["status" => "success", "message" => "Otomatis Masuk & Dikompresi!", "file" => $newFileName]);
            exit;
        }
    }

    // Jika file aslinya sudah kecil, langsung pindahkan biasa
    if (move_uploaded_file($fileTmp, $targetPath)) {
        echo json_encode(["status" => "success", "message" => "Terpancar!", "file" => $newFileName]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Gagal menulis file."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Tidak ada data file."]);
}
exit;
