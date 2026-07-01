<?php
// ==========================================
// AUTO-GENERATOR SOURCE CODE UNDANGAN UTAN
// ==========================================

$files = [
    // 1. FILE INDEX.HTML
    'index.html' => '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Invitation - Ilham & Tarisa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Great+Vibes&display=swap" rel="stylesheet">
</head>
<body class="lock-scroll">

<div id="loader">
    <div class="loader-text">Wedding Invitation</div>
</div>

<div class="canvas-bg">
    <video autoplay muted loop playsinline>
        <source src="bg-video.mp4" type="video/mp4">
    </video>
    <div class="canvas-overlay"></div>
</div>

<div class="particles"></div>

<audio id="music" loop>
    <source src="music.mp3" type="audio/mp3">
</audio>

<section class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <img src="assets/bride.jpg" class="hero-photo" alt="Foto Pengantin">
        <p class="small">The Wedding Of</p>
        <h1>Ilham & Tarisa</h1>
        <p class="date">Minggu, 27 Desember 2026</p>
        <div class="guest-box">
            <span>Kepada Yth:</span>
            <h3 id="guestName">Tamu Undangan</h3>
        </div>
        <button id="openInvitation">Buka Undangan</button>
    </div>
</section>

<section class="quote">
    <div class="container">
        <h2>بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</h2>
        <p>Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan pasangan untukmu.</p>
    </div>
</section>

<section class="couple">
    <div class="container">
        <div class="card">
            <img src="assets/groom.jpg" alt="Mempelai Pria">
            <h2>MUHAMMAD ILHAM AGUS DWI CAHYONO</h2>
            <p>Anak Ke 2 Dari 2 Bersaudara</p>
            <a href="https://www.instagram.com/muh.ham028?igsh=cTNvN3VxY3B5M2o2" target="_blank">Instagram</a>
        </div>
        <div class="and">&</div>
        <div class="card">
            <img src="assets/bride.jpg" alt="Mempelai Wanita">
            <h2>TARISA NUR SALSABILAH</h2>
            <p>Anak Pertama Dari 2 Bersaudara</p>
            <a href="https://www.instagram.com/aasaftar_?igsh=YnhuODdsMWQ0YTlx" target="_blank">Instagram</a>
        </div>
    </div>
</section>

<section class="countdown">
    <h2>Menuju Hari Bahagia</h2>
    <div id="timer">
        <div><span id="days">0</span><small>Hari</small></div>
        <div><span id="hours">0</span><small>Jam</small></div>
        <div><span id="minutes">0</span><small>Menit</small></div>
        <div><span id="seconds">0</span><small>Detik</small></div>
    </div>
</section>

<section class="event">
    <div class="container">
        <div class="event-box">
            <h2>Akad Nikah</h2>
            <p>Minggu, 27 Desember 2026</p>
            <p>Pukul 10.00 WIB</p>
            <p>Bertempat di Kediaman Mempelai Wanita</p>
            <a href="https://maps.google.com" target="_blank" class="maps-link">Google Maps</a>
        </div>
        <div class="event-box">
            <h2>Resepsi</h2>
            <p>Minggu, 27 Desember 2026</p>
            <p>Pukul 19.00 WIB</p>
            <p>Bertempat di Kediaman Mempelai Pria</p>
            <a href="https://maps.google.com" target="_blank" class="maps-link">Google Maps</a>
        </div>
    </div>
</section>

<section class="gallery">
    <h2>Galeri</h2>
    <div class="gallery-grid">
        <img src="assets/gallery1.jpg" alt="Galeri 1">
        <img src="assets/gallery2.jpg" alt="Galeri 2">
    </div>
</section>

<section class="rsvp">
    <h2>Konfirmasi Kehadiran & Ucapan</h2>
    <form action="save_rsvp.php" method="POST">
        <input type="text" name="name" placeholder="Nama Anda" required>
        <select name="attendance" required>
            <option value="" disabled selected>Pilih Kehadiran</option>
            <option value="Hadir">Hadir</option>
            <option value="Tidak Hadir">Tidak Hadir</option>
        </select>
        <textarea name="message" placeholder="Tulis ucapan selamat & doa restu Anda..." required></textarea>
        <button type="submit">Kirim Konfirmasi</button>
    </form>
    <div id="rsvpResult"></div>
</section>

<section class="gift">
    <div class="gift-box">
        <h2>Amplop Digital</h2>
        <p style="font-size:1.3rem; font-weight:bold; margin:10px 0; color:#f14e95 !important;">BCA - 123456789</p>
        <button id="btnCopyRek">Salin Nomor</button>
    </div>
</section>

<section class="livechat">
    <h2>Ucapan & Doa Dari Tamu</h2>
    <div id="chatBox"></div>
</section>

<footer>
    <p>Terimakasih atas kunjungan dan doa restunya</p>
    <h3>Muhammad Ilham Agus Dwi Cahyono & Tarisa Nur Salsabilah</h3>
</footer>

<div class="music-player">
    <button id="musicToggle">♫</button>
</div>

<script src="script.js" defer></script>
<script>
const params = new URLSearchParams(window.location.search);
const guest = params.get(\'to\');
if(guest){ document.getElementById(\'guestName\').innerText = guest; }
if(params.get(\'status\') === \'success\'){
    document.getElementById(\'rsvpResult\').innerHTML = `<span style="color:#2ecc71; font-weight:bold; display:block; margin-top:15px; font-size:1.1rem;">❤️ Ucapan & Konfirmasi sukses terkirim!</span>`;
    setTimeout(() => { document.querySelector(\'.rsvp\').scrollIntoView({ behavior: \'smooth\' }); }, 500);
}
</script>
</body>
</html>',

    // 2. FILE STYLE.CSS
    'style.css' => '* { margin:0; padding:0; box-sizing:border-box; }
body { background:#0f0f0f; color:#ffffff !important; font-family:\'Arial\', sans-serif; overflow-x:hidden; }
.lock-scroll { overflow:hidden !important; height:100vh !important; }
section { padding:60px 20px; position:relative; z-index:10; background:transparent !important; text-align:center; }
.canvas-bg { position:fixed !important; top:0; left:0; width:100vw; height:100vh; z-index:-2 !important; overflow:hidden; }
.canvas-bg video { width:100%; height:100%; object-fit:cover; }
.canvas-overlay { position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5) !important; z-index:-1 !important; }
.hero { min-height:100vh; display:flex !important; justify-content:center !important; align-items:center !important; position:relative; background:transparent !important; z-index:5; }
.hero-content { z-index:20; }
.hero-photo { width:180px; height:180px; border-radius:50%; object-fit:cover; margin-bottom:20px; border:3px solid rgba(255,255,255,0.4); }
.hero h1 { font-family:\'Great Vibes\', cursive; font-size:3.5rem; color:#f14e95; margin:10px 0; text-shadow:2px 2px 4px rgba(0,0,0,0.6); }
.guest-box { background:rgba(0,0,0,0.4); backdrop-filter:blur(4px); padding:15px; border-radius:12px; margin:20px 0; border:1px solid rgba(255,255,255,0.1); }
section h2 { color:#f14e95 !important; font-family:\'Cormorant Garamond\', serif; font-size:2.2rem; margin-bottom:25px; font-weight:bold; text-shadow:1px 1px 3px rgba(0,0,0,0.5); }
section p, section span, section small { color:#ffffff !important; text-shadow:1px 1px 2px rgba(0,0,0,0.6); }
.container { width:100%; max-width:600px; margin:0 auto; }
.card, .event-box, .gift-box { background:rgba(255,255,255,0.07) !important; backdrop-filter:blur(10px); -webkit-backdrop-filter:blur(10px); padding:30px 20px; border-radius:20px; margin-bottom:20px; border:1px solid rgba(255,255,255,0.15); box-shadow:0 8px 32px 0 rgba(0,0,0,0.3); }
.card img { width:120px; height:120px; border-radius:50%; object-fit:cover; margin-bottom:15px; border:2px solid #f14e95; }
.card h2 { font-size:1.2rem; color:#ffffff !important; }
.card a, .maps-link { display:inline-block; margin-top:10px; color:#f14e95 !important; text-decoration:none; font-weight:bold; }
.and { font-family:\'Great Vibes\', cursive; font-size:3rem; margin:15px 0; color:#f14e95; text-shadow:2px 2px 4px rgba(0,0,0,0.5); }
#timer { display:flex; justify-content:center; gap:15px; margin-top:20px; }
#timer div { background:rgba(255,255,255,0.07); backdrop-filter:blur(8px); padding:15px; border-radius:12px; min-width:75px; border:1px solid rgba(255,255,255,0.1); }
#timer span { display:block; font-size:1.8rem; font-weight:bold; color:#f14e95 !important; }
form { max-width:500px; margin:0 auto; text-align:left; }
input, textarea, select { width:100%; padding:14px; border:1px solid rgba(255,255,255,0.15); border-radius:12px; margin-bottom:15px; background:rgba(0,0,0,0.4) !important; color:#ffffff !important; }
button { background:#f14e95 !important; color:white !important; border:none; padding:12px 30px; border-radius:30px; cursor:pointer; font-weight:bold; display:inline-block; width:100%; font-size:1rem; box-shadow:0 4px 15px rgba(241,78,149,0.4); }
#chatBox { max-width:500px; margin:0 auto; max-height:400px; overflow-y:auto; }
.chat-item { background:rgba(255,255,255,0.07); backdrop-filter:blur(8px); padding:15px; border-radius:15px; margin-bottom:12px; text-align:left; border-left:4px solid #f14e95; }
.gallery-grid { display:grid; grid-template-columns:repeat(2, 1fr); gap:10px; max-width:500px; margin:20px auto; }
.gallery-grid img { width:100%; height:140px; object-fit:cover; border-radius:12px; }
#loader { position:fixed; inset:0; background:#000000; display:flex; justify-content:center; align-items:center; z-index:99999; transition:0.5s ease; }
.loader-text { color:white; font-size:1.6rem; letter-spacing:3px; }
footer { padding:50px 20px; background:rgba(0,0,0,0.6); backdrop-filter:blur(5px); border-top:1px solid rgba(255,255,255,0.1); }
.music-player { position:fixed; bottom:20px; right:20px; z-index:9999; }',

    // 3. FILE SCRIPT.JS
    'script.js' => 'const loader = document.getElementById(\'loader\');
const music = document.getElementById(\'music\');
const openBtn = document.getElementById(\'openInvitation\');
const chatBox = document.getElementById(\ 'chatBox\');
const musicToggle = document.getElementById(\'musicToggle\');
const btnCopy = document.getElementById(\'btnCopyRek\');

window.addEventListener(\'load\', () => {
    setTimeout(() => { if (loader) { loader.style.opacity = \'0\'; setTimeout(() => { loader.remove(); }, 500); } }, 500);
});

if (openBtn) {
    openBtn.addEventListener(\'click\', function() {
        document.body.classList.remove(\'lock-scroll\');
        if (music) { music.play().catch(function(e) { console.log(e); }); }
        window.scrollTo({ top: window.innerHeight, behavior: \'smooth\' });
    });
}

const targetDate = new Date(\'2026-12-27T10:00:00\').getTime();
function updateCountdown() {
    const now = Date.now(); const distance = targetDate - now; if (distance < 0) return;
    const daysElem = document.getElementById(\'days\'); const hoursElem = document.getElementById(\'hours\');
    const minsElem = document.getElementById(\'minutes\'); const secsElem = document.getElementById(\'seconds\');
    if (daysElem) daysElem.textContent = Math.floor(distance / (1000 * 60 * 60 * 24));
    if (hoursElem) hoursElem.textContent = Math.floor((distance / (1000 * 60 * 60)) % 24);
    if (minsElem) minsElem.textContent = Math.floor((distance / (1000 * 60)) % 60);
    if (secsElem) secsElem.textContent = Math.floor((distance / 1000) % 60);
}
setInterval(updateCountdown, 1000); updateCountdown();

async function loadChats() {
    if (!chatBox) return;
    try {
        const res = await fetch(\'get_rsvp.php\'); if (!res.ok) return;
        const data = await res.json(); chatBox.innerHTML = \'\';
        if (!data || data.length === 0) { chatBox.innerHTML = \'<p style="opacity:0.5;">Belum ada ucapan.</p>\'; return; }
        data.forEach(item => {
            chatBox.innerHTML += `<div class="chat-item"><h3>\${item.name}</h3><small>Kehadiran: \${item.attendance}</small><p>\${item.message}</p></div>`;
        });
    } catch (err) { console.log(err); }
}
loadChats();

musicToggle?.addEventListener(\'click\', () => {
    if (music) { if (music.paused) { music.play(); musicToggle.innerText = \'♫\'; } else { music.pause(); musicToggle.innerText = \'⏸\'; } }
});
btnCopy?.addEventListener(\'click\', () => { navigator.clipboard.writeText(\'123456789\'); alert(\'Nomor Rekening BCA Berhasil Disalin!\'); });',

    // 4. FILE CONFIG.PHP
    'config.php' => '<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$DB_HOST = "sql108.host.adellya.my.id";
$DB_USER = "llya_42031378";
$DB_PASS = "akuanakbaik";
$DB_NAME = "llya_42031378_rsvp"; 
$BOT_TOKEN = "8992003147:AAHDcE8mTItn5LKnuL4eY3_-aNJXpDzv4kQ";
$CHAT_ID = "-1003466814622";
try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    header(\'Content-Type: application/json\');
    echo json_encode([\'success\' => false, \'message\' => \'Database Gagal: \' . $e->getMessage()]);
    exit;
}
?>',

    // 5. FILE SAVE_RSVP.PHP
    'save_rsvp.php' => '<?php
require_once \'config.php\';
$data_file = \'chat.json\';
$name = trim($_POST[\'name\'] ?? \'\');
$attendance = trim($_POST[\'attendance\'] ?? \'\');
$message = trim($_POST[\'message\'] ?? \'\');
if ($name == \'\' || $message == \'\') { echo "Nama dan ucapan wajib diisi!"; exit; }

$newData = [\'name\' => htmlspecialchars($name), \'attendance\' => htmlspecialchars($attendance), \'message\' => htmlspecialchars($message), \'time\' => date(\'d M Y H:i\')];
if (!file_exists($data_file)) { file_put_contents($data_file, \'[]\'); }
$fp = fopen($data_file, \'c+\'); flock($fp, LOCK_EX); $size = filesize($data_file);
$json = $size > 0 ? fread($fp, $size) : \'[]\'; $data = json_decode($json, true); if (!is_array($data)) { $data = []; }
$data[] = $newData; if (count($data) > 100) { $data = array_slice($data, -100); }
ftruncate($fp, 0); rewind($fp); fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); flock($fp, LOCK_UN); fclose($fp);

try {
    $stmt = $conn->prepare("INSERT INTO rsvp (nama, ucapan) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $message); $stmt->execute();
} catch (Exception $e) {
    try {
        $stmt = $conn->prepare("INSERT INTO rsvp (name, attendance, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $attendance, $message); $stmt->execute();
    } catch (Exception $err) {}
}

$text = "💌 RSVP BARU ONE\n\n👤 Nama: {$name}\n✅ Kehadiran: {$attendance}\n💬 Ucapan: {$message}";
$url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
$post = [\'chat_id\' => $CHAT_ID, \'text\' => $text];
$ch = curl_init(); curl_setopt($ch, CURLOPT_URL, $url); curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, $post); curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); curl_exec($ch); curl_close($ch);

header("Location: index.html?status=success");
exit;
?>',

    // 6. FILE GET_RSVP.PHP
    'get_rsvp.php' => '<?php
header(\'Content-Type: application/json\');
$file = \'chat.json\';
if (!file_exists($file)) { echo json_encode([]); exit; }
$json = file_get_contents($file);
$data = json_decode($json, true);
if (!is_array($data)) { $data = []; }
echo json_encode(array_slice(array_reverse($data), 0, 20));
?>',

    // 7. FILE CHAT.JSON
    'chat.json' => '[]'
];

echo "<h2>🔧 Memulai Pembuatan File Undangan Otomatis...</h2>";
foreach ($files as $name => $content) {
    if (file_put_contents($name, $content) !== false) {
        echo "✅ File <b>{$name}</b> berhasil dibuat!<br>";
    } else {
        echo "❌ Gagal membuat file {$name}<br>";
    }
}

echo "<h3>🎉 SELESAI! Semua file berhasil diperbarui & disatukan tanpa copas!</h3>";
echo "<p>Silakan hapus file <b>install_all.php</b> ini demi keamanan website lo.</p>";
?>
