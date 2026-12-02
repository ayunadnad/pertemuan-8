<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setuju'])) {
    setcookie('consent', '1', [
        'expires'  => time() + 365 * 24 * 3600,   // 1 tahun
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header("Location: consent.php");
    exit();
}
$sudahSetuju = isset($_COOKIE['consent']);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Consent</title></head>
<body>
<?php if (!$sudahSetuju): ?>
  <div style="background:#eee;padding:10px;border:1px solid #999">
    Situs ini memakai cookie.
    <form method="post" style="display:inline"><button name="setuju" value="1">Setuju</button></form>
  </div>
<?php endif; ?>
<h2>Halaman Contoh</h2>
<p>Status persetujuan cookie: <?= $sudahSetuju ? 'sudah setuju' : 'belum' ?></p>
</body></html>
