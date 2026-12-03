<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = $_POST['lama'] ?? '';
    $new = $_POST['baru'] ?? '';
    $con = $_POST['konfirmasi'] ?? '';
    $q = db()->prepare('SELECT password FROM admin_user WHERE id = ?');
    $q->execute([$_SESSION['admin_id']]);
    $hash = $q->fetchColumn();
    if (!$hash || !password_verify($old, $hash)) $err = 'Password lama salah.';
    elseif (strlen($new) < 6) $err = 'Password baru minimal 6 karakter.';
    elseif ($new !== $con) $err = 'Konfirmasi password tidak sama.';
    else {
        db()->prepare('UPDATE admin_user SET password = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        flash('ok', 'Password berhasil diganti.');
        redirect('password.php');
    }
}
$judul = 'Ganti Password';
require __DIR__ . '/_header.php';
?>
<section class="card narrow">
  <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
  <form method="post" class="stack">
    <?= csrf_field() ?>
    <label>Password lama<input type="password" name="lama" required></label>
    <label>Password baru<input type="password" name="baru" required></label>
    <label>Ulangi password baru<input type="password" name="konfirmasi" required></label>
    <button class="btn" type="submit">Simpan Password</button>
  </form>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
