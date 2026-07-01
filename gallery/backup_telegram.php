<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: backup_telegram.php
 * Description: Auto-Backup Telegram dengan Fitur Auto-Compress Gambar Raksasa (Anti-Gagal)
 */

date_default_timezone_set('Asia/Jakarta');

// 🔐 PENGAMAN URL
if (!isset($_GET['token']) || $_GET['token'] !== 'pasukan_dewa_telegram') {
    http_response_code(403);
    die("❌ Akses Ditolak!");
}

$photoDir = 'uploads_photographer/';

// Hitung statistik folder untuk info di layar
$totalFiles = 0;
$totalSize = 0;
if (file_exists($photoDir) && is_dir($photoDir)) {
    $filesForStats = glob($photoDir . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);
    $totalFiles = count($filesForStats);
    foreach ($filesForStats as $file) {
        $totalSize += filesize($file);
    }
}
$totalSizeMb = round($totalSize / (1024 * 1024), 2);

// ==========================================
// PENGATURAN BOT TELEGRAM (PASTIKAN BENAR!)
// ==========================================
$botToken = "8992003147:AAHDcE8mTItn5LKnuL4eY3_-aNJXpDzv4kQ";
$chatId   = "-1003466814622"; 
// ==========================================

$statusMessage = "Standby menghitung mundur...";
$statusType = "info";

$isCron = (isset($_SERVER['HTTP_USER_AGENT']) && (strpos($_SERVER['HTTP_USER_AGENT'], 'Wget') !== false || strpos($_SERVER['HTTP_USER_AGENT'], 'curl') !== false));
$isTriggered = isset($_GET['action']) && $_GET['action'] === 'run';

if ($isCron || $isTriggered) {
    if (!file_exists($photoDir) || !is_dir($photoDir)) {
        $statusMessage = "❌ Folder foto tidak ditemukan.";
        $statusType = "error";
    } else {
        $files = glob($photoDir . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);
        if (empty($files)) {
            $statusMessage = "📭 Info: Belum ada foto baru untuk dibackup.";
            $statusType = "warning";
        } else {
            // Urutkan berdasarkan waktu modifikasi terbaru
            usort($files, function($a, $b) {
                return filemtime($b) - filemtime($a);
            });

            // Kirim 3 foto paling baru setiap jamnya agar hemat resource server
            $maxBackup = 3; 
            $countSuccess = 0;

            for ($i = 0; $i < min(count($files), $maxBackup); $i++) {
                $file = $files[$i];
                if (file_exists($file) && filesize($file) > 0) {
                    
                    // 🔥 PROSES AUTO-COMPRESS DI SINI SEBELUM TEMBAK KE TELEGRAM
                    $tempCompressedFile = 'temp_backup_' . basename($file);
                    
                    list($width, $height, $type) = getimagesize($file);
                    $maxDim = 1200; // Maksimal resolusi lebar/tinggi gambar
                    
                    if ($width > $maxDim || $height > $maxDim) {
                        $ratio = $width / $height;
                        if ($ratio > 1) {
                            $newWidth = $maxDim; $newHeight = $maxDim / $ratio;
                        } else {
                            $newHeight = $maxDim; $newWidth = $maxDim * $ratio;
                        }
                        
                        $src = ($type === IMAGETYPE_JPEG || $type === IMAGETYPE_JPG) ? imagecreatefromjpeg($file) : imagecreatefrompng($file);
                        $dst = imagecreatetruecolor($newWidth, $newHeight);
                        
                        if ($type === IMAGETYPE_PNG) {
                            imagealphablending($dst, false); imagesavealpha($dst, true);
                        }
                        
                        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                        imagejpeg($dst, $tempCompressedFile, 75); // Kompresi kualitas aman 75%
                        
                        imagedestroy($src); imagedestroy($dst);
                        $fileToSend = $tempCompressedFile;
                    } else {
                        // Kalau file aslinya kebetulan sudah kecil, gunakan file asli
                        $fileToSend = $file;
                    }

                    // TEMBAK FILE COMPRESSED KE TELEGRAM VIA METHOD sendPhoto
                    $telegramUrl = "https://api.telegram.org/bot" . $botToken . "/sendPhoto";
                    $postFields = [
                        'chat_id' => $chatId,
                        'photo'   => new CURLFile(realpath($fileToSend)),
                        'caption' => "📸 [LIVE-BACKUP] " . basename($file) . "\n⏱️ Waktu: " . date('H:i:s', filemtime($file)) . " WIB"
                    ];

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $telegramUrl);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    $res = curl_exec($ch);
                    curl_close($ch);

                    // Hapus file sampah kompresi sementara jika tadi dibuat
                    if (file_exists($tempCompressedFile)) {
                        unlink($tempCompressedFile);
                    }

                    if ($res) {
                        $jsonRes = json_decode($res, true);
                        if (isset($jsonRes['ok']) && $jsonRes['ok'] === true) {
                            $countSuccess++;
                        }
                    }
                }
            }

            if ($countSuccess > 0) {
                $statusMessage = "🚀 BERHASIL! [ " . $countSuccess . " ] Foto terbaru otomatis dikompres & meluncur ke Telegram!";
                $statusType = "success";
            } else {
                $statusMessage = "❌ Server menolak pengiriman. Coba periksa apakah bot kamu sudah dijadikan ADMIN di dalam grup.";
                $statusType = "error";
            }
        }
    }
    if ($isCron) {
        echo $statusMessage; exit;
    }
}

