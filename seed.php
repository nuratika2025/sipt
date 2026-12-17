<?php
require 'config.php'; need_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['a'] ?? '') === 'delete') {
        $n = $pdo->exec("DELETE FROM products WHERE code LIKE 'GEN-%' AND id NOT IN (SELECT product_id FROM order_items)");
        flash("$n data dihapus"); header('Location: seed.php'); exit;
    }
    $n = $_POST['n'] ?? '';
    if (!ctype_digit((string)$n) || $n < 1 || $n > 5000) {
        flash('Jumlah harus bilangan bulat 1 sampai 5000', 'err'); header('Location: seed.php'); exit;
    }
    $t0 = microtime(true); $run = substr(uniqid(), -6);
    $pdo->beginTransaction();
    $st = $pdo->prepare('INSERT INTO products(code,name,category_id,price,stock) VALUES (?,?,?,?,?)');
    for ($i = 0; $i < $n; $i++) {
        $st->execute(['GEN-' . $run . '-' . $i, 'Produk Contoh ' . $i, rand(1, 4), rand(1000, 500000), rand(0, 100)]);
    }
    $pdo->commit();
    flash("$n baris dibuat dalam " . round(microtime(true) - $t0, 2) . ' detik'); header('Location: seed.php'); exit;
}
$jml = $pdo->query("SELECT COUNT(*) FROM products WHERE code LIKE 'GEN-%'")->fetchColumn();
head('Generator Data Massal');
?>
<form method="post" class="box"><input name="n" value="1000" style="flex:none;width:140px"> <span>baris (maks. 5000)</span> <button>Buat data</button></form>
<div class="panel" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
 <span>Data massal saat ini: <b><?= number_format($jml, 0, ',', '.') ?></b> produk (kode diawali <code>GEN-</code>)</span>
 <form method="post" data-confirm="Hapus semua data massal? Produk yang sudah dipakai di pesanan tidak ikut terhapus."><input type="hidden" name="a" value="delete"><button class="danger">Hapus data massal</button></form>
</div>
<?php foot();
