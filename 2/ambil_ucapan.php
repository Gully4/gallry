<?php

header('Content-Type: application/json');

$file = 'ucapan.json';

if (!file_exists($file)) {
    file_put_contents($file, '[]');
}

$json = file_get_contents($file);

$data = json_decode($json, true);

if (!is_array($data)) {
    $data = [];
}

echo json_encode($data);

?>