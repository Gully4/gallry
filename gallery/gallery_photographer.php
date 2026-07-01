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
 * File: gallery_photographer.php
 * Description: Galeri Premium Eksklusif untuk Menampilkan Foto Hasil Jepretan Fotografer WO
 */

// Memaksa browser untuk selalu mengambil update foto terbaru (Anti-Cache Keras)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Set zona waktu agar sinkron dengan waktu upload Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

// Set lokasi folder foto fotografer
$photoDir = 'uploads_photographer/';

// Buat folder otomatis jika belum ada di server
if (!file_exists($photoDir)) {
    mkdir($photoDir, 0755, true);
}

// Ambil semua file gambar (.jpg, .jpeg, .png) dari folder fotografer
$allowedExtensions = '*.{jpg,jpeg,png,JPG,JPEG,PNG}';
$photos = glob($photoDir . $allowedExtensions, GLOB_BRACE);

// Urutkan berdasarkan foto yang paling baru diunggah (Terbaru di paling atas)
if ($photos && is_array($photos)) {
    usort($photos, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });
} else {
    $photos = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WO Photographer Gallery — Ilham & Tarisa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --luxury-dark: #060409;
            --god-gold: #d4af37;
            --soft-gold: #f3e7c4;
            --card-purple: #110924;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--luxury-dark);
            background-image: 
                radial-gradient(circle at 50% 20%, #1a0f30 0%, #030205 100%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Cg fill='%23d4af37' fill-opacity='0.03'%3E%3Cpath d='M30 0l30 30-30 30L0 30z'/%3E%3C/g%3E%3C/svg%3E");
            color: #f5f5f5;
            min-height: 100vh;
            padding-bottom: 50px;
        }

        header {
            text-align: center;
            padding: 40px 20px;
            background: rgba(3, 2, 5, 0.85);
            border-bottom: 2px solid #3a2a0d;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
        }

        .main-title {
            font-family: 'Cinzel Decorative', serif;
            background: linear-gradient(135deg, #fff 10%, var(--god-gold) 60%, var(--soft-gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .sub-title {
            font-size: 11px;
            color: #a197b9;
            margin-top: 8px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .gallery-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Responsive Grid Masonry Layout */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .photo-card {
            background: linear-gradient(145deg, #1f1435, #0a0514);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.6);
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), border-color 0.3s;
            cursor: pointer;
        }

        .photo-card:hover {
            transform: translateY(-8px);
            border-color: var(--god-gold);
            box-shadow: 0 20px 40px rgba(212,175,55,0.15);
        }

        .image-wrapper {
            width: 100%;
            aspect-ratio: 3 / 2; /* Format landscape cinematic fotografer */
            border-radius: 10px;
            overflow: hidden;
            background-color: #000;
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .photo-card:hover .image-wrapper img {
            transform: scale(1.08);
        }

        .photo-info {
            margin-top: 12px;
            padding: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .capture-time {
            font-size: 11px;
            color: #bcaedc;
            font-weight: 600;
        }

        .badge-wo {
            font-size: 9px;
            background: linear-gradient(135deg, var(--god-gold), #aa8416);
            color: #000;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Lightbox untuk Zoom Gambar */
        .lightbox {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(3, 2, 5, 0.95);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(8px);
        }

        .lightbox img {
            max-width: 90%;
            max-height: 85%;
            border-radius: 8px;
            box-shadow: 0 0 30px rgba(0,0,0,0.8);
            border: 2px solid rgba(212,175,55,0.5);
        }

        .close-lightbox {
            position: absolute;
            top: 20px; right: 30px;
            color: #fff; font-size: 35px; font-weight: bold;
            cursor: pointer;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: #8e82b5;
            font-size: 14px;
            border: 2px dashed rgba(212,175,55,0.15);
            border-radius: 16px;
        }
    </style>
</head>
<body>

    <header>
        <h1 class="main-title">📸 WO Photographer Live Stream</h1>
        <div class="sub-title">Dokumentasi Eksklusif Lensa Fotografer — Ilham & Tarisa</div>
    </header>

    <div class="gallery-container">
        <div class="gallery-grid">
            <?php if (empty($photos)): ?>
                <div class="empty-state">
                    🎥 Belum ada foto yang diunggah oleh fotografer WO.<br>
                    <span style="font-size: 11px; color: #5a4b7c; display:block; margin-top: 10px;">Silakan masukkan file foto ke folder 'uploads_photographer/'</span>
                </div>
            <?php else: ?>
                <?php foreach ($photos as $photo): ?>
                    <?php 
                        $time = date("H:i", filemtime($photo)); 
                        $webPath = htmlspecialchars($photo);
                    ?>
                    <div class="photo-card" onclick="openLightbox('<?= $webPath ?>')">
                        <div class="image-wrapper">
                            <img src="<?= $webPath ?>" alt="Foto WO" loading="lazy">
                        </div>
                        <div class="photo-info">
                            <span class="capture-time">⏱️ Diambil Jam <?= $time ?> WIB</span>
                            <span class="badge-wo">PRO SHOT</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="lightbox" id="photoLightbox" onclick="closeLightbox()">
        <span class="close-lightbox">&times;</span>
        <img id="lightboxImg" src="" alt="Zoom Foto">
    </div>

    <script>
        function openLightbox(src) {
            document.getElementById('lightboxImg').src = src;
            document.getElementById('photoLightbox').style.display = 'flex';
        }

        function closeLightbox() {
            document.getElementById('photoLightbox').style.display = 'none';
        }

        // Auto Refresh halaman tiap 30 detik agar foto baru fotografer langsung muncul di layar utama
        setInterval(() => {
            window.location.reload();
        }, 30000);
    </script>
</body>
</html>
