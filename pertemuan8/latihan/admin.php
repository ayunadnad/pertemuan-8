<?php
require 'auth.php';
wajibRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Admin</title></head>
<body>
<h2>Halaman Admin</h2>
<p>Halo <?= htmlspecialchars($_SESSION['user']) ?>, hanya admin yang bisa melihat halaman ini.</p>
<a href="beranda.php">Kembali</a> | <a href="logout.php">Logout</a>
</body></html>
