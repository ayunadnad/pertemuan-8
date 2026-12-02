<?php
session_start();
if (isset($_POST['reset'])) {
    unset($_SESSION['kunjungan']);
    header("Location: counter.php");
    exit();
}
$_SESSION['kunjungan'] = ($_SESSION['kunjungan'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Counter</title></head>
<body>
<h2>Counter Kunjungan (Session)</h2>
<p>Anda mengunjungi halaman ini <?= (int)$_SESSION['kunjungan'] ?> kali.</p>
<form method="post"><button name="reset">Reset</button></form>
</body></html>
