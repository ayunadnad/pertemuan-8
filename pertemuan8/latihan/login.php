<?php
require 'session_init.php';
if (!empty($_SESSION['login'])) { header("Location: beranda.php"); exit(); }

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$expired = $_GET['expired'] ?? '';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if ($expired === '1'): ?><p style="color:orange">Sesi Anda berakhir.</p><?php endif; ?>
<?php if ($expired === 'fp'): ?><p style="color:orange">Sesi tidak valid, silakan login lagi.</p><?php endif; ?>
<?php if ($flash): ?><p style="color:red"><?= htmlspecialchars($flash) ?></p><?php endif; ?>
<form action="proses_login.php" method="post">
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>
</body></html>
