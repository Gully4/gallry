<?php
/**
 * ARCHITECTURE GRADE: SOLID STANDARD
 * Real-time State Sync, Database Writing & Telegram Channel Notify
 * File: simpan.php
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// =========================================================================
// CONFIG BOT TELEGRAM (KUNCI VARIABEL YANG BENAR)
// =========================================================================
define('TELEGRAM_TOKEN', '8992003147:AAHDcE8mTItn5LKnuL4eY3_-aNJXpDzv4kQ'); 
define('TELEGRAM_CHAT_ID', '-1003466814622');          

// 1. Ambil Stream Input secara aman
$rawInput = file_get_contents('php://input');
$payload = json_decode($rawInput, true);

// VALIDASI VARIABEL: Disamakan persis dengan data JSON dari index.html
if (!$payload || empty($payload['nama']) || empty($payload['kehadiran']) || empty($payload['ucapan'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'HTTP 400: Payload data tidak lengkap atau korup.']);
    exit();
}

$dbFile = __DIR__ . '/ucapan.json';

// 2. AMBIL DAN SIMPAN DATA KE JSON
$currentData = [];
if (file_exists($dbFile)) {
    $content = file_get_contents($dbFile);
    $currentData = json_decode($content, true) ?? [];
}

date_default_timezone_set('Asia/Jakarta');
$namaTamu = trim(strip_tags((string)$payload['nama']));
$kehadiranTamu = trim(strip_tags((string)$payload['kehadiran']));
$ucapanTamu = trim(strip_tags((string)$payload['ucapan']));

// Deteksi otomatis kasta tamu bawaan sistem asli
$status_vip = 'Reguler';
if (preg_match('/(prof|dr|ir|jenderal|kombes|mayor|letkol|kolonel|menteri|gubernur|bupati|walikota|vip|raden|tengku|tan sri|dato)/i', $namaTamu)) {
    $status_vip = 'HIGH VVIP 👑';
} elseif (preg_match('/(bapak|ibu|h\.|hj\.|st\.|sh\.|md\.)/i', $namaTamu)) {
    $status_vip = 'VIP ⭐';
}

$sanitizedData = [
    'id' => 'rsvp_' . bin2hex(random_bytes(8)),
    'nama' => htmlspecialchars($namaTamu, ENT_QUOTES, 'UTF-8'),
    'kehadiran' => htmlspecialchars($kehadiranTamu, ENT_QUOTES, 'UTF-8'),
    'ucapan' => htmlspecialchars($ucapanTamu, ENT_QUOTES, 'UTF-8'),
    'waktu' => date('d M Y, H:i') . ' WIB'
];

$currentData[] = $sanitizedData;

// Tulis data ke berkas ucapan.json
file_put_contents($dbFile, json_encode($currentData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// =========================================================================
// 3. EKSEKUSI BOT TELEGRAM (DIUBAH KE METODE RAW ARRAY/JSON BODY)
// =========================================================================
$statusEmoji = (stripos($kehadiranTamu, 'Hadir') !== false) ? '✅ Rawuh (Hadir)' : '❌ Absen / Tidak Hadir';

$pesan = "🔔 <b>Ada Kiriman RSVP Baru, Bro!</b>\n\n";
$pesan .= "👤 <b>Nama:</b> " . $sanitizedData['nama'] . " (Status: " . $status_vip . ")\n";
$pesan .= "📊 <b>Konfirmasi:</b> " . $statusEmoji . "\n";
$pesan .= "💬 <b>Atur Ucapan:</b> \n<i>" . $sanitizedData['ucapan'] . "</i>\n\n";
$pesan .= "📅 <u>weddinghamtar.com</u>";

$url = "https://api.telegram.org/bot" . TELEGRAM_TOKEN . "/sendMessage";

$telegramPayload = [
    'chat_id' => TELEGRAM_CHAT_ID,
    'text' => $pesan,
    'parse_mode' => 'HTML'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
// KUNCI PERBAIKAN: Mengirim array mentah tanpa http_build_query agar server tidak merusak tag HTML
curl_setopt($ch, CURLOPT_POSTFIELDS, $telegramPayload); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); 
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
curl_setopt($ch, CURLOPT_TIMEOUT, 10);        

curl_exec($ch);
curl_close($ch);

// =========================================================================
// 4. KIRIM RESPONS SUKSES KE BROWSER
// =========================================================================
echo json_encode(['status' => 'success', 'message' => 'Data RSVP Berhasil Disinkronisasi.']);
exit();