<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();
$hariIni = (int)$pdo->query("SELECT COUNT(*) FROM pesanan WHERE tanggal = CURDATE() AND status <> 'dibatalkan'")->fetchColumn();
$menunggu = (int)$pdo->query("SELECT COUNT(*) FROM pesanan WHERE status = 'menunggu'")->fetchColumn();
$bln = $pdo->query("SELECT COUNT(*) n, COALESCE(SUM(harga),0) total FROM pesanan WHERE status = 'selesai' AND DATE_FORMAT(tanggal,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')")->fetch();
$jmlLayanan = (int)$pdo->query('SELECT COUNT(*) FROM layanan WHERE aktif = 1')->fetchColumn();

// 7 hari ke depan
$per = array_column($pdo->query("SELECT tanggal, COUNT(*) n FROM pesanan WHERE tanggal BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 6 DAY) AND status <> 'dibatalkan' GROUP BY tanggal")->fetchAll(), 'n', 'tanggal');
$bars = []; $max = 1;
for ($i = 0; $i < 7; $i++) {
    $d = date('Y-m-d', strtotime("+$i day"));
    $n = (int)($per[$d] ?? 0);
    $bars[] = [$d, $n]; $max = max($max, $n);
}
$next = $pdo->query("SELECT p.*, l.nama layanan FROM pesanan p JOIN layanan l ON l.id = p.id_layanan
    WHERE p.tanggal >= CURDATE() AND p.status IN ('menunggu','dikonfirmasi') ORDER BY p.tanggal, p.jam LIMIT 8")->fetchAll();

$judul = 'Dashboard';
require __DIR__ . '/_header.php';
?>
<div class="stat-grid">
  <div class="stat"><span class="ico">📅</span><div><b><?= $hariIni ?></b><small>Pesanan hari ini</small></div></div>
  <div class="stat warn"><span class="ico">⏳</span><div><b><?= $menunggu ?></b><small>Menunggu konfirmasi</small></div></div>
  <div class="stat"><span class="ico">✅</span><div><b><?= (int)$bln['n'] ?></b><small>Selesai bulan ini</small></div></div>
  <div class="stat gold"><span class="ico">💰</span><div><b><?= e(rupiah($bln['total'])) ?></b><small>Pendapatan bulan ini</small></div></div>
</div>

<div class="two-col">
  <section class="card">
    <h2>Pesanan 7 Hari ke Depan</h2>
    <div class="bars">
      <?php foreach ($bars as [$d, $n]): ?>
        <div class="bar"><span class="v"><?= $n ?></span><i style="height:<?= max(4, round($n / $max * 120)) ?>px"></i><small><?= e(substr(hari_indo($d), 0, 3)) ?><br><?= e(date('j/n', strtotime($d))) ?></small></div>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="card">
    <h2>Pesanan Mendatang</h2>
    <?php if ($next): ?>
      <ul class="list">
        <?php foreach ($next as $r): ?>
          <li><div><b><?= e($r['nama']) ?></b><br><small><?= e($r['layanan']) ?></small></div>
          <div class="r"><?= e(date('j M', strtotime($r['tanggal']))) ?> &middot; <?= e(substr($r['jam'], 0, 5)) ?><br><span class="badge <?= e($r['status']) ?>"><?= e(STATUS[$r['status']]) ?></span></div></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?><p class="muted">Belum ada pesanan mendatang.</p><?php endif; ?>
    <p><a class="btn small" href="pesanan.php">Kelola semua pesanan</a></p>
  </section>
</div>
<p class="muted small">Layanan aktif: <?= $jmlLayanan ?>. Pendapatan dihitung dari pesanan berstatus <b>Selesai</b> pada bulan berjalan.</p>
<?php require __DIR__ . '/_footer.php'; ?>
