<?php
header('Content-Type: application/json');

$file = 'chat.json';

if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}

$json = file_get_contents($file);
$data = json_decode($json, true);

if (!is_array($data)) {
    $data = [];
}

// Balik urutan agar ucapan terbaru muncul paling atas, ambil maks 20 data
$data = array_slice(array_reverse($data), 0, 20);

echo json_encode($data);
?>
