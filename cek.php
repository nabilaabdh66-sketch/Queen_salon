<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'cek';
$title = 'Cek Pesanan - ' . st('nama_salon', 'Queen Salon');
$kode = strtoupper(trim($_GET['kode'] ?? ''));
$hp = trim($_GET['hp'] ?? '');
$hasil = null;
$pesan = '';
if ($kode !== '' || $hp !== '') {
    $q = db()->prepare('SELECT p.*, l.nama AS layanan FROM pesanan p JOIN layanan l ON l.id = p.id_layanan WHERE p.kode = ?');
    $q->execute([$kode]);
    $row = $q->fetch();
    if ($row && normalize_hp($hp) === $row['hp']) $hasil = $row;
    else $pesan = 'Pesanan tidak ditemukan. Periksa kembali kode dan nomor WhatsApp Anda.';
}
require __DIR__ . '/includes/public_header.php';
?>
<main class="page-pad">
  <div class="container narrow">
    <div class="section-head">
      <span class="eyebrow">Status Pesanan</span>
      <h2>Cek <span class="gold-text">Pesanan</span></h2>
      <div class="divider"><i></i><?= crown(18) ?><i></i></div>
    </div>
    <form class="card-form" method="get">
      <div class="field"><label for="kode">Kode pesanan</label><input id="kode" name="kode" value="<?= e($kode) ?>" placeholder="Contoh: QS1A2B3C" required></div>
      <div class="field"><label for="hp">Nomor WhatsApp saat memesan</label><input id="hp" name="hp" value="<?= e($hp) ?>" placeholder="08xxxxxxxxxx" required></div>
      <button class="btn btn-block" type="submit">Cek Status</button>
    </form>
    <?php if ($pesan): ?><div class="err-box"><?= e($pesan) ?></div><?php endif; ?>
    <?php if ($hasil): ?>
      <div class="result">
        <div class="result-head"><span class="kode"><?= e($hasil['kode']) ?></span><span class="badge <?= e($hasil['status']) ?>"><?= e(STATUS[$hasil['status']]) ?></span></div>
        <dl>
          <dt>Nama</dt><dd><?= e($hasil['nama']) ?></dd>
          <dt>Layanan</dt><dd><?= e($hasil['layanan']) ?></dd>
          <dt>Jadwal</dt><dd><?= e(hari_indo($hasil['tanggal'])) ?>, <?= e(tgl_indo($hasil['tanggal'])) ?> &middot; <?= e(substr($hasil['jam'], 0, 5)) ?> WIB</dd>
          <dt>Harga</dt><dd><?= e(rupiah($hasil['harga'])) ?></dd>
          <?php if ($hasil['catatan'] !== ''): ?><dt>Catatan</dt><dd><?= e($hasil['catatan']) ?></dd><?php endif; ?>
        </dl>
        <?php if ($hasil['status'] === 'menunggu'): ?><p class="muted small">Pesanan Anda sedang menunggu konfirmasi dari kami.</p><?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/includes/public_footer.php'; ?>
