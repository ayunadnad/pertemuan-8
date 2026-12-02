<?php
require 'auth.php';
wajibRole(['admin', 'editor', 'viewer']);
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Beranda</title></head>
<body>
<h2>Beranda</h2>
<p>Selamat datang, <?= htmlspecialchars($_SESSION['user']) ?> (role: <?= htmlspecialchars($role) ?>)</p>
<ul>
  <?php if (in_array($role, ['admin', 'editor'])): ?><li><a href="editor.php">Halaman Editor</a></li><?php endif; ?>
  <?php if ($role === 'admin'): ?><li><a href="admin.php">Halaman Admin</a></li><?php endif; ?>
</ul>
<a href="logout.php">Logout</a>
</body></html>
