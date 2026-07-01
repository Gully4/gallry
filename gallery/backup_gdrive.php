<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: backup_gdrive.php
 * Description: Backup Foto ke Google Drive via Jalur Browser Client-Side (Anti-Blokir Hosting)
 */

date_default_timezone_set('Asia/Jakarta');

$photoDir = 'uploads_photographer/';
$filesList = [];

if (file_exists($photoDir) && is_dir($photoDir)) {
    $files = glob($photoDir . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);
    // Urutkan berdasarkan yang paling baru diupload
    usort($files, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });
    
    foreach ($files as $file) {
        $filesList[] = [
            'name' => basename($file),
            'url'  => $file, // URL lokal untuk dibaca oleh browser nanti
            'size' => round(filesize($file) / (1024 * 1024), 2) . ' MB'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Drive Cloud Backup</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --dark: #0b0f19; --blue: #1a73e8; --card: #172031; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Montserrat', sans-serif; background: var(--dark); color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .container { background: var(--card); border-radius: 20px; padding: 30px; width: 100%; max-width: 500px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { color: #fff; font-size: 22px; font-weight: 900; margin-bottom: 5px; }
        .subtitle { font-size: 12px; color: #8a99ad; margin-bottom: 25px; }
        .info-box { background: rgba(0,0,0,0.3); padding: 15px; border-radius: 12px; margin-bottom: 20px; text-align: left; font-size: 13px; }
        .status-log { background: #000; color: #00ffcc; padding: 15px; border-radius: 10px; font-family: monospace; font-size: 11px; text-align: left; height: 150px; overflow-y: auto; margin-bottom: 20px; border: 1px solid #1a2e4c; }
        .btn-gdrive { background: var(--blue); color: #fff; padding: 15px; border-radius: 12px; font-weight: 700; font-size: 14px; display: block; border: none; width: 100%; cursor: pointer; text-transform: uppercase; transition: background 0.2s; }
        .btn-gdrive:hover { background: #155cb4; }
        .btn-gdrive:disabled { background: #475569; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="container">
    <h2>🤖 GOOGLE DRIVE BACKUP</h2>
    <div class="subtitle">Sistem Pengaman Jalur Browser (Anti-Blokir Server)</div>

    <div class="info-box">
        📊 <strong>Total File di Server:</strong> <?= count($filesList) ?> Gambar<br>
        📂 <strong>Target Penyimpanan:</strong> Google Drive Cloud
    </div>

    <div class="status-log" id="logBox">
        [System] Standby. Siap melakukan sinkronisasi...
    </div>

    <button class="btn-gdrive" id="btnMulai" onclick="mulaiBackupKeDrive()">
        🚀 Mulai Backup ke Drive
    </button>
</div>

<script>
// ⚠️ PASTE KODE WEB APP URL DARI GOOGLE APPS SCRIPT KAMU DI SINI
const GOOGLE_SCRIPT_URL = "https://script.google.com/macros/s/AKfycbwl4m6OvIza0qRbzjvLaM81dmJs220T7zbo-_TxQVl4ujRqG_ESdJjS5y266ZvjBJa4ng/exec";

const filesToUpload = <?= json_encode($filesList) ?>;
const logBox = document.getElementById('logBox');
const btnMulai = document.getElementById('btnMulai');

function writeLog(text) {
    logBox.innerHTML += `<br>[${new Date().toLocaleTimeString('id-ID')}] ${text}`;
    logBox.scrollTop = logBox.scrollHeight;
}

async function mulaiBackupKeDrive() {
    if (filesToUpload.length === 0) {
        writeLog("❌ Tidak ada foto di server untuk dibackup.");
        return;
    }

    btnMulai.disabled = true;
    writeLog("⚡ Memulai proses pemeriksaan file server...");

    // Mengunggah maksimal 5 file terbaru agar browser tidak freeze
    const maxFiles = Math.min(filesToUpload.length, 5);
    
    for (let i = 0; i < maxFiles; i++) {
        const fileData = filesToUpload[i];
        writeLog(`⏳ Memproses file (${i+1}/${maxFiles}): ${fileData.name}...`);
        
        try {
            // 1. Ambil file asli dari folder server menggunakan fetch browser
            const response = await fetch(fileData.url);
            const blob = await response.blob();
            
            // 2. Ubah file menjadi format teks Base64 agar bisa dikirim lewat JSON
            const base64Data = await new Promise((resolve) => {
                const reader = new FileReader();
                reader.onloadend = () => resolve(reader.result.split(',')[1]);
                reader.readAsDataURL(blob);
            });

            // 3. Tembak langsung dari browser kamu ke Google Apps Script
            const uploadRes = await fetch(GOOGLE_SCRIPT_URL, {
                method: "POST",
                mode: "no-cors", // Menghindari masalah aturan CORS lintas domain
                headers: { "Content-Type": "text/plain" },
                body: JSON.stringify({
                    file: base64Data,
                    name: fileData.name,
                    type: blob.type
                })
            });

            writeLog(`✅ Sukses Terkirim ke Drive: ${fileData.name}`);
            
        } catch (error) {
            writeLog(`❌ Gagal mengirim ${fileData.name}: ${error.message}`);
        }
    }

    writeLog("🏁 Proses backup selesai!");
    btnMulai.disabled = false;
}
</script>

</body>
</html>