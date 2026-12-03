<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();
$err = [];
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($aksi === 'hapus') {
        try {
            $pdo->prepare('DELETE FROM layanan WHERE id = ?')->execute([$id]);
            flash('ok', 'Layanan dihapus.');
        } catch (PDOException $ex) {
            flash('err', 'Layanan tidak bisa dihapus karena sudah dipakai pada pesanan. Nonaktifkan saja agar tidak tampil di website.');
        }
        redirect('layanan.php');
    }
    if ($aksi === 'toggle') {
        $pdo->prepare('UPDATE layanan SET aktif = 1 - aktif WHERE id = ?')->execute([$id]);
        flash('ok', 'Status tampil layanan diperbarui.');
        redirect('layanan.php');
    }

    $kat = trim($_POST['kategori'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $desk = trim($_POST['deskripsi'] ?? '');
    $harga = (string)($_POST['harga'] ?? '');
    $durasi = (string)($_POST['durasi'] ?? '');
    $pop = isset($_POST['populer']) ? 1 : 0;
    $akt = isset($_POST['aktif']) ? 1 : 0;
    if ($kat === '' || mb_strlen($kat) > 60) $err['kategori'] = 'Kategori wajib diisi (maks. 60 karakter).';
    if ($nama === '' || mb_strlen($nama) > 120) $err['nama'] = 'Nama layanan wajib diisi.';
    if (!ctype_digit($harga)) $err['harga'] = 'Harga harus angka (rupiah), tanpa titik.';
    if (!ctype_digit($durasi) || (int)$durasi < 1) $err['durasi'] = 'Durasi harus angka menit (minimal 1).';
    if (!$err) {
        if ($aksi === 'ubah' && $id > 0) {
            $pdo->prepare('UPDATE layanan SET kategori=?, nama=?, deskripsi=?, harga=?, durasi=?, populer=?, aktif=? WHERE id=?')
                ->execute([$kat, $nama, $desk, (int)$harga, (int)$durasi, $pop, $akt, $id]);
            flash('ok', 'Layanan diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO layanan (kategori, nama, deskripsi, harga, durasi, populer, aktif) VALUES (?,?,?,?,?,?,?)')
                ->execute([$kat, $nama, $desk, (int)$harga, (int)$durasi, $pop, $akt]);
            flash('ok', 'Layanan ditambahkan.');
        }
        redirect('layanan.php');
    }
    $edit = ['id' => $id, 'kategori' => $kat, 'nama' => $nama, 'deskripsi' => $desk, 'harga' => $harga, 'durasi' => $durasi, 'populer' => $pop, 'aktif' => $akt];
} elseif (isset($_GET['edit'])) {
    $q = $pdo->prepare('SELECT * FROM layanan WHERE id = ?');
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch() ?: null;
}

$list = $pdo->query('SELECT * FROM layanan ORDER BY kategori, nama')->fetchAll();
$kats = array_values(array_unique(array_column($list, 'kategori')));
$isEdit = $edit && (int)($edit['id'] ?? 0) > 0;
$v = $edit ?? ['kategori' => '', 'nama' => '', 'deskripsi' => '', 'harga' => '', 'durasi' => '60', 'populer' => 0, 'aktif' => 1];
function fe(array $err, string $k): string { return isset($err[$k]) ? '<small class="error">' . e($err[$k]) . '</small>' : ''; }

$judul = 'Layanan & Harga';
require __DIR__ . '/_header.php';
?>
<section class="card">
  <h2><?= $isEdit ? 'Ubah Layanan' : 'Tambah Layanan' ?></h2>
  <form method="post" class="form-grid" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="aksi" value="<?= $isEdit ? 'ubah' : 'tambah' ?>">
    <input type="hidden" name="id" value="<?= $isEdit ? (int)$edit['id'] : 0 ?>">
    <label>Kategori<input name="kategori" list="kats" value="<?= e($v['kategori']) ?>" placeholder="Make Up, Hair, Nail, ..." required><?= fe($err, 'kategori') ?></label>
    <datalist id="kats"><?php foreach ($kats as $k): ?><option value="<?= e($k) ?>"><?php endforeach; ?></datalist>
    <label>Nama layanan<input name="nama" value="<?= e($v['nama']) ?>" required><?= fe($err, 'nama') ?></label>
    <label>Harga (Rp)<input name="harga" inputmode="numeric" value="<?= e($v['harga']) ?>" placeholder="250000" required><?= fe($err, 'harga') ?></label>
    <label>Durasi (menit)<input name="durasi" inputmode="numeric" value="<?= e($v['durasi']) ?>" required><?= fe($err, 'durasi') ?></label>
    <label class="full">Deskripsi<textarea name="deskripsi" rows="2"><?= e($v['deskripsi']) ?></textarea></label>
    <label class="check"><input type="checkbox" name="populer" <?= !empty($v['populer']) ? 'checked' : '' ?>> Tandai "Terlaris"</label>
    <label class="check"><input type="checkbox" name="aktif" <?= !empty($v['aktif']) ? 'checked' : '' ?>> Tampilkan di website</label>
    <div class="full">
      <button class="btn" type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Layanan' ?></button>
      <?php if ($isEdit): ?><a class="btn ghost" href="layanan.php">Batal</a><?php endif; ?>
    </div>
  </form>
</section>

<div class="table-wrap card">
<table>
  <tr><th>Layanan</th><th>Kategori</th><th>Harga</th><th>Durasi</th><th>Tampil</th><th>Aksi</th></tr>
  <?php foreach ($list as $l): ?>
  <tr class="<?= $l['aktif'] ? '' : 'off' ?>">
    <td><b><?= e($l['nama']) ?></b> <?= $l['populer'] ? '⭐' : '' ?><br><small class="muted"><?= e($l['deskripsi']) ?></small></td>
    <td><?= e($l['kategori']) ?></td>
    <td><?= e(rupiah($l['harga'])) ?></td>
    <td><?= (int)$l['durasi'] ?> mnt</td>
    <td>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="toggle"><input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
        <button class="pill <?= $l['aktif'] ? 'on' : '' ?>" type="submit"><?= $l['aktif'] ? 'Aktif' : 'Nonaktif' ?></button></form>
    </td>
    <td class="actions">
      <a class="btn small" href="layanan.php?edit=<?= (int)$l['id'] ?>">Ubah</a>
      <form method="post" data-confirm="Hapus layanan ini?"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
        <button class="btn small danger" type="submit">Hapus</button></form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$list): ?><tr><td colspan="6" class="center muted">Belum ada layanan.</td></tr><?php endif; ?>
</table>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
