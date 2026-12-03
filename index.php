<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'home';
$layanan = db()->query('SELECT * FROM layanan WHERE aktif = 1 ORDER BY kategori, populer DESC, harga')->fetchAll();
$kategori = array_values(array_unique(array_column($layanan, 'kategori')));
$namaSalon = st('nama_salon', 'Queen Salon');
$wa = st('whatsapp', '');
$ig = ltrim(st('instagram', ''), '@');
require __DIR__ . '/includes/public_header.php';
?>
<main>
<!-- HERO -->
<section class="hero" id="beranda">
  <div class="blob b1"></div><div class="blob b2"></div>
  <div class="container hero-grid">
    <div class="hero-text">
      <span class="eyebrow reveal">&#10024; Salon &amp; Make Up Studio</span>
      <h1 class="reveal">Tampil Cantik<br><span class="gold-text">Bak Seorang Ratu</span></h1>
      <p class="lead reveal"><?= e(st('tagline_panjang', 'Rasakan perawatan kecantikan eksklusif dari make up, hair styling, hingga perawatan tubuh. Pesan jadwalmu sekarang, tanpa antre dan tanpa ribet.')) ?></p>
      <div class="cta reveal">
        <a class="btn" href="#layanan">Pesan Sekarang</a>
        <a class="btn btn-outline" href="#tentang">Kenal Lebih Dekat</a>
      </div>
      <div class="stats reveal">
        <div><strong><?= count($layanan) ?>+</strong><span>Pilihan layanan</span></div>
        <div><strong><?= e(st('jam_buka', '09:00')) ?>&ndash;<?= e(st('jam_tutup', '18:00')) ?></strong><span>Jam buka</span></div>
        <div><strong>Online</strong><span>Booking mudah</span></div>
      </div>
    </div>
    <div class="hero-visual reveal">
      <div class="arch">
        <?= crown(120) ?>
        <p class="arch-title">Queen Salon</p>
        <p class="arch-sub">Beauty &bull; Elegance &bull; Confidence</p>
      </div>
      <div class="float-chip c1">&#128132; Make Up Profesional</div>
      <div class="float-chip c2">&#128135;&#8205;&#9792;&#65039; Hair Styling</div>
      <div class="float-chip c3">&#127800; Perawatan Tubuh</div>
    </div>
  </div>
</section>

<!-- TENTANG -->
<section class="section" id="tentang">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Tentang Kami</span>
      <h2>Informasi <span class="gold-text"><?= e($namaSalon) ?></span></h2>
      <div class="divider"><i></i><?= crown(18) ?><i></i></div>
    </div>
    <div class="about-grid">
      <div class="about-text reveal">
        <p><?= nl2br(e(st('tentang', 'Queen Salon hadir untuk membuat setiap pelanggan merasa istimewa. Kami menggabungkan keahlian make up artist dan penata rambut berpengalaman dengan suasana yang nyaman dan higienis.'))) ?></p>
        <ul class="ticks">
          <li>Produk kecantikan pilihan yang aman untuk kulit</li>
          <li>Tim berpengalaman dan ramah</li>
          <li>Alat selalu bersih dan higienis</li>
          <li>Booking online, jadwal jelas dan terkonfirmasi</li>
        </ul>
      </div>
      <div class="info-cards">
        <div class="info reveal"><span class="ico">&#128205;</span><div><h4>Alamat</h4><p><?= e(st('alamat', 'Alamat salon belum diatur.')) ?></p></div></div>
        <div class="info reveal"><span class="ico">&#128339;</span><div><h4>Jam Operasional</h4><p><?= e(st('hari_buka', 'Setiap hari')) ?>, <?= e(st('jam_buka', '09:00')) ?> &ndash; <?= e(st('jam_tutup', '18:00')) ?> WIB</p></div></div>
        <div class="info reveal"><span class="ico">&#128222;</span><div><h4>Kontak</h4><p><?= e(st('telepon', $wa)) ?><?= $wa !== '' ? ' (WhatsApp)' : '' ?></p></div></div>
        <?php if ($ig !== ''): ?>
        <div class="info reveal"><span class="ico">&#128247;</span><div><h4>Instagram</h4><p><a href="https://instagram.com/<?= e($ig) ?>" target="_blank" rel="noopener">@<?= e($ig) ?></a></p></div></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- LAYANAN -->
<section class="section alt" id="layanan">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Layanan &amp; Harga</span>
      <h2>Pilih <span class="gold-text">Perawatan Impianmu</span></h2>
      <div class="divider"><i></i><?= crown(18) ?><i></i></div>
      <p class="muted">Klik tombol <b>Pesan</b> pada layanan pilihanmu, lalu tentukan tanggal dan jam.</p>
    </div>

    <?php if ($layanan): ?>
    <div class="tabs reveal">
      <button class="tab active" data-kat="all" type="button">Semua</button>
      <?php foreach ($kategori as $k): ?>
        <button class="tab" data-kat="<?= e($k) ?>" type="button"><?= kat_icon($k) ?> <?= e($k) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="svc-grid">
      <?php foreach ($layanan as $l): ?>
      <article class="svc reveal" data-kat="<?= e($l['kategori']) ?>">
        <?php if ($l['populer']): ?><span class="ribbon">&#11088; Terlaris</span><?php endif; ?>
        <div class="svc-ico"><?= kat_icon($l['kategori']) ?></div>
        <span class="svc-kat"><?= e($l['kategori']) ?></span>
        <h3><?= e($l['nama']) ?></h3>
        <p class="svc-desc"><?= e($l['deskripsi']) ?></p>
        <div class="svc-foot">
          <div>
            <div class="price"><?= e(rupiah($l['harga'])) ?></div>
            <div class="dur">&#9201; &plusmn; <?= (int)$l['durasi'] ?> menit</div>
          </div>
          <button class="btn btn-sm book-btn" type="button"
            data-id="<?= (int)$l['id'] ?>" data-nama="<?= e($l['nama']) ?>"
            data-harga="<?= e(rupiah($l['harga'])) ?>" data-durasi="<?= (int)$l['durasi'] ?>">Pesan</button>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="center muted">Daftar layanan sedang disiapkan.</p>
    <?php endif; ?>
  </div>
