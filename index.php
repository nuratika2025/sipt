<?php
require 'config.php';
if (!empty($_SESSION['u'])) { header('Location: dashboard.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u === '' || $p === '') {
        $err = 'Username dan password wajib diisi';
    } else {
        $st = $pdo->prepare('SELECT * FROM users WHERE username=? AND password_hash=SHA2(?,256)');
        $st->execute([$u, $p]);
        if ($row = $st->fetch()) {
            $_SESSION['u'] = $row['username']; $_SESSION['role'] = $row['role'];
            flash('Selamat datang, ' . $row['username']);
            header('Location: dashboard.php'); exit;
        }
        $err = 'Username atau password salah';
    }
}
head('Masuk');
if ($err) echo '<div class="err">' . e($err) . '</div>';
?>
<h1>Masuk</h1>
<p class="sub">Masuk untuk mengelola produk dan pesanan.</p>
<form method="post" class="box">
 <label>Username<input name="username" id="username" autofocus></label>
 <label>Password<input type="password" name="password" id="password"></label>
 <button>Masuk</button>
</form>
<?php foot();
