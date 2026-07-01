<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$photoDir = 'uploads_photographer/';
$result = [];

if (file_exists($photoDir) && is_dir($photoDir)) {
    $files = glob($photoDir . '*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);
    foreach ($files as $file) {
        $result[] = [
            'name' => basename($file),
            'url'  => 'https://' . $_SERVER['HTTP_HOST'] . '/' . $file
        ];
    }
}
echo json_encode($result);