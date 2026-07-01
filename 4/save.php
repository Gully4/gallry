<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = mysqli_connect(
  "sql102.infinityfree.com",
  "if0_41914760",
  "xVEweVC8DM",
  "if0_41914760_XXX"
);

if (!$conn) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}

$nama = $_POST['nama'] ?? '';
$ucapan = $_POST['ucapan'] ?? '';

$sql = "INSERT INTO rsvp (nama, ucapan)
VALUES ('$nama', '$ucapan')";

if (mysqli_query($conn, $sql)) {
    echo "BERHASIL";
} else {
    echo "ERROR SQL: " . mysqli_error($conn);
}
?>