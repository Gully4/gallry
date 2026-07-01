<?php
// PAKSA PHP PAKAI WAKTU INDONESIA BARAT (WIB)
date_default_timezone_set('Asia/Jakarta');

// Nyalakan penanganan error agar tidak nge-blank jika ada masalah database
error_reporting(0); 

require_once 'config.php'; 

$data_file = 'chat.json';

// Tangkap input dari FORM HTML murni
$name       = trim($_POST['name'] ?? '');
$attendance = trim($_POST['attendance'] ?? '');
$message    = trim($_POST['message'] ?? '');

if ($name == '' || $message == '') {
    echo "Nama dan Ucapan tidak boleh kosong!";
    exit;
}

// ==========================================
// FITUR PELACAK TAMU (IP & DEVICE INFO)
// ==========================================
// Ambil IP Address Tamu
$ip_address = $_SERVER['REMOTE_ADDR'];
if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
} elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip_address = $_SERVER['HTTP_CLIENT_IP'];
}

// Ambil Info Browser / HP Tamu
$user_agent = $_SERVER['HTTP_USER_AGENT'];

// Sederhanakan info HP agar mudah dibaca di Telegram/Data
$device = "Unknown Device";
if (preg_match('/iphone/i', $user_agent)) { $device = "iPhone"; }
elseif (preg_match('/android/i', $user_agent)) { $device = "Android Phone"; }
elseif (preg_match('/windows/i', $user_agent)) { $device = "Windows PC / Laptop"; }
elseif (preg_match('/macintosh|mac os x/i', $user_agent)) { $device = "Macbook / Mac"; }
// ==========================================

// FORMAT DATA UNTUK JSON LOCAL
$newData = [
    'name' => htmlspecialchars($name),
    'attendance' => htmlspecialchars($attendance),
    'message' => htmlspecialchars($message),
    'time' => date('d M Y H:i'),
    'ip' => $ip_address,
    'device' => $device,
    'user_agent' => htmlspecialchars($user_agent)
];

if (!file_exists($data_file)) {
    file_put_contents($data_file, '[]');
}

$fp = fopen($data_file, 'c+');
if ($fp) {
    flock($fp, LOCK_EX);
    $size = filesize($data_file);
    $json = $size > 0 ? fread($fp, $size) : '[]';
    $data = json_decode($json, true);
    if (!is_array($data)) { $data = []; }

    $data[] = $newData;
    if (count($data) > 100) {
        $data = array_slice($data, -100);
    }
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    flock($fp, LOCK_UN);
    fclose($fp);
}

// SIMPAN KE DATABASE MYSQL (Dibuat silent agar jika DB hosting bermasalah, script TIDAK BERHENTI)
if (isset($conn) && $conn) {
    try {
        $stmt = $conn->prepare("INSERT INTO rsvp (nama, ucapan, ip, device) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $message, $ip_address, $device);
            $stmt->execute();
        }
    } catch (Exception $e) {
        try {
            $stmt = $conn->prepare("INSERT INTO rsvp (name, attendance, message, ip, device) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sssss", $name, $attendance, $message, $ip_address, $device);
                $stmt->execute();
            }
        } catch (Exception $err) {
            try {
                $stmt = $conn->prepare("INSERT INTO rsvp (nama, ucapan) VALUES (?, ?)");
                if ($stmt) {
                    $stmt->bind_param("ss", $name, $message);
                    $stmt->execute();
                }
            } catch (Exception $err2) {}
        }
    }
}

// ==========================================
// FIX: KIRIM NOTIFIKASI KE TELEGRAM (MENGGUNAKAN HTML PARSE MODE)
// ==========================================
$text = "💌 <b>RSVP BARU (PROJECT JADI ONE)</b>\n\n";
$text .= "👤 <b>Nama:</b> " . htmlspecialchars($name) . "\n";
$text .= "✅ <b>Kehadiran:</b> " . htmlspecialchars($attendance) . "\n";
$text .= "💬 <b>Ucapan:</b> " . htmlspecialchars($message) . "\n\n";
$text .= "=====================================\n";
$text .= "🌐 <b>IP Address:</b> <code>{$ip_address}</code>\n";
$text .= "📱 <b>Perangkat:</b> {$device}\n";
$text .= "🕒 <b>Waktu:</b> " . date('d M Y H:i') . " WIB";

// Pastikan variabel $BOT_TOKEN dan $CHAT_ID sudah didefinisikan dengan benar di config.php
$url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";

// Gunakan http_build_query agar payload terkirim sebagai form-urlencoded standar (sangat ramah hosting)
$post_fields = http_build_query([
    'chat_id' => $CHAT_ID,
    'text' => $text,
    'parse_mode' => 'HTML'
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Batasi timeout 10 detik agar user tidak kelamaan loading jika API macet

$result = curl_exec($ch);
curl_close($ch);

// REDIRECT KEMBALI KE HALAMAN UTAMA DENGAN STATUS BERHASIL
header("Location: index.html?status=success");
exit;
?>