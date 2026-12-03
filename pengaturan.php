<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();
$err = [];

$fields = [
    'nama_salon'      => ['Nama salon', 'text'],
    'tagline'         => ['Tagline', 'text'],
    'tagline_panjang' => ['Kalimat pembuka di beranda', 'textarea'],
    'tentang'         => ['Tentang salon', 'textarea'],
    'alamat'          => ['Alamat', 'textarea'],
    'telepon'         => ['Nomor telepon (tampilan)', 'text'],
    'whatsapp'        => ['Nomor WhatsApp (format 62xxxxxxxxxx)', 'text'],
    'instagram'       => ['Instagram (tanpa @)', 'text'],
    'hari_buka'       => ['Hari buka (teks)', 'text'],
    'jam_buka'        => ['Jam buka', 'time'],
    'jam_tutup'       => ['Jam tutup', 'time'],
    'kapasitas'       => ['Kapasitas pesanan per jam', 'number'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $in = [];
    foreach ($fields as $k => $_) $in[$k] = trim($_POST[$k] ?? '');
    if ($in['nama_salon'] === '') $err['nama_salon'] = 'Nama salon wajib diisi.';
    $in['whatsapp'] = preg_replace('/\D/', '', $in['whatsapp']);
    if ($in['whatsapp'] !== '' && !preg_match('/^62[0-9]{8,14}$/', $in['whatsapp'])) $err['whatsapp'] = 'Gunakan format 62 diikuti nomor, contoh 6281234567890.';
    $in['instagram'] = ltrim($in['instagram'], '@');
    if (!preg_match('/^\d{2}:\d{2}$/', $in['jam_buka']) || !preg_match('/^\d{2}:\d{2}$/', $in['jam_tutup'])) $err['jam_buka'] = 'Jam tidak valid.';
    elseif ((int)substr($in['jam_buka'], 0, 2) >= (int)substr($in['jam_tutup'], 0, 2)) $err['jam_buka'] = 'Jam tutup harus lebih besar dari jam buka.';
    if (!ctype_digit($in['kapasitas']) || (int)$in['kapasitas'] < 1 || (int)$in['kapasitas'] > 20) $err['kapasitas'] = 'Isi angka 1-20.';
    if (!$err) {
        $up = $pdo->prepare('INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)');
        foreach ($in as $k => $v) $up->execute([$k, $v]);
        flash('ok', 'Info salon disimpan.');
        redirect('pengaturan.php');
    }
    $cur = $in;
} else {
    $cur = [];
    foreach ($fields as $k => $_) $cur[$k] = st($k, '');
}

$judul = 'Info Salon';
require __DIR__ . '/_header.php';
?>
<section class="card">
  <p class="muted">Informasi ini tampil di halaman depan website. Jam buka/tutup dan kapasitas menentukan pilihan jam saat pelanggan memesan.</p>
  <form method="post" class="form-grid" novalidate>
    <?= csrf_field() ?>
    <?php foreach ($fields as $k => [$label, $type]): ?>
      <label class="<?= $type === 'textarea' ? 'full' : '' ?>"><?= e($label) ?>
        <?php if ($type === 'textarea'): ?>
          <textarea name="<?= e($k) ?>" rows="3"><?= e($cur[$k]) ?></textarea>
        <?php else: ?>
          <input type="<?= e($type) ?>" name="<?= e($k) ?>" value="<?= e($cur[$k]) ?>" <?= $type === 'number' ? 'min="1" max="20"' : '' ?>>
        <?php endif; ?>
        <?= isset($err[$k]) ? '<small class="error">' . e($err[$k]) . '</small>' : '' ?>
      </label>
    <?php endforeach; ?>
    <div class="full"><button class="btn" type="submit">Simpan</button></div>
  </form>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
