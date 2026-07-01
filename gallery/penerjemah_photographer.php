<?php
/**
 * SISI PENERIMA: Mengubah Teks Base64 kembali menjadi File Gambar Photographer
 */
date_default_timezone_set('Asia/Jakarta');

// Ganti URL ini dengan URL domain InfinityFree wedding lo
$urlTarget = "https://weddnghmtr.host.adellya.my.id/gallery/koder_photographer.php"; 
$outputDir = "backup_photographer/";

if (!file_exists($outputDir)) {
    mkdir($outputDir, 0755, true);
}

// 1. Ambil data teks dari server pengirim
$response = file_get_contents($urlTarget);
$data = json_decode($response, true);

if ($data && $data['status'] === 'success') {
    $fileName = $data['filename'];
    $base64Data = $data['base64_data'];
    
    // 2. Menerjemahkan kembali Teks Base64 -> Gambar Biner asli
    $decodedImage = base64_decode($base64Data);
    
    // 3. Simpan fisik file ke folder backup
    $targetPath = $outputDir . $fileName;
    
    if (!file_exists($targetPath)) {
        file_put_contents($targetPath, $decodedImage);
        echo "[SUKSES] Foto Fotografer " . $fileName . " berhasil diterjemahkan dan disimpan!\n";
    } else {
        echo "[SKIP] File " . $fileName . " sudah ada di backup server.\n";
    }
} else {
    echo "[GAGAL] Tidak ada data foto fotografer baru atau koneksi terputus.\n";
}
?>
