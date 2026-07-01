<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: api_auto_receiver.php
 * Description: Receiver utama + Auto Forward Foto Real-Time ke Grup Telegram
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

// ==========================================
// PENGATURAN BOT TELEGRAM (MASUKKAN DI SINI)
// ==========================================
$botToken = "8992003147:AAHDcE8mTItn5LKnuL4eY3_-aNJXpDzv4kQ";
$chatId   = "-1003466814622"; 
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $fileName = $_FILES['photo']['name'];
    $fileTmp  = $_FILES['photo']['tmp_name'];
    
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = "AUTO_" . sprintf("%014.4f", microtime(true)) . "_" . rand(100, 999) . "." . $ext;
    $targetPath = $targetDir . $newFileName;
    
    // 1. PROSES AUTO-COMPRESS DI SERVER PHP GD (Biar file enteng sebelum dikirim)
    list($width, $height, $type) = getimagesize($fileTmp);
    $isCompressed = false;
    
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
            
            if ($type === IMAGETYPE_PNG) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
            }
            
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            
            if ($type === IMAGETYPE_JPEG) {
                imagejpeg($dst, $targetPath, 75);
            } else {
                imagepng($dst, $targetPath, 7);
            }
            
            imagedestroy($src);
            imagedestroy($dst);
            $isCompressed = true;
        }
    }

    // Jika tidak perlu dikompres, pindahkan file biasa
    if (!$isCompressed) {
        if (!move_uploaded_file($fileTmp, $targetPath)) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal menulis file."]);
            exit;
        }
    }

    // 2. JALUR GAIB: LANGSUNG OPER FOTO KE GRUP TELEGRAM (REAL-TIME)
    if (file_exists($targetPath)) {
        $telegramUrl = "https://api.telegram.org/bot" . $botToken . "/sendPhoto";
        $postFields = [
            'chat_id' => $chatId,
            'photo'   => new CURLFile(realpath($targetPath)),
            'caption' => "📸 [BACKUP REAL-TIME]\nFoto berhasil masuk ke server dan proyektor website!\nNama: " . $newFileName
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $telegramUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        // Set timeout pendek agar proses upload fotografer tidak terganggu/menunggu lama
        curl_setopt($ch, CURLOPT_TIMEOUT, 10); 
        curl_exec($ch);
        curl_close($ch);
    }

    echo json_encode(["status" => "success", "message" => "Terpancar ke Layar & Telegram!", "file" => $newFileName]);
    exit;

} else {
    echo json_encode(["status" => "error", "message" => "Tidak ada data file."]);
}
exit;