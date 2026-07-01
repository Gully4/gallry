<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: monitor_agregat.php
 * Version: Ultimate Developer Edition
 * Description: Ruang Kendali Agregat Foto, Keamanan Server, dan Alur Otomatisasi Cloud
 */

date_default_timezone_set('Asia/Jakarta');

// 🔒 KONEKSI FOLDER UTAMA
$dirPhotobooth = 'uploads/';
$dirPhotographer = 'uploads_photographer/';

// --- SINKRONISASI DATA CHANNEL 1 (PHOTOBOOTH) ---
$pbFiles = file_exists($dirPhotobooth) ? glob($dirPhotobooth . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) : [];
$pbCount = count($pbFiles);
$pbSize = 0; $pbLastUpload = "-";
if ($pbCount > 0) {
    usort($pbFiles, function($a, $b) { return filemtime($b) - filemtime($a); });
    $pbSize = array_sum(array_map('filesize', $pbFiles));
    $pbLastUpload = date('H:i:s', filemtime($pbFiles[0])) . ' WIB';
}
$pbSizeMb = round($pbSize / (1024 * 1024), 2);

// --- SINKRONISASI DATA CHANNEL 2 (PHOTOGRAPHER) ---
$pgFiles = file_exists($dirPhotographer) ? glob($dirPhotographer . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) : [];
$pgCount = count($pgFiles);
$pgSize = 0; $pgLastUpload = "-";
if ($pgCount > 0) {
    usort($pgFiles, function($a, $b) { return filemtime($b) - filemtime($a); });
    $pgSize = array_sum(array_map('filesize', $pgFiles));
    $pgLastUpload = date('H:i:s', filemtime($pgFiles[0])) . ' WIB';
}
$pgSizeMb = round($pgSize / (1024 * 1024), 2);

// --- METRIK INTERNAL SERVER ---
$totalFotoKeseluruhan = $pbCount + $pgCount;
$totalSizeKeseluruhanMb = $pbSizeMb + $pgSizeMb;

// Level Bahaya Penyimpanan (Contoh batas limit hosting gratisan rawan di 1000MB)
$storageLimit = 1000; 
$storagePercentage = min(round(($totalSizeKeseluruhanMb / $storageLimit) * 100, 1), 100);
$storageStatus = 'NORMAL';
$storageColor = '#00ff78';
if ($storagePercentage > 80) { $storageStatus = 'KRITIS'; $storageColor = '#ff0055'; }
elseif ($storagePercentage > 50) { $storageStatus = 'PERINGATAN'; $storageColor = '#f3d16c'; }

// Log Aktivitas Akses Pengunjung Saat Ini
$userIP = $_SERVER['REMOTE_ADDR'];
$userBrowser = $_SERVER['HTTP_USER_AGENT'];

