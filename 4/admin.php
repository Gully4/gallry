<?php

$file = 'chat.json';
$data = [];

if (file_exists($file)) {

    $json = file_get_contents($file);

    $decoded = json_decode($json, true);

    if (is_array($decoded)) {
        $data = $decoded;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin RSVP</title>

<style>
body{
    background:#0f0f0f;
    color:white;
    font-family:Arial;
    padding:20px;
}

.card{
    background:#1c1c1c;
    border-radius:20px;
    padding:20px;
    margin-bottom:20px;
}

h1{
    text-align:center;
}

small{
    opacity:.7;
}
</style>
</head>
<body>

<h1>Admin RSVP</h1>

<?php foreach(array_reverse($data) as $item): ?>

<div class="card">

<h2><?= htmlspecialchars($item['name']) ?></h2>

<p><?= htmlspecialchars($item['attendance']) ?></p>

<p><?= nl2br(htmlspecialchars($item['message'])) ?></p>

<small><?= htmlspecialchars($item['time']) ?></small>

</div>

<?php endforeach; ?>

</body>
</html>