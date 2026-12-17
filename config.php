<?php
session_start();
$pdo = new PDO('mysql:host=127.0.0.1;dbname=sipt;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function need_login() { if (empty($_SESSION['u'])) { header('Location: index.php'); exit; } }
function is_admin() { return ($_SESSION['role'] ?? '') === 'admin'; }
function need_admin() {
    need_login();
    if (!is_admin()) { flash('Akses ditolak: halaman ini hanya untuk admin', 'err'); header('Location: dashboard.php'); exit; }
}
function flash($m = null, $t = 'ok') {
    if ($m !== null) { $_SESSION['f'] = ['m' => $m, 't' => $t]; return; }
    $f = $_SESSION['f'] ?? null; unset($_SESSION['f']); return $f;
}
function head($t) {
    $GLOBALS['toast'] = flash();
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($t) . ' - SIPT</title><link rel="stylesheet" href="style.css"></head>';
    if (empty($_SESSION['u'])) {
        echo '<body class="auth-page"><section class="auth-side"><div class="mark">SIPT</div><p>Sistem Informasi<br>Produk &amp; Transaksi</p></section>';
        echo '<section class="auth-main"><div class="auth-card">';
        return;
    }
    $menu = ['dashboard.php' => 'Dashboard', 'produk.php' => 'Produk', 'pesanan.php' => 'Pesanan'];
    if (is_admin()) { $menu['laporan.php'] = 'Laporan'; }
    $cur = basename($_SERVER['PHP_SELF']);
    echo '<body class="app"><aside class="side"><a class="logo" href="dashboard.php">SIPT<small>Produk &amp; Transaksi</small></a><nav>';
    foreach ($menu as $file => $label) {
        echo '<a href="' . $file . '"' . ($cur === $file ? ' class="on"' : '') . '>' . $label . '</a>';
    }
    echo '</nav><div class="me"><div><b>' . e($_SESSION['u']) . '</b><span class="role">' . e($_SESSION['role'] ?? '') . '</span></div>';
    echo '<a href="logout.php">Keluar</a></div></aside>';
    echo '<main><div class="pagehead"><h2>' . e($t) . '</h2><span class="date">' . date('d/m/Y') . '</span></div>';
}
function foot() {
    echo !empty($_SESSION['u']) ? '</main>' : '</div></section>';
    echo '<div id="toasts"></div><script src="app.js"></script>';
    if (!empty($GLOBALS['toast'])) {
        echo '<script>toast(' . json_encode($GLOBALS['toast']['m']) . ',' . json_encode($GLOBALS['toast']['t']) . ');</script>';
    }
    echo '</body></html>';
}
