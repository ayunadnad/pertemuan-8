<?php
// setcookie harus sebelum output apa pun
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $opt = ['path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
    if (isset($_POST['reset'])) {
        setcookie('tema', '', ['expires' => time() - 3600] + $opt);   // hapus cookie
    } else {
        $t = $_POST['tema'] ?? 'terang';
        if (!in_array($t, ['terang', 'gelap'], true)) $t = 'terang';
        setcookie('tema', $t, ['expires' => time() + 30 * 24 * 3600] + $opt);
    }
    header("Location: tema.php");
    exit();
}
$tema = $_COOKIE['tema'] ?? 'terang';
if (!in_array($tema, ['terang', 'gelap'], true)) $tema = 'terang';
$bg = $tema === 'gelap' ? '#222;color:#eee' : '#fff;color:#000';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Tema</title></head>
<body style="background:<?= $bg ?>">
<h2>Pilih Tema</h2>
<form method="post">
  <label><input type="radio" name="tema" value="terang" <?= $tema === 'terang' ? 'checked' : '' ?>> Terang</label>
  <label><input type="radio" name="tema" value="gelap"  <?= $tema === 'gelap' ? 'checked' : '' ?>> Gelap</label>
  <button type="submit">Simpan (30 hari)</button>
  <button type="submit" name="reset" value="1">Reset</button>
</form>
<p><a href="tema_lain.php">Buka halaman lain</a></p>
</body></html>
