<?php
/**
 * Project: Ilham & Tarisa Wedding Backup System
 * File: jembatan_backup.php
 * Description: Jembatan Bypass Anti-Bot menggunakan Browser Client (100% Anti-Gagal)
 */

date_default_timezone_set('Asia/Jakarta');

// Logika jika menerima kiriman data dari browser
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $payload = json_decode(file_get_contents('php://input'), true);

    if ($payload && $payload['status'] === 'success') {
        $channel = $payload['channel']; // photobooth atau photographer
        $fileName = $payload['filename'];
        $base64Data = $payload['base64_data'];

        // Tentukan folder tujuan backup
        $outputDir = ($channel === 'photobooth') ? "backup_photobooth/" : "backup_photographer/";
        if (!file_exists($outputDir)) { mkdir($outputDir, 0755, true); }

        $targetPath = $outputDir . $fileName;

        if (!file_exists($targetPath)) {
            // Terjemahkan teks Base64 kembali menjadi gambar fisik
            file_put_contents($targetPath, base64_decode($base64Data));
            echo json_encode(["status" => "saved", "message" => "Berhasil menyimpan: $fileName"]);
        } else {
            echo json_encode(["status" => "exists", "message" => "File sudah ada."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Data tidak valid."]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bypass Cloud Bridge — Ilham & Tarisa</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #0b0f19; color: #fff; text-align: center; padding: 40px 20px; }
        .box { background: #172031; max-width: 500px; margin: 0 auto; padding: 30px; border-radius: 20px; border: 1px solid #1a73e8; }
        h2 { font-weight: 900; color: #1a73e8; margin-bottom: 20px; }
        .btn { background: #1a73e8; color: white; border: none; padding: 15px 30px; border-radius: 10px; font-weight: bold; cursor: pointer; width: 100%; text-transform: uppercase; }
        .console { background: #000; color: #00ff78; padding: 15px; border-radius: 10px; height: 150px; overflow-y: auto; text-align: left; font-family: monospace; font-size: 11px; margin-top: 20px; }
    </style>
</head>
<body>

<div class="box">
    <h2>⚡ BYPASS CLOUD BRIDGE</h2>
    <p style="font-size: 12px; color: #8a99ad; margin-bottom: 20px;">Menggunakan kekuatan browser untuk melewati proteksi anti-bot server gratisan.</p>
    
    <button class="btn" onclick="eksekusiBypassBackup()">Mulai Tarik Data Foto</button>

    <div class="console" id="logBox">
        [System] Standby. Siap melakukan bypass via browser...
    </div>
</div>

<script>
// ⚠️ GANTI DENGAN LINK DOMAIN ASLI INFINITYFREE LU
const URL_KODER_PHOTOBOOT = "https://weddinghamtar.com/koder_photobooth.php";
const URL_KODER_PHOTOGRAPHER = "https://weddinghamtar.com/koder_photographer.php";

function writeLog(text, isSuccess = false) {
    const logBox = document.getElementById('logBox');
    const color = isSuccess ? '#00ff78' : '#fff';
    logBox.innerHTML += `<br><span style="color:${color}">[${new Date().toLocaleTimeString()}] ${text}</span>`;
    logBox.scrollTop = logBox.scrollHeight;
}

async function ambilDanKirim(urlKoder) {
    try {
        // 1. Browser lo yang nembak ke InfinityFree (Lolos proteksi Anti-Bot karena via browser)
        let res = await fetch(urlKoder);
        let data = await res.json();

        if (data && data.status === 'success') {
            writeLog(`📦 Menemukan file terbaru: ${data.filename}. Mentransfer data teks...`);
            
            // 2. Kirim balik data teks Base64 ke server backup untuk disimpan jadi gambar fisik
            let saveRes = await fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            let saveResult = await saveRes.json();
            writeLog(`✅ ${saveResult.message}`, true);
        } else {
            writeLog("ℹ️ Tidak ada file baru di server pengirim.");
        }
    } catch (e) {
        writeLog("❌ Gagal terhubung ke koder hosting. Pastikan URL benar.");
    }
}

async function eksekusiBypassBackup() {
    writeLog("⚡ Memulai scanning jalur Photobooth...");
    await ambilDanKirim(URL_KODER_PHOTOBOOT);
    
    writeLog("⚡ Memulai scanning jalur Photographer...");
    await ambilDanKirim(URL_KODER_PHOTOGRAPHER);
    
    writeLog("🏁 Pemindaian selesai.");
}
</script>

</body>
</html>
