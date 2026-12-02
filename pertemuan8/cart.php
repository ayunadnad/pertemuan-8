<?php
session_start();
$produk = [
    1 => ['nama' => 'Buku PHP',   'harga' => 75000],
    2 => ['nama' => 'Pulpen',     'harga' => 5000],
    3 => ['nama' => 'Buku Tulis', 'harga' => 12000],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
        $id = (int)$_POST['tambah'];
        if (isset($produk[$id])) {
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
        }
    }
    if (isset($_POST['kosongkan'])) {
        unset($_SESSION['cart']);
    }
    header("Location: cart.php");
    exit();
}
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Keranjang</title></head>
<body>
<h2>Produk</h2>
<form method="post">
<?php foreach ($produk as $id => $p): ?>
  <p><?= htmlspecialchars($p['nama']) ?> - Rp <?= number_format($p['harga'], 0, ',', '.') ?>
  <button name="tambah" value="<?= $id ?>">Tambah</button></p>
<?php endforeach; ?>
</form>

<h2>Keranjang</h2>
<?php if (!$cart): ?>
  <p>Keranjang kosong.</p>
<?php else: ?>
  <table border="1" cellpadding="5">
    <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
    <?php foreach ($cart as $id => $qty):
        $sub = $produk[$id]['harga'] * $qty; $total += $sub; ?>
      <tr><td><?= htmlspecialchars($produk[$id]['nama']) ?></td><td><?= $qty ?></td>
          <td>Rp <?= number_format($sub, 0, ',', '.') ?></td></tr>
    <?php endforeach; ?>
    <tr><td colspan="2"><b>Total</b></td><td><b>Rp <?= number_format($total, 0, ',', '.') ?></b></td></tr>
  </table>
  <form method="post"><button name="kosongkan">Kosongkan</button></form>
<?php endif; ?>
</body></html>
