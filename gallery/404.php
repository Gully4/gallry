<?php
header("HTTP/1.0 404 Not Found");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan — Ilham & Tarisa</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #060409;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            text-align: center;
        }
        .error-box {
            background: #110924;
            border: 2px solid rgba(212,175,55,0.3);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.7);
            max-width: 400px;
        }
        h1 { font-size: 64px; color: #d4af37; margin: 0; font-weight: 900; }
        p { color: #a197b9; font-size: 14px; margin: 15px 0 25px 0; }
        .btn-back {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #ff0055, #6a00ff);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<div class="error-box">
    <h1>404</h1>
    <h3 style="color: #d4af37;">ALUR GAIB TERPUTUS</h3>
    <p>Halaman yang kamu cari tidak ada atau jalurnya salah, bro. Silakan kembali ke menu utama.</p>
    <a href="login.php" class="btn-back">Kembali ke Login</a>
</div>

</body>
</html>
