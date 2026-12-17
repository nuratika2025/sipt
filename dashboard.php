<?php
require 'config.php'; need_login();
$n_produk = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$n_order  = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$omzet    = $pdo->query('SELECT COALESCE(SUM(total),0) FROM orders')->fetchColumn();
$n_low    = $pdo->query('SELECT COUNT(*) FROM products WHERE stock < 5')->fetchColumn();
$low      = $pdo->query('SELECT code,name,stock FROM products WHERE stock < 5 ORDER BY stock LIMIT 8')->fetchAll();
$recent   = $pdo->query('SELECT id,customer,total FROM orders ORDER BY id DESC LIMIT 5')->fetchAll();
$top      = $pdo->query('SELECT p.name, SUM(i.qty) q FROM order_items i JOIN products p ON p.id=i.product_id GROUP BY p.id ORDER BY q DESC LIMIT 5')->fetchAll();
$cat      = $pdo->query('SELECT c.name, COALESCE(SUM(p.stock),0) s FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id')->fetchAll();
$max  = max(array_merge([1], array_map('intval', array_column($top, 'q'))));
$tot  = array_sum(array_map('intval', array_column($cat, 's')));
$cols = ['#14352a', '#e3b23c', '#4f8a73', '#b3322b', '#7d8f86'];
head('Dashboard');
?>
<p class="lead">Halo, <?= e($_SESSION['u']) ?>. Ringkasan data toko saat ini.</p>
<div class="stats">
 <div class="stat"><span>Total produk</span><b><?= number_format($n_produk, 0, ',', '.') ?></b></div>
 <div class="stat"><span>Total pesanan</span><b><?= number_format($n_order, 0, ',', '.') ?></b></div>
 <?php if (is_admin()): ?><div class="stat"><span>Omzet</span><b>Rp <?= number_format($omzet, 0, ',', '.') ?></b></div><?php endif; ?>
 <div class="stat"><span>Stok menipis</span><b><?= $n_low ?></b></div>
</div>
<div class="grid2">
 <div class="panel"><h3>Produk terlaris</h3>
 <?php if (!$top): ?><p class="empty">Belum ada penjualan. <a href="pesanan.php">Buat pesanan</a></p><?php endif; ?>
 <?php foreach ($top as $t): ?>
  <div class="bar"><div class="lbl"><span><?= e($t['name']) ?></span><b><?= (int)$t['q'] ?> terjual</b></div><p><i style="width:<?= round($t['q'] / $max * 100) ?>%"></i></p></div>
 <?php endforeach; ?></div>
 <div class="panel"><h3>Komposisi stok per kategori</h3>
  <div class="stack"><?php foreach ($cat as $i => $c): ?><i style="width:<?= $tot ? round((int)$c['s'] / $tot * 100, 2) : 0 ?>%;background:<?= $cols[$i % 5] ?>"></i><?php endforeach; ?></div>
  <ul class="legend"><?php foreach ($cat as $i => $c): $pct = $tot ? round((int)$c['s'] / $tot * 100, 1) : 0; ?>
   <li><i style="background:<?= $cols[$i % 5] ?>"></i><span><?= e($c['name']) ?></span><b><?= (int)$c['s'] ?></b><em><?= $pct ?>%</em></li>
  <?php endforeach; ?></ul></div>
</div>
<div class="grid2">
 <div><h3>Stok menipis (kurang dari 5)</h3>
 <?php if (!$low): ?><p class="empty">Semua stok aman.</p><?php else: ?>
 <table><tr><th>Kode</th><th>Nama</th><th>Stok</th></tr>
 <?php foreach ($low as $r): ?><tr><td><?= e($r['code']) ?></td><td><?= e($r['name']) ?></td><td><span class="badge low"><?= e($r['stock']) ?></span></td></tr><?php endforeach; ?></table><?php endif; ?></div>
 <div><h3>Pesanan terbaru</h3>
 <?php if (!$recent): ?><p class="empty">Belum ada pesanan.</p><?php else: ?>
 <table><tr><th>#</th><th>Pelanggan</th><th>Total</th></tr>
 <?php foreach ($recent as $r): ?><tr><td><?= $r['id'] ?></td><td><?= e($r['customer']) ?></td><td>Rp <?= number_format($r['total'], 0, ',', '.') ?></td></tr><?php endforeach; ?></table><?php endif; ?></div>
</div>
<?php foot();
