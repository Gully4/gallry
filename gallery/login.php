<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: login.php
 * Description: Secure Session Login Panel untuk Admin / Panitia Wedding
 */

session_start();

// Jika sudah login, langsung lempar ke halaman sinkronisasi/admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: sync_gallery.php");
    exit;
}

$error_message = "";
$config_password = "wedding2026"; // 🔑 Ganti password admin di sini!

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($input_password === $config_password) {
        // Set data session dewa admin
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        header("Location: sync_gallery.php");
        exit;
    } else {
        $error_message = "Password Salah! Akses Ditolak.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Ilham & Tarisa</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #060409;
            background-image: radial-gradient(circle at 50% 20%, #1a0f30 0%, #030205 100%);
            color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-card {
            background: linear-gradient(145deg, #1f1435, #0a0514);
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 20px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.8);
            text-align: center;
        }
        h2 {
            font-size: 20px;
            font-weight: 900;
            background: linear-gradient(135deg, #fff, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }
        p { color: #a197b9; font-size: 11px; margin-bottom: 24px; text-transform: uppercase; }
        .form-group { text-align: left; margin-bottom: 20px; }
        label { display: block; font-size: 11px; color: #bcaedc; font-weight: 700; margin-bottom: 6px; }
        input[type="password"] {
            width: 100%;
            padding: 14px;
            background: #06030d;
            border: 1px solid #3c2a63;
            border-radius: 10px;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 3px;
        }
        input[type="password"]:focus { outline: none; border-color: #d4af37; }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #ff0055, #6a00ff);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(255,0,85,0.3);
        }
        .btn-submit:hover { opacity: 0.9; }
        .error-alert {
            background: rgba(255, 0, 85, 0.15);
            border: 1px solid #ff0055;
            color: #ff4d94;
            padding: 10px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>🔑 SECURITY CORE ENTRY</h2>
    <p>Photobooth Panel Ilham & Tarisa</p>

    <?php if (!empty($error_message)): ?>
        <div class="error-alert"><?= $error_message; ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="password">PASSWORD PASUKAN DEWA</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="off">
        </div>
        <button type="submit" class="btn-submit">Buka Akses Kontrol</button>
    </form>
</div>

</body>
</html>
