<?php
require 'auth.php';
wajibRole(['editor', 'admin']);  
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Editor</title></head>
<body>
<h2>Halaman Editor</h2>
<p>Halo <?= htmlspecialchars($_SESSION['user']) ?>, Anda boleh mengedit konten.</p>
<a href="beranda.php">Kembali</a> | <a href="logout.php">Logout</a>
</body></html>
