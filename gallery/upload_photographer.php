<?php
// CEK APAKAH WEBSITE SEDANG DI-UPGRADE/MAINTENANCE
$statusFile = "maintenance_status.json";
if (file_exists($statusFile)) {
    $statusData = json_decode(file_get_contents($statusFile), true);
    // Jika sedang maintenance DAN yang mengakses bukan kamu (bukan admin yang sedang service)
    if (isset($statusData['is_maintenance']) && $statusData['is_maintenance'] === true && !isset($_SESSION['service_allowed'])) {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8"><title>Sistem Sedang Di-upgrade</title>
            <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
            <style>
                body { font-family: 'Montserrat', sans-serif; background: #060409; color: #fff; text-align: center; padding-top: 15vh; }
                .box { max-width: 500px; margin: 0 auto; background: #110924; padding: 40px; border-radius: 16px; border: 1px solid #d4af37; }
                h2 { color: #d4af37; margin-bottom: 15px; }
                p { color: #a197b9; font-size: 14px; line-height: 1.6; }
            </style>
        </head>
        <body>
            <div class="box">
                <h2>🛠️ SYSTEM UPGRADE IN PROGRESS</h2>
                <p><?= $statusData['message'] ?></p>
            </div>
        </body>
        </html>
        <?php
        exit; // Hentikan script agar kode di bawahnya tidak dieksekusi tamu
    }
} 
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: upload_photographer.php (Versi Super Fleksibel Anti Pusing)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔑 FITUR BYPASS: Jika fotografer buka lewat link khusus (contoh: upload_photographer.php?token=pasukan_dewa)
// Maka mereka otomatis dianggap LOGIN tanpa perlu ketik password!
if (isset($_GET['token']) && $_GET['token'] === 'pasukan_dewa') {
    $_SESSION['admin_logged_in'] = true;
}

// Cek keamanan, jika belum login dan tidak bawa token bypass, tendang ke login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$targetDir = "uploads_photographer/";
$message = "";
$status = "";

if (!file_exists($targetDir)) {
    mkdir($targetDir, 0755, true);
}

// HANDLE AJAX UPLOAD (Biar proses upload berjalan di latar belakang tanpa reload halaman)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    header('Content-Type: application/json');
    
    $fileName = $_FILES['file']['name'];
    $fileTmp  = $_FILES['file']['tmp_name'];
    $fileType = $_FILES['file']['type'];
    
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
    if (!in_array($fileType, $allowedTypes)) {
        echo json_encode(["status" => "error", "message" => "Format harus JPG/PNG"]);
        exit;
    }
    
    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $newFileName = "PRO_" . time() . "_" . rand(100, 999) . "." . $ext;
    
    if (move_uploaded_file($fileTmp, $targetDir . $newFileName)) {
        echo json_encode(["status" => "success", "message" => "Foto berhasil masuk layar TV!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal upload ke server."]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Upload Kilat — Ilham & Tarisa</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --dark: #060409; --gold: #d4af37; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--dark);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: #110924;
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 20px;
            padding: 30px;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        .upload-area {
            border: 3px dashed var(--gold);
            padding: 40px 20px;
            border-radius: 12px;
            background: rgba(0,0,0,0.4);
            cursor: pointer;
            margin-top: 20px;
        }
        .upload-area h3 { font-size: 14px; color: var(--gold); }
        #fileInput { display: none; }
        .progress-container { margin-top: 20px; display: none; text-align: left; }
        .progress-bar { width: 0%; height: 10px; background: #00ff78; border-radius: 5px; transition: width 0.1s; }
        .status-log { font-size: 11px; margin-top: 5px; color: #a197b9; max-height: 100px; overflow-y: auto; text-align: left; }
    </style>
</head>
<body>

<div class="container">
    <h2>📸 SINKRONISASI LENSA WO</h2>
    <p style="font-size:11px; color:#a197b9;">Sekali jepret, langsung tayang di proyektor</p>

    <div class="upload-area" onclick="document.getElementById('fileInput').click()">
        <h3>👉 TEKAN DI SINI UNTUK PILIH FOTO 👈</h3>
        <p style="font-size:10px; color:#8e82b5; margin-top:5px;">Bisa pilih banyak foto sekaligus langsung dari galeri HP</p>
        <input type="file" id="fileInput" multiple accept="image/*">
    </div>

    <div class="progress-container" id="progressBox">
        <div style="font-size:11px; margin-bottom:5px;">Memproses kiriman foto...</div>
        <div style="width:100%; background:#22183d; border-radius:5px;"><div class="progress-bar" id="pBar"></div></div>
    </div>

    <div class="status-log" id="statusLog"></div>
</div>

<script>
const fileInput = document.getElementById('fileInput');
const statusLog = document.getElementById('statusLog');
const progressBox = document.getElementById('progressBox');
const pBar = document.getElementById('pBar');

fileInput.addEventListener('change', async (e) => {
    const files = e.target.files;
    if (files.length === 0) return;

    progressBox.style.display = 'block';
    statusLog.innerHTML = '⚡ Memulai pengiriman antrean foto...<br>';

    for (let i = 0; i < files.length; i++) {
        const formData = new FormData();
        formData.append('file', files[i]);

        // Hitung progress bar
        let percent = round((i / files.length) * 100);
        pBar.style.width = percent + '%';

        try {
            statusLog.innerHTML += `⏳ Mengirim [${files[i].name}]...<br>`;
            let response = await fetch('upload_photographer.php', {
                method: 'POST',
                body: formData
            });
            let result = await response.json();
            
            if(result.status === 'success') {
                statusLog.innerHTML += `<span style="color:#00ff78;">✅ ${files[i].name} BERHASIL TAYANG!</span><br>`;
            } else {
                statusLog.innerHTML += `<span style="color:#ff0055;">❌ ${files[i].name} GAGAL: ${result.message}</span><br>`;
            }
        } catch (err) {
            statusLog.innerHTML += `<span style="color:#ff0055;">❌ Gangguan jaringan pada file ${files[i].name}</span><br>`;
        }
        
        // Scroll log otomatis ke bawah
        statusLog.scrollTop = statusLog.scrollHeight;
    }

    pBar.style.width = '100%';
    statusLog.innerHTML += '🏁 Semua antrean selesai diproses!';
    fileInput.value = ''; // Reset input
});

function round(value) { return Math.round(value); }
</script>

</body>
</html>
