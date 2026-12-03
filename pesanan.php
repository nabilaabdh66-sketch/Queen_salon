<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();

$f = $_GET['status'] ?? '';
$tg = $_GET['tanggal'] ?? '';
$qs = trim($_GET['q'] ?? '');
$keep = array_filter(['status' => $f, 'tanggal' => $tg, 'q' => $qs], fn($v) => $v !== '');
$back = 'pesanan.php' . ($keep ? '?' . http_build_query($keep) : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($aksi === 'status' && isset(STATUS[$_POST['status'] ?? ''])) {
        $pdo->prepare('UPDATE pesanan SET status = ? WHERE id = ?')->execute([$_POST['status'], $id]);
        flash('ok', 'Status pesanan diperbarui.');
    } elseif ($aksi === 'hapus') {
        $pdo->prepare('DELETE FROM pesanan WHERE id = ?')->execute([$id]);
        flash('ok', 'Pesanan dihapus.');
    }
    redirect($back);
}

$w = []; $p = [];
if (isset(STATUS[$f])) { $w[] = 'p.status = ?'; $p[] = $f; }
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tg)) { $w[] = 'p.tanggal = ?'; $p[] = $tg; }
if ($qs !== '') { $w[] = '(p.nama LIKE ? OR p.kode LIKE ? OR p.hp LIKE ?)'; $like = '%' . $qs . '%'; array_push($p, $like, $like, $like); }
$sql = 'SELECT p.*, l.nama AS layanan FROM pesanan p JOIN layanan l ON l.id = p.id_layanan'
     . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY p.tanggal DESC, p.jam DESC LIMIT 300';
$q = $pdo->prepare($sql);
$q->execute($p);
$rows = $q->fetchAll();
$salon = st('nama_salon', 'Queen Salon');

$judul = 'Pesanan';
require __DIR__ . '/_header.php';
?>
<form class="filters card" method="get">
  <select name="status"><option value="">Semua status</option>
    <?php foreach (STATUS as $k => $l): ?><option value="<?= e($k) ?>" <?= $f === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
  </select>
  <input type="date" name="tanggal" value="<?= e($tg) ?>">
  <input type="search" name="q" value="<?= e($qs) ?>" placeholder="Cari nama / kode / no. HP">
  <button class="btn" type="submit">Terapkan</button>
  <a class="btn ghost" href="pesanan.php">Reset</a>
</form>

<div class="table-wrap card">
<table>
  <tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Jadwal</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
  <?php foreach ($rows as $r):
    $pesanWa = "Halo {$r['nama']}, pesanan {$r['kode']} di $salon untuk {$r['layanan']} pada " . hari_indo($r['tanggal']) . ', ' . tgl_indo($r['tanggal']) . ' pukul ' . substr($r['jam'], 0, 5) . ' WIB: ' . STATUS[$r['status']] . '. Terima kasih.';
  ?>
  <tr>
    <td><b><?= e($r['kode']) ?></b><br><small class="muted"><?= e(date('d/m H:i', strtotime($r['dibuat_pada']))) ?></small></td>
    <td><?= e($r['nama']) ?><br><small><?= e($r['hp']) ?></small><?php if ($r['catatan'] !== ''): ?><br><small class="muted">📝 <?= e($r['catatan']) ?></small><?php endif; ?></td>
    <td><?= e($r['layanan']) ?></td>
    <td><?= e(tgl_indo($r['tanggal'])) ?><br><small><?= e(substr($r['jam'], 0, 5)) ?> WIB</small></td>
    <td><?= e(rupiah($r['harga'])) ?></td>
    <td>
      <form method="post" action="<?= e($back) ?>">
        <?= csrf_field() ?><input type="hidden" name="aksi" value="status"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <select name="status" class="st <?= e($r['status']) ?>" data-autosubmit>
          <?php foreach (STATUS as $k => $l): ?><option value="<?= e($k) ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
        </select>
      </form>
    </td>
    <td class="actions">
      <a class="btn small wa" target="_blank" rel="noopener" href="<?= e(wa_link($r['hp'], $pesanWa)) ?>">WhatsApp</a>
      <form method="post" action="<?= e($back) ?>" data-confirm="Hapus pesanan <?= e($r['kode']) ?>?">
        <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <button class="btn small danger" type="submit">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="7" class="center muted">Belum ada pesanan.</td></tr><?php endif; ?>
</table>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
