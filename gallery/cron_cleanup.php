<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: cron_cleanup.php
 * Description: Sistem pembersih otomatis untuk mendeteksi dan menghapus file korup (0 KB)
 */

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store, no-cache, must-revalidate");

// Daftar folder yang ingin dipantau
$folders = ['uploads/', 'uploads_photographer/'];
$report = [];

foreach ($folders as $dir) {
    $deletedCount = 0;
    
    if (file_exists($dir) && is_dir($dir)) {
        // Ambil semua file di dalam folder tersebut
        $files = glob($dir . '*');
        
        foreach ($files as $file) {
            if (is_file($file)) {
                // Cek jika ukuran file bernilai 0 Byte (gagal upload/korup)
                if (filesize($file) === 0) {
                    if (unlink($file)) {
                        $deletedCount++;
                    }
                }
            }
        }
        $report[$dir] = "Selesai dibersihkan. Menghapus $deletedCount file korup.";
    } else {
        $report[$dir] = "Folder tidak ditemukan di server.";
    }
}

echo json_encode([
    "status" => "success",
    "timestamp" => date("Y-m-d H:i:s"),
    "cleanup_report" => $report
]);
exit;
