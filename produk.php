<?php
require 'config.php'; need_login();
$err = [];
$edit = ['id' => 0, 'code' => '', 'name' => '', 'category_id' => 1, 'price' => '', 'stock' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !is_admin()) {
    flash('Akses ditolak: hanya admin yang dapat mengubah produk', 'err'); header('Location: produk.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['a'] ?? '') === 'delete') {
        try {
            $pdo->prepare('DELETE FROM products WHERE id=?')->execute([(int)$_POST['id']]);
            flash('Produk dihapus');
        } catch (PDOException $x) { flash('Gagal hapus: produk sudah dipakai di pesanan', 'err'); }
        header('Location: produk.php'); exit;
    }
    $edit = [
        'id' => (int)($_POST['id'] ?? 0), 'code' => trim($_POST['code'] ?? ''), 'name' => trim($_POST['name'] ?? ''),
        'category_id' => (int)($_POST['category_id'] ?? 0), 'price' => $_POST['price'] ?? '', 'stock' => $_POST['stock'] ?? '',
    ];
    if ($edit['code'] === '' || $edit['name'] === '') $err[] = 'Kode dan nama wajib diisi';
    if (!is_numeric($edit['price']) || $edit['price'] < 0) $err[] = 'Harga harus angka >= 0';
    if (!ctype_digit((string)$edit['stock'])) $err[] = 'Stok harus bilangan bulat >= 0';
    if (!$err) {
        try {
            if ($edit['id']) {
                $pdo->prepare('UPDATE products SET code=?,name=?,category_id=?,price=?,stock=? WHERE id=?')
                    ->execute([$edit['code'], $edit['name'], $edit['category_id'], $edit['price'], $edit['stock'], $edit['id']]);
            } else {
                $pdo->prepare('INSERT INTO products(code,name,category_id,price,stock) VALUES (?,?,?,?,?)')
                    ->execute([$edit['code'], $edit['name'], $edit['category_id'], $edit['price'], $edit['stock']]);
            }
            flash('Produk disimpan'); header('Location: produk.php'); exit;
        } catch (PDOException $x) { $err[] = 'Gagal menyimpan: kode produk sudah ada atau data tidak valid'; }
    }
} elseif (isset($_GET['edit']) && is_admin()) {
    $st = $pdo->prepare('SELECT * FROM products WHERE id=?'); $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: $edit;
}

$q = trim($_GET['q'] ?? ''); $page = max(1, (int)($_GET['page'] ?? 1)); $per = 10;
$st = $pdo->prepare('SELECT COUNT(*) FROM products WHERE name LIKE ? OR code LIKE ?'); $st->execute(["%$q%", "%$q%"]);
$pages = max(1, (int)ceil($st->fetchColumn() / $per));
$st = $pdo->prepare('SELECT p.*, c.name cat FROM products p JOIN categories c ON c.id=p.category_id
                     WHERE p.name LIKE ? OR p.code LIKE ? ORDER BY p.id DESC LIMIT ? OFFSET ?');
$st->bindValue(1, "%$q%"); $st->bindValue(2, "%$q%"); $st->bindValue(3, $per, PDO::PARAM_INT); $st->bindValue(4, ($page - 1) * $per, PDO::PARAM_INT);
$st->execute(); $rows = $st->fetchAll();
$cats = $pdo->query('SELECT * FROM categories')->fetchAll();

head('Data Produk');
foreach ($err as $m) echo '<div class="err">' . e($m) . '</div>';
?>
<?php if (is_admin()): ?>
<form method="post" class="box">
 <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
 <input name="code" placeholder="Kode" value="<?= e($edit['code']) ?>">
 <input name="name" placeholder="Nama produk" value="<?= e($edit['name']) ?>">
 <select name="category_id"><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $c['id'] == $edit['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
 <input name="price" placeholder="Harga" value="<?= e($edit['price']) ?>">
 <input name="stock" placeholder="Stok" value="<?= e($edit['stock']) ?>">
 <button><?= $edit['id'] ? 'Simpan perubahan' : 'Tambah produk' ?></button>
</form>
<?php else: ?><p class="lead">Mode lihat saja. Perubahan data produk hanya dapat dilakukan admin.</p><?php endif; ?>
<form method="get"><input name="q" placeholder="Cari kode/nama" value="<?= e($q) ?>"><button>Cari</button></form>
<table><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><?php if (is_admin()): ?><th>Aksi</th><?php endif; ?></tr>
<?php foreach ($rows as $r): ?><tr>
 <td><?= e($r['code']) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['cat']) ?></td>
 <td><?= number_format($r['price'], 0, ',', '.') ?></td><td><span class="badge <?= $r['stock'] < 5 ? 'low' : 'good' ?>"><?= e($r['stock']) ?></span></td>
 <?php if (is_admin()): ?><td><a class="btn ghost sm" href="?edit=<?= $r['id'] ?>">Edit</a>
 <form method="post" style="display:inline" data-confirm="Hapus produk ini? Data yang sudah dihapus tidak dapat dikembalikan."><input type="hidden" name="a" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="danger sm">Hapus</button></form></td><?php endif; ?></tr>
<?php endforeach; ?></table>
<p>Halaman <?= $page ?> / <?= $pages ?>
 <?php if ($page > 1): ?><a href="?q=<?= urlencode($q) ?>&page=<?= $page - 1 ?>">&laquo; Sebelumnya</a><?php endif; ?>
 <?php if ($page < $pages): ?><a href="?q=<?= urlencode($q) ?>&page=<?= $page + 1 ?>">Berikutnya &raquo;</a><?php endif; ?></p>
<?php foot();
