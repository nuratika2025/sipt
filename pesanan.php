<?php
require 'config.php'; need_login();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cust = trim($_POST['customer'] ?? ''); $pid = (int)($_POST['product_id'] ?? 0); $qty = $_POST['qty'] ?? '';
    if ($cust === '') $err = 'Nama pelanggan wajib diisi';
    elseif (!ctype_digit((string)$qty) || (int)$qty < 1) $err = 'Jumlah harus bilangan bulat >= 1';
    else {
        try {
            $pdo->beginTransaction();
            $st = $pdo->prepare('SELECT price, stock FROM products WHERE id=? FOR UPDATE'); $st->execute([$pid]);
            $p = $st->fetch();
            if (!$p) throw new RuntimeException('Produk tidak ditemukan');
            if ($p['stock'] < (int)$qty) throw new RuntimeException('Stok tidak cukup (tersisa ' . $p['stock'] . ')');
            $sub = $p['price'] * (int)$qty;
            $pdo->prepare('INSERT INTO orders(customer,total) VALUES (?,?)')->execute([$cust, $sub]);
            $oid = $pdo->lastInsertId();
            $pdo->prepare('INSERT INTO order_items(order_id,product_id,qty,subtotal) VALUES (?,?,?,?)')->execute([$oid, $pid, $qty, $sub]);
            $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id=?')->execute([$qty, $pid]);
            $pdo->commit();
            flash('Pesanan #' . $oid . ' berhasil dibuat'); header('Location: pesanan.php'); exit;
        } catch (Throwable $x) { if ($pdo->inTransaction()) $pdo->rollBack(); $err = $x instanceof RuntimeException ? $x->getMessage() : 'Terjadi kesalahan database'; }
    }
}
$prods = $pdo->query('SELECT id,code,name,stock FROM products ORDER BY name')->fetchAll();
$list = $pdo->query('SELECT o.id,o.customer,o.total,o.created_at,p.name,i.qty FROM orders o JOIN order_items i ON i.order_id=o.id JOIN products p ON p.id=i.product_id ORDER BY o.id DESC LIMIT 20')->fetchAll();
head('Pesanan');
if ($err) echo '<div class="err">' . e($err) . '</div>';
?>
<form method="post" class="box">
 <input name="customer" placeholder="Nama pelanggan" value="<?= e($_POST['customer'] ?? '') ?>">
 <select name="product_id"><?php foreach ($prods as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['code'] . ' - ' . $p['name'] . ' (stok ' . $p['stock'] . ')') ?></option><?php endforeach; ?></select>
 <input name="qty" placeholder="Jumlah" value="<?= e($_POST['qty'] ?? '') ?>">
 <button>Buat pesanan</button>
</form>
<table><tr><th>#</th><th>Pelanggan</th><th>Produk</th><th>Qty</th><th>Total</th><th>Waktu</th></tr>
<?php foreach ($list as $r): ?><tr><td><?= $r['id'] ?></td><td><?= e($r['customer']) ?></td><td><?= e($r['name']) ?></td><td><?= $r['qty'] ?></td><td><?= number_format($r['total'], 0, ',', '.') ?></td><td><?= $r['created_at'] ?></td></tr><?php endforeach; ?></table>
<?php foot();
