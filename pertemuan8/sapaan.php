<?php
$opt = ['path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['lupakan'])) {
        setcookie('pengunjung', '', ['expires' => time() - 3600] + $opt);
    } else {
        $nama = mb_substr(trim($_POST['nama'] ?? ''), 0, 50);
        if ($nama !== '') {
            setcookie('pengunjung', $nama, ['expires' => time() + 30 * 24 * 3600] + $opt);
        }
    }
    header("Location: sapaan.php");
    exit();
}
$nama = $_COOKIE['pengunjung'] ?? '';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Sapaan</title></head>
<body>
<?php if ($nama !== ''): ?>
  <h2>Selamat datang kembali, <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></h2>
  <form method="post"><button name="lupakan" value="1">Lupakan saya</button></form>
<?php else: ?>
  <h2>Halo, siapa nama Anda?</h2>
  <form method="post">
    <input type="text" name="nama" required>
    <button type="submit">Simpan</button>
  </form>
<?php endif; ?>
</body></html>
