<?php $namaSalon = st('nama_salon', 'Queen Salon'); $wa = st('whatsapp', ''); ?>
<footer class="site-footer">
  <div class="container foot">
    <div class="brand light"><?= crown(30) ?><span><?= e($namaSalon) ?></span></div>
    <p><?= e(st('tagline', 'Tampil Cantik Bak Ratu')) ?></p>
    <p class="small">&copy; <?= date('Y') ?> <?= e($namaSalon) ?>. Semua hak dilindungi. &middot; <a href="cek.php">Cek Pesanan</a> &middot; <a href="admin/login.php">Admin</a></p>
  </div>
</footer>
<?php if ($wa !== ''): ?>
<a class="wa-float" href="<?= e(wa_link($wa, 'Halo ' . $namaSalon . ', saya ingin bertanya.')) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp">
  <span class="wa-ico" aria-hidden="true">💬</span>
</a>
<?php endif; ?>
<script src="assets/js/main.js"></script>
</body>
</html>
