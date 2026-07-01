<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>High-Speed Local Watcher Engine</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Montserrat', sans-serif;
            background: #060409; color: #fff;
            display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px;
        }
        .box {
            border: 3px dashed #d4af37; padding: 40px 20px; border-radius: 20px;
            background: #110924; text-align: center; max-width: 500px; width: 100%;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        }
        .drop-zone {
            margin-top: 20px; padding: 40px 10px; border: 2px dashed rgba(212,175,55,0.4);
            border-radius: 12px; background: rgba(0,0,0,0.3); cursor: pointer;
        }
        .drop-zone:hover { border-color: #d4af37; }
        .status { 
            margin-top: 20px; font-size: 11px; color: #a197b9; text-align: left; 
            max-height: 200px; overflow-y: auto; background: #06030d; padding: 10px; border-radius: 8px;
        }
        .progress-bar { width: 0%; height: 6px; background: #00ff78; border-radius: 3px; transition: width 0.2s; }
    </style>
</head>
<body>

<div class="box">
    <h2 style="color: #d4af37; font-size: 18px;">⚡ LIVE STEAM TRANSMITTER</h2>
    <p style="font-size: 11px; margin-top: 5px; color: #8e82b5;">Kompresi Otomatis Sisi Klien — Anti Gangguan Jaringan</p>
    
    <div class="drop-zone" onclick="document.getElementById('filePicker').click()">
        <span style="font-weight:900; font-size:13px; color:#d4af37;">👉 DRAG & DROP / KLIK DI SINI 👈</span>
        <p style="font-size:10px; color:#786b99; margin-top:5px;">Pilih semua foto sekaligus dari folder kamera</p>
        <input type="file" id="filePicker" multiple accept="image/*" style="display:none;">
    </div>

    <div style="width:100%; background:#22183d; border-radius:3px; margin-top:20px;">
        <div class="progress-bar" id="pBar"></div>
    </div>

    <div class="status" id="logBox">🤖 Sistem Siap Meluncurkan Aliran Foto...<br></div>
</div>

<script>
const filePicker = document.getElementById('filePicker');
const logBox = document.getElementById('logBox');
const pBar = document.getElementById('pBar');

filePicker.addEventListener('change', async (e) => {
    const files = e.target.files;
    if (files.length === 0) return;

    logBox.innerHTML = `🏁 Mendeteksi antrean [${files.length}] file foto...<br>`;

    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        
        // Update progress bar per file
        pBar.style.width = Math.round((i / files.length) * 100) + '%';
        
        logBox.innerHTML += `⏳ Memproses & Kompres [${file.name}]...<br>`;
        logBox.scrollTop = logBox.scrollHeight;

        try {
            // 🔥 LANGKAH SAKTI: Kompres file gambar raksasa langsung di browser sebelum dikirim
            const compressedBlob = await compressImage(file, 1200, 0.75);
            
            await uploadKeServer(compressedBlob, file.name);
        } catch (err) {
            logBox.innerHTML += `<span style="color:#ff0055;">❌ Gagal kompres file ${file.name}</span><br>`;
        }
    }
    pBar.style.width = '100%';
    logBox.innerHTML += `✨ Semua antrean selesai diproses!`;
});

// Fungsi kompresi gambar ultra cepat menggunakan canvas browser
function compressImage(file, maxWidth, quality) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = event => {
            const img = new Image();
            img.src = event.target.result;
            img.onload = () => {
                const canvas = document.createElement('canvas');
                let width = img.width;
                let height = img.height;

                if (width > maxWidth) {
                    height = Math.round((height * maxWidth) / width);
                    width = maxWidth;
                }

                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);

                canvas.toBlob(blob => { resolve(blob); }, 'image/jpeg', quality);
            };
        };
        reader.onerror = error => reject(error);
    });
}

async function uploadKeServer(blobFile, originalName) {
    const formData = new FormData();
    // Kirim blob hasil kompresi dengan nama file asli agar terbaca oleh $_FILES['photo']
    formData.append('photo', blobFile, originalName);

    try {
        let response = await fetch('api_auto_receiver.php', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer pasukan_dewa_speed_ultra'
            },
            body: formData
        });
        
        let resData = await response.json();
        if (resData.status === 'success') {
            logBox.innerHTML += `<span style="color:#00ff78;">⚡ TERKIRIM! -> Muncul di Proyektor</span><br>`;
        } else {
            logBox.innerHTML += `<span style="color:#ff0055;">❌ Server Reject: ${resData.message}</span><br>`;
        }
    } catch (err) {
        logBox.innerHTML += `<span style="color:#ff0055;">❌ Timeout / Jaringan Terputus</span><br>`;
    }
    logBox.scrollTop = logBox.scrollHeight;
}
</script>
</body>
</html>
