<?php
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['admin_id'])) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $now = time();
    $_SESSION['fail'] = array_values(array_filter($_SESSION['fail'] ?? [], fn($t) => $t > $now - 600));
    if (count($_SESSION['fail']) >= 5) {
        $error = 'Terlalu banyak percobaan gagal. Coba lagi dalam 10 menit.';
    } else {
        $u = trim($_POST['username'] ?? '');
        $p = $_POST['password'] ?? '';
        $q = db()->prepare('SELECT * FROM admin_user WHERE username = ?');
        $q->execute([$u]);
        $row = $q->fetch();
        if ($row && password_verify($p, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$row['id'];
            $_SESSION['admin_user'] = $row['username'];
            $_SESSION['fail'] = [];
            redirect('index.php');
        }
        $_SESSION['fail'][] = $now;
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Admin - Queen Salon</title><link rel="stylesheet" href="../assets/css/admin.css"></head>
<body class="login-body">
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><linearGradient id="goldGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#b8862b"/><stop offset=".5" stop-color="#f1d98a"/><stop offset="1" stop-color="#c9a13b"/></linearGradient></defs></svg>
<div class="login-card">
  <div class="login-logo"><?= crown(56) ?></div>
  <h1>Queen Salon</h1><p class="muted">Masuk ke panel admin</p>
  <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Username<input name="username" value="<?= e($_POST['username'] ?? '') ?>" required autofocus></label>
    <label>Password<input name="password" type="password" required></label>
    <button class="btn" type="submit">Masuk</button>
  </form>
  <p class="small"><a href="../index.php">&larr; Kembali ke website</a></p>
</div>
</body></html>
