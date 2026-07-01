<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// KUNCI DETEKSI: Apakah diakses dari Laptop (Localhost) atau Hosting?
if ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['REMOTE_ADDR'] == '127.0.0.1') {
    // 1. SETTINGAN KHUSUS DI XAMPP LAPTOP LO
    $DB_HOST = "localhost";
    $DB_USER = "root";      // Default XAMPP
    $DB_PASS = "";          // Default XAMPP (kosong)
    $DB_NAME = "undangan";  // Sesuaikan dengan nama database yang lo buat di localhost/phpmyadmin
} else {
    // 2. SETTINGAN KHUSUS KALAU SUDAH DI UPLOAD KE HOSTING ONLINE
    $DB_HOST = "sql108.host.adellya.my.id";
    $DB_USER = "llya_42031378";
    $DB_PASS = "akuanakbaik";
    $DB_NAME = "llya_42031378_rsvp"; 
}

$BOT_TOKEN = "8992003147:AAHDcE8mTItn5LKnuL4eY3_-aNJXpDzv4kQ";
$CHAT_ID = "-1003466814622";

try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database Gagal: ' . $e->getMessage()]);
    exit;
}
?>