<?php
require 'config.php'; need_admin(); head('Laporan Penjualan');
$r=$pdo->query("SELECT p.name,p.price,SUM(i.qty) q,SUM(i.subtotal) s FROM order_items i JOIN products p ON p.id=i.product_id GROUP BY p.id ORDER BY s DESC")->fetchAll();
$t=0;$x='';$m=1;
foreach($r as $d){ if($d['q']>$m)$m=$d['q']; }
foreach($r as $d){ $t+=$d['s'];
 if($d['q']>10){$k='Laris';$c='good';}else{ if($d['q']>5){$k='Sedang';$c='mid';}else{$k='Kurang';$c='low';} }
 $x.="<tr><td>".$d['name']."</td><td>".$d['q']."<div class='prog'><i style='width:".round($d['q']/$m*100)."%'></i></div></td><td>Rp ".number_format($d['s'],0,',','.')."</td><td><span class='badge $c'>$k</span></td></tr>"; }
if(!$r){ $x="<tr><td colspan='4' class='empty'>Belum ada data penjualan.</td></tr>"; }
$pj=$t*0.11; $tt=$t+$pj;
echo "<div class='stats'><div class='stat'><i>🧮</i><span>Total penjualan</span><b>Rp ".number_format($t,0,',','.')."</b></div>";
echo "<div class='stat'><i>🏛️</i><span>Pajak 11%</span><b>Rp ".number_format($pj,0,',','.')."</b></div>";
echo "<div class='stat'><i>💵</i><span>Grand total</span><b>Rp ".number_format($tt,0,',','.')."</b></div></div>";
echo "<h3>Penjualan per produk</h3><table><tr><th>Produk</th><th>Terjual</th><th>Pendapatan</th><th>Status</th></tr>$x</table>";
$r2=$pdo->query("SELECT name,stock FROM products WHERE stock<5 ORDER BY stock")->fetchAll();
$y='';
foreach($r2 as $d){ $y.="<tr><td>".$d['name']."</td><td><span class='badge low'>".$d['stock']."</span></td></tr>"; }
if(!$r2){ $y="<tr><td colspan='2' class='empty'>Semua stok aman.</td></tr>"; }
echo "<h3>Stok kritis (kurang dari 5)</h3><table><tr><th>Produk</th><th>Stok</th></tr>$y</table>";
foot();