</section>

<!-- CARA PESAN -->
<section class="section" id="cara">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Mudah &amp; Cepat</span>
      <h2>Cara <span class="gold-text">Memesan</span></h2>
      <div class="divider"><i></i><?= crown(18) ?><i></i></div>
    </div>
    <div class="steps">
      <div class="step reveal"><span class="num">1</span><h4>Pilih Layanan</h4><p>Lihat daftar layanan dan harga, lalu klik <b>Pesan</b>.</p></div>
      <div class="step reveal"><span class="num">2</span><h4>Tentukan Jadwal</h4><p>Pilih tanggal dan jam yang masih tersedia, isi nama dan nomor WhatsApp.</p></div>
      <div class="step reveal"><span class="num">3</span><h4>Dapatkan Kode</h4><p>Simpan kode pesanan. Kami akan mengonfirmasi lewat WhatsApp.</p></div>
      <div class="step reveal"><span class="num">4</span><h4>Datang &amp; Cantik</h4><p>Datang sesuai jadwal dan nikmati perawatanmu.</p></div>
    </div>
    <p class="center"><a class="btn btn-outline" href="cek.php">Sudah memesan? Cek status pesanan</a></p>
  </div>
</section>

<!-- KONTAK -->
<section class="section contact" id="kontak">
  <div class="container reveal">
    <div class="contact-card">
      <h2>Siap Tampil <span class="gold-text">Memukau?</span></h2>
      <p>Hubungi kami atau langsung pesan jadwalmu hari ini.</p>
      <div class="cta center">
        <a class="btn" href="#layanan">Pesan Sekarang</a>
        <?php if ($wa !== ''): ?>
          <a class="btn btn-outline light" target="_blank" rel="noopener" href="<?= e(wa_link($wa, 'Halo ' . $namaSalon . ', saya ingin bertanya.')) ?>">Chat WhatsApp</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
</main>

<!-- MODAL PESAN -->
<div class="modal" id="modal" aria-hidden="true">
  <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="mTitle">
    <button class="modal-close" id="mClose" type="button" aria-label="Tutup">&times;</button>
    <div id="formView">
      <div class="modal-head">
        <span class="eyebrow">Form Pemesanan</span>
        <h3 id="mTitle">Pesan Layanan</h3>
        <p class="m-price" id="mInfo"></p>
      </div>
      <form id="bookForm" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id_layanan" id="f_id">
        <input type="hidden" name="jam" id="f_jam">
        <div class="field"><label for="f_nama">Nama lengkap</label><input id="f_nama" name="nama" type="text" maxlength="60" required placeholder="Nama Anda"><small class="err" data-err="nama"></small></div>
        <div class="field"><label for="f_hp">Nomor WhatsApp</label><input id="f_hp" name="hp" type="tel" inputmode="tel" required placeholder="08xxxxxxxxxx"><small class="err" data-err="hp"></small></div>
        <div class="field"><label for="f_tanggal">Tanggal</label><input id="f_tanggal" name="tanggal" type="date" required><small class="err" data-err="tanggal"></small></div>
        <div class="field"><label>Jam</label><div class="slots" id="slots"><p class="muted small">Pilih tanggal untuk melihat jam yang tersedia.</p></div><small class="err" data-err="jam"></small></div>
        <div class="field"><label for="f_catatan">Catatan (opsional)</label><textarea id="f_catatan" name="catatan" rows="2" maxlength="200" placeholder="Contoh: tema make up, jumlah orang, dll."></textarea></div>
        <div class="err-box" id="errBox" hidden></div>
        <button class="btn btn-block" type="submit" id="submitBtn">Kirim Pesanan</button>
      </form>
    </div>
    <div id="okView" hidden>
      <div class="ok-badge">&#10003;</div>
      <h3>Pesanan Terkirim!</h3>
      <p class="muted">Simpan kode pesanan Anda:</p>
      <div class="kode" id="okKode"></div>
      <div class="ok-sum" id="okSum"></div>
      <p class="small muted">Kami akan mengonfirmasi lewat WhatsApp. Anda juga bisa mengecek status di menu <a href="cek.php">Cek Pesanan</a>.</p>
      <a class="btn btn-block" id="okWa" target="_blank" rel="noopener" href="#">Kirim Konfirmasi via WhatsApp</a>
      <button class="btn btn-outline btn-block" type="button" id="okClose">Selesai</button>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/public_footer.php'; ?>