$currentMinute = (int)date('i'); $currentSecond = (int)date('s');
$secondsLeft = ((60 - $currentMinute - 1) * 60) + (60 - $currentSecond);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telegram Backup Monitor</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800;900&display=swap" rel="stylesheet">
    <style>
        :root { --dark: #060409; --gold: #d4af37; --card: #110924; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Montserrat', sans-serif; background: var(--dark); color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .container { background: var(--card); border: 2px solid rgba(212,175,55,0.3); border-radius: 24px; padding: 30px; width: 100%; max-width: 480px; text-align: center; box-shadow: 0 15px 40px rgba(0,0,0,0.6); }
        h2 { color: var(--gold); font-size: 20px; font-weight: 900; letter-spacing: 1px; margin-bottom: 5px; }
        .subtitle { font-size: 11px; color: #8e82b5; margin-bottom: 25px; }
        .countdown-box { background: #06030d; padding: 20px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.05); margin-bottom: 25px; }
        .timer { font-size: 36px; font-weight: 900; color: #00ff78; letter-spacing: 2px; font-family: monospace; }
        .timer-label { font-size: 10px; color: #a197b9; text-transform: uppercase; margin-top: 5px; letter-spacing: 1px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
        .info-item { background: rgba(0,0,0,0.2); border-radius: 12px; padding: 15px; text-align: left; border: 1px solid rgba(212,175,55,0.1); }
        .info-title { font-size: 10px; color: #8e82b5; text-transform: uppercase; font-weight: 600; }
        .info-value { font-size: 18px; font-weight: 800; color: #fff; margin-top: 5px; }
        .status-box { padding: 12px 15px; border-radius: 10px; font-size: 12px; font-weight: 600; text-align: left; margin-bottom: 20px; line-height: 1.4; }
        .status-info { background: #1a1528; color: #bcaedc; border-left: 4px solid #8e82b5; }
        .status-success { background: #072213; color: #63e6be; border-left: 4px solid #00ff78; }
        .status-warning { background: #241d08; color: #f3d16c; border-left: 4px solid #f3d16c; }
        .status-error { background: #290b15; color: #ff85a1; border-left: 4px solid #ff0055; }
        .btn-manual { background: linear-gradient(135deg, var(--gold), #aa8416); color: #000; padding: 14px; border-radius: 12px; font-weight: 800; font-size: 13px; display: block; text-transform: uppercase; border: none; width: 100%; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h2>🤖 TELEGRAM LIVE MONITOR</h2>
    <div class="subtitle">Sistem Kompresi & Auto-Backup Ringan</div>

    <div class="countdown-box">
        <div class="timer" id="countdownTimer">00:00</div>
        <div class="timer-label">Menuju Sinkronisasi Berikutnya</div>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="info-title">📸 Total Foto Server</div>
            <div class="info-value"><?= $totalFiles ?> Gambar</div>
        </div>
        <div class="info-item">
            <div class="info-title">💾 Kapasitas Folder</div>
            <div class="info-value"><?= $totalSizeMb ?> MB</div>
        </div>
    </div>

    <div class="status-box status-<?= $statusType ?>">
        📢 Informasi: <?= $statusMessage ?>
    </div>

    <button class="btn-manual" onclick="runBackupManual()">
        ⚡ KIRIM FOTO SEKARANG
    </button>
</div>

<script>
let totalSeconds = <?= $secondsLeft ?>;
function startTimer() {
    const timerDisplay = document.getElementById('countdownTimer');
    const interval = setInterval(() => {
        if (totalSeconds <= 0) {
            timerDisplay.innerText = "00:00"; clearInterval(interval);
            setTimeout(() => { window.location.reload(); }, 2000); return;
        }
        let minutes = Math.floor(totalSeconds / 60); let seconds = totalSeconds % 60;
        timerDisplay.innerText = (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
        totalSeconds--;
    }, 1000);
}
function runBackupManual() {
    const currentUrl = new URL(window.location.href);
    currentUrl.searchParams.set('action', 'run');
    window.location.href = currentUrl.toString();
}
window.onload = startTimer;
</script>
</body>
</html>