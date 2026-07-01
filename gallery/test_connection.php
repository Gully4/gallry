<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: test_connection.php
 * Description: Menguji kesiapan folder penyimpanan di server sebelum hari-H
 */

header("Content-Type: application/json; charset=UTF-8");

$foldersToCheck = ['uploads/', 'uploads_photographer/'];
$results = [];

foreach ($foldersToCheck as $folder) {
    $status = [
        "exists" => file_exists($folder),
        "is_writable" => false,
        "permission" => "0000"
    ];

    if ($status["exists"]) {
        // Cek apakah server diizinkan menulis/menyimpan file di folder ini
        $status["is_writable"] = is_writable($folder);
        $status["permission"] = substr(sprintf('%o', fileperms($folder)), -4);
        
        // Cek uji coba membuat file dummy
        if ($status["is_writable"]) {
            $testFile = $folder . 'test_ping.txt';
            if (file_put_contents($testFile, 'Sistem Siap Tempur')) {
                unlink($testFile); // Hapus kembali setelah sukses tes
                $status["write_test"] = "SUKSES (Folder Hidup & Responsif)";
            } else {
                $status["write_test"] = "GAGAL (Gagal membuat file)";
            }
        }
    } else {
        $status["write_test"] = "Folder belum dibuat oleh server";
    }
    
    $results[$folder] = $status;
}

echo json_encode([
    "status" => "diagnostic_complete",
    "php_version" => PHP_VERSION,
    "server_time" => date("Y-m-d H:i:s"),
    "folder_status" => $results
]);
exit;
