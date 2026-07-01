<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: maintenance_service.php
 * Description: Service File untuk Mengaktifkan/Nonaktifkan Mode Perbaikan & Update Website
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Token keamanan agar hanya kamu yang bisa membuka halaman kendali ini
$secret_token = "pasukan_dewa_upgrade";

// Konfigurasi file indikator status maintenance
$statusFile = "maintenance_status.json";

// Baca status saat ini
$currentStatus = ["is_maintenance" => false, "message" => "Sistem berjalan normal."];
if (file_exists($statusFile)) {
    $currentStatus = json_decode(file_get_contents($statusFile), true);
}

// Cek akses lewat token khusus URL
if (isset($_GET['token']) && $_GET['token'] === $secret_token) {
    $_SESSION['service_allowed'] = true;
}

// Jika tidak ada session izin service, tendang akses
if (!isset($_SESSION['service_allowed']) || $_SESSION['service_allowed'] !== true) {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Akses ditolak. Token service tidak valid."]);
    exit;
}

// Proses aksi jika tombol ditekan
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'enable') {
        $currentStatus['is_maintenance'] = true;
        $currentStatus['message'] = htmlspecialchars($_POST['maintenance_msg']);
        $msg = "🟢 Mode Perbaikan BERHASIL Diaktifkan!";
    } elseif ($_POST['action'] === 'disable') {
        $currentStatus['is_maintenance'] = false;
        $currentStatus['message'] = "Sistem berjalan normal.";
        $msg = "🔴 Mode Perbaikan BERHASIL Dimatikan (Website Online Kembali)!";
    }
    // Simpan status ke file json
    file_put_contents($statusFile, json_encode($currentStatus, JSON_PRETTY_PRINT));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Service Control Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Montserrat', sans-serif; background: #060409; color: #fff;
            display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px;
        }
        .panel-card {
            background: #110924; border: 2px solid #d4af37; border-radius: 20px;
            padding: 30px; width: 100%; max-width: 500px; text-align: center;
        }
        .status-badge {
            display: inline-block; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 900; margin-top: 10px;
        }
        .status-on { background: #ff0055; color: #fff; }
        .status-off { background: #00ff78; color: #000; }
        textarea {
            width: 100%; height: 80px; background: #06030d; border: 1px solid rgba(212,175,55,0.4);
            border-radius: 8px; color: #fff; padding: 10px; margin-top: 15px; font-family: inherit; font-size: 12px;
        }
        .btn {
            width: 100%; padding: 14px; border: none; border-radius: 8px; font-weight: 900;
            text-transform: uppercase; cursor: pointer; margin-top: 15px; font-size: 12px;
        }
        .btn-danger { background: linear-gradient(135deg, #ff0055, #a30036); color: #fff; }
        .btn-success { background: linear-gradient(135deg, #00ff78, #00a34c); color: #000; }
        .alert { padding: 12px; background: rgba(212,175,55,0.15); border: 1px solid #d4af37; color: #d4af37; font-size: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; }
    </style>
</head>
<body>

<div class="panel-card">
    <h2 style="color:#d4af37; font-size: 18px;">🛠️ WEBSITE SERVICE CENTER</h2>
    <p style="font-size: 11px; color: #a197b9; margin-top: 5px;">Sistem Kendali Upgrade & Update File</p>

    <div style="margin: 20px 0;">
        Status Website Saat Ini:<br>
        <?php if ($currentStatus['is_maintenance']): ?>
            <span class="status-badge status-on">🚧 SEDANG PERBAIKAN / UPGRADE</span>
        <?php else: ?>
            <span class="status-badge status-off">✅ LIVE ONLINE (NORMAL)</span>
        <?php endif; ?>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="alert"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">
        <?php if (!$currentStatus['is_maintenance']): ?>
            <input type="hidden" name="action" value="enable">
            <label style="font-size: 11px; color:#a197b9; text-align: left; display: block;">Pesan Pemberitahuan untuk Tamu:</label>
            <textarea name="maintenance_msg">Mohon maaf, sistem galeri sedang di-upgrade oleh tim developer untuk meningkatkan performa. Silakan muat ulang halaman beberapa saat lagi! 🙏</textarea>
            <button type="submit" class="btn btn-danger">Aktifkan Mode Maintenance</button>
        <?php else: ?>
            <input type="hidden" name="action" value="disable">
            <p style="font-size:12px; color:#a197b9; margin-bottom: 10px;">Pesan aktif: "<?= $currentStatus['message'] ?>"</p>
            <button type="submit" class="btn btn-success">Matikan Mode Maintenance (Go Live)</button>
        <?php endif; ?>
    </form>
</div>

</body>
</html>
