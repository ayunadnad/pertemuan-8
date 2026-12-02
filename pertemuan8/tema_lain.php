<?php
$tema = $_COOKIE['tema'] ?? 'terang';
if (!in_array($tema, ['terang', 'gelap'], true)) $tema = 'terang';
$bg = $tema === 'gelap' ? '#222;color:#eee' : '#fff;color:#000';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Halaman Lain</title></head>
<body style="background:<?= $bg ?>">
<h2>Halaman Lain</h2>
<p>Tema aktif dari cookie: <b><?= htmlspecialchars($tema) ?></b></p>
<a href="tema.php">Kembali</a>
</body></html>