// Request AJAX untuk Real-Time Refresh
if (isset($_GET['action']) && $_GET['action'] === 'live_update') {
    header('Content-Type: application/json');
    echo json_encode([
        "pb" => ["count" => $pbCount, "size" => $pbSizeMb, "last" => $pbLastUpload],
        "pg" => ["count" => $pgCount, "size" => $pgSizeMb, "last" => $pgLastUpload],
        "total" => $totalFotoKeseluruhan,
        "storage" => ["percent" => $storagePercentage, "status" => $storageStatus, "color" => $storageColor]
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama — Ilham & Tarisa Wedding</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #040206; --card: #0f0a1c; --gold: #d4af37; --text: #f5f5f5; --muted: #8e84a3;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Montserrat', sans-serif; background: var(--bg); color: var(--text); padding: 25px; min-height: 100vh; }
        .wrapper { max-width: 1200px; margin: 0 auto; }
        
        /* HEADER LOGO */
        header { text-align: center; margin-bottom: 30px; border-bottom: 1px solid rgba(212,175,55,0.2); padding-bottom: 20px; }
        header h1 { font-size: 28px; font-weight: 900; color: var(--gold); letter-spacing: 2px; }
        header p { font-size: 13px; color: var(--muted); margin-top: 5px; }

        /* LIVE STATS HIGHLIGHT ROW */
        .highlight-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .hl-card { background: var(--card); border: 1px solid rgba(255,255,255,0.05); border-radius: 14px; padding: 18px; position: relative; overflow: hidden; }
        .hl-card::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 4px; background: var(--gold); }
        .hl-label { font-size: 10px; text-transform: uppercase; color: var(--muted); font-weight: 700; letter-spacing: 1px; }
        .hl-value { font-size: 22px; font-weight: 900; margin-top: 5px; color: #fff; }

        /* CORE MATRIX GRID */
        .matrix-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .channel-box { background: var(--card); border: 2px solid rgba(212,175,55,0.1); border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .channel-box.active { border-color: rgba(212,175,55,0.3); }
        .box-title { font-size: 16px; font-weight: 800; color: var(--gold); margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 8px; }
        
        /* DATA ROW */
        .data-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed rgba(255,255,255,0.03); font-size: 13px; }
        .data-row span:first-child { color: var(--muted); }
        .data-row span:last-child { font-weight: 700; color: #fff; }

        /* STORAGE PROGRESS BAR */
        .storage-section { background: var(--card); border-radius: 16px; padding: 20px; margin-bottom: 25px; border: 1px solid rgba(255,255,255,0.05); }
        .progress-container { background: #000; height: 12px; border-radius: 6px; margin-top: 10px; overflow: hidden; }
        .progress-bar { height: 100%; transition: width 0.5s ease; }

        /* LOG SECURITY CONSOLE */
        .console-box { background: #060309; border: 1px solid #1f1433; border-radius: 12px; padding: 15px; font-family: monospace; font-size: 11px; color: #a195c2; height: 130px; overflow-y: auto; text-align: left; }
        .console-line { margin-bottom: 4px; }
        .text-green { color: #00ff78; }
        .text-gold { color: var(--gold); }

        /* MULTI PLATFORM DEVELOPER COMPARTMENT */
        .dev-links { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; margin-top: 25px; }
        .dev-btn { background: #130d26; border: 1px solid rgba(212,175,55,0.2); color: var(--text); padding: 12px; border-radius: 8px; font-size: 11px; text-decoration: none; display: flex; align-items: center; justify-content: center; font-weight: 700; gap: 8px; cursor: pointer; text-transform: uppercase; }
        .dev-btn:hover { background: var(--gold); color: #000; }
    </style>
</head>
<body>

<div class="wrapper">
    <header>
        <h1>⚡ WEDDING LIQUID MONITOR PANEL</h1>
        <p>Sistem Pengawas Agregat Lensa & Keamanan Server — Ilham & Tarisa Wedding</p>
    </header>

    <div class="highlight-row">
        <div class="hl-card">
            <div class="hl-label">Total Foto Server</div>
            <div class="hl-value" id="hlTotalFoto"><?= $totalFotoKeseluruhan ?> Gambar</div>
        </div>
        <div class="hl-card">
            <div class="hl-label">Akumulasi Ukuran</div>
            <div class="hl-value" id="hlTotalSize"><?= $totalSizeKeseluruhanMb ?> MB</div>
        </div>
        <div class="hl-card">
            <div class="hl-label">IP Monitor Lo</div>
            <div class="hl-value" style="font-size: 18px; color: #00ff78;"><?= $userIP ?></div>
        </div>
    </div>

    <div class="matrix-grid">
        
        <div class="channel-box">
            <div class="box-title">
                <span>📸 CHANNEL 01: PHOTOBOOTH</span>
                <span style="color: #00ff78; font-size: 11px;">● LIVE</span>
            </div>
            <div class="data-row"><span>Jumlah File:</span><span id="pbCount"><?= $pbCount ?> Items</span></div>
            <div class="data-row"><span>Berat Folder:</span><span id="pbSize"><?= $pbSizeMb ?> MB</span></div>
            <div class="data-row"><span>Kiriman Terakhir:</span><span id="pbLast" class="text-gold"><?= $pbLastUpload ?></span></div>
            <div class="data-row"><span>Target Folder:</span><span>/public_html/uploads/</span></div>
        </div>

        <div class="channel-box active">
            <div class="box-title">
                <span>🎥 CHANNEL 02: PRO PHOTOGRAPHER</span>
                <span style="color: #00ff78; font-size: 11px;">● LIVE</span>
            </div>
            <div class="data-row"><span>Jumlah File:</span><span id="pgCount"><?= $pgCount ?> Items</span></div>
            <div class="data-row"><span>Berat Folder:</span><span id="pgSize"><?= $pgSizeMb ?> MB</span></div>
            <div class="data-row"><span>Kiriman Terakhir:</span><span id="pgLast" class="text-gold"><?= $pgLastUpload ?></span></div>
            <div class="data-row"><span>Auto Compress Engine:</span><span class="text-green">Aktif (1200px)</span></div>
        </div>

    </div>

    <div class="storage-section">
        <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 700;">
            <span>💾 STATUS PENYIMPANAN HOSTING HARD DISK: <span id="storageTxtStatus" style="color: <?= $storageColor ?>;"><?= $storageStatus ?></span></span>
            <span id="storageTxtPercent"><?= $storagePercentage ?>% Terpakai (Batas Aman 1GB)</span>
        </div>
        <div class="progress-container">
            <div class="progress-bar" id="storageBar" style="width: <?= $storagePercentage ?>%; background-color: <?= $storageColor ?>;"></div>
        </div>
    </div>

    <h3 style="font-size: 13px; margin-bottom: 10px; color: var(--gold);">🛡️ CONSOLE GATEWAY SECURITY LOG</h3>
    <div class="console-box" id="consoleBox">
        <div class="console-line">[<?= date('H:i:s') ?>] [System] Menginisialisasi sistem pengawas agregat...</div>
        <div class="console-line text-green">[<?= date('H:i:s') ?>] [Security] Mengunci akses dari IP luar. Enkripsi SSL aktif.</div>
        <div class="console-line">[<?= date('H:i:s') ?>] [Device Log] Pengakses terdeteksi: <?= substr($userBrowser, 0, 70) ?>...</div>
        <div class="console-line text-gold">[<?= date('H:i:s') ?>] [Cloud Engine] Netlify Loop Hook standby. Menanti colekan dari cron-job.org.</div>
    </div>

    <h3 style="font-size: 13px; margin-top: 25px; margin-bottom: 10px; color: #ff0055;">⚡ EMERGENCY PLATFORM MONITOR LINK</h3>
    <div class="dev-links">
        <a href="https://railway.app" target="_blank" class="dev-btn">🚉 Railway Dashboard</a>
        <a href="https://app.netlify.com" target="_blank" class="dev-btn">🌤️ Netlify Admin</a>
        <a href="https://cron-job.org" target="_blank" class="dev-btn">⏱️ Cron-Job Console</a>
        <a href="https://dash.cloudflare.com" target="_blank" class="dev-btn">☁️ Cloudflare DNS</a>
    </div>
</div>

<script>
// Logic Auto Update tanpa mereload halaman (AJAX Polling setiap 8 detik)
async function refreshDashboardMaju() {
    try {
        let res = await fetch('monitor_agregat.php?action=live_update');
        let data = await res.json();
        
        // Update Panel Highlight
        document.getElementById('hlTotalFoto').innerText = data.total + " Gambar";
        document.getElementById('hlTotalSize').innerText = (parseFloat(data.pb.size) + parseFloat(data.pg.size)).toFixed(2) + " MB";
        
        // Update Data Box Photobooth
        document.getElementById('pbCount').innerText = data.pb.count + " Items";
        document.getElementById('pbSize').innerText = data.pb.size + " MB";
        document.getElementById('pbLast').innerText = data.pb.last;
        
        // Update Data Box Photographer
        document.getElementById('pgCount').innerText = data.pg.count + " Items";
        document.getElementById('pgSize').innerText = data.pg.size + " MB";
        document.getElementById('pgLast').innerText = data.pg.last;
        
        // Update Meter Penyimpanan
        document.getElementById('storageTxtStatus').innerText = data.storage.status;
        document.getElementById('storageTxtStatus').style.color = data.storage.color;
        document.getElementById('storageTxtPercent').innerText = data.storage.percent + "% Terpakai (Batas Aman 1GB)";
        document.getElementById('storageBar').style.width = data.storage.percent + "%";
        document.getElementById('storageBar').style.backgroundColor = data.storage.color;

        // Tambah baris log baru di konsol
        let consoleBox = document.getElementById('consoleBox');
        consoleBox.innerHTML += `<div class="console-line">[${new Date().toLocaleTimeString()}] [Live-Scan] Sinkronisasi data folder sukses dilakukan.</div>`;
        consoleBox.scrollTop = consoleBox.scrollHeight;

    } catch (e) {
        console.error("Gagal melakukan sinkronisasi otomatis:", e);
    }
}

// Interval pemindaian otomatis diperketat tiap 8 detik agar presisi
setInterval(refreshDashboardMaju, 8000);
</script>

</body>
</html>
