(function () {
  const $ = (s, r) => (r || document).querySelector(s);
  const $$ = (s, r) => Array.from((r || document).querySelectorAll(s));

  // Navigasi mobile
  const nav = $('#nav'), burger = $('#burger');
  if (burger && nav) burger.addEventListener('click', () => nav.classList.toggle('open'));
  $$('#nav a').forEach(a => a.addEventListener('click', () => nav && nav.classList.remove('open')));

  // Header berubah saat scroll
  const header = $('.site-header');
  const onScroll = () => header && header.classList.toggle('scrolled', window.scrollY > 10);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Animasi muncul
  let io = null;
  if ('IntersectionObserver' in window) {
    io = new IntersectionObserver(entries => {
      entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.12 });
  }
  $$('.reveal').forEach(el => io ? io.observe(el) : el.classList.add('in'));

  // Filter kategori layanan
  $$('.tab').forEach(t => t.addEventListener('click', () => {
    $$('.tab').forEach(x => x.classList.remove('active'));
    t.classList.add('active');
    const k = t.dataset.kat;
    $$('.svc').forEach(c => c.classList.toggle('hide', k !== 'all' && c.dataset.kat !== k));
  }));

  // ===== Modal pemesanan =====
  const modal = $('#modal');
  if (!modal) return;
  const form = $('#bookForm'), formView = $('#formView'), okView = $('#okView');
  const fId = $('#f_id'), fJam = $('#f_jam'), fTgl = $('#f_tanggal'), slotsBox = $('#slots');
  const errBox = $('#errBox'), submitBtn = $('#submitBtn');

  const pad = n => String(n).padStart(2, '0');
  const todayStr = () => { const d = new Date(); return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); };
  const plus90 = () => { const d = new Date(); d.setDate(d.getDate() + 90); return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); };

  function clearErrors() {
    $$('.err', form).forEach(x => x.textContent = '');
    errBox.hidden = true; errBox.textContent = '';
  }
  function showErrors(errors, msg) {
    clearErrors();
    let shown = false;
    if (errors) Object.keys(errors).forEach(k => {
      const el = $('[data-err="' + k + '"]', form);
      if (el) { el.textContent = errors[k]; shown = true; }
    });
    if (!shown || msg) { errBox.textContent = msg || 'Terjadi kesalahan.'; errBox.hidden = false; }
  }

  function openModal(d) {
    form.reset(); clearErrors();
    formView.hidden = false; okView.hidden = true;
    fId.value = d.id; fJam.value = '';
    $('#mTitle').textContent = d.nama;
    $('#mInfo').textContent = d.harga + '  •  ± ' + d.durasi + ' menit';
    fTgl.min = todayStr(); fTgl.max = plus90(); fTgl.value = '';
    slotsBox.innerHTML = '<p class="muted small">Pilih tanggal untuk melihat jam yang tersedia.</p>';
    modal.classList.add('open'); modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('noscroll');
    setTimeout(() => $('#f_nama').focus(), 50);
  }
  function closeModal() {
    modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('noscroll');
  }

  $$('.book-btn').forEach(b => b.addEventListener('click', () => openModal(b.dataset)));
  $('#mClose').addEventListener('click', closeModal);
  $('#okClose').addEventListener('click', closeModal);
  modal.addEventListener('mousedown', e => { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('open')) closeModal(); });

  async function loadSlots() {
    fJam.value = '';
    if (!fTgl.value) return;
    slotsBox.innerHTML = '<p class="muted small">Memuat jadwal…</p>';
    try {
      const r = await fetch('slots.php?tanggal=' + encodeURIComponent(fTgl.value), { cache: 'no-store' });
      const j = await r.json();
      if (!j.ok) { slotsBox.innerHTML = '<p class="muted small">' + (j.msg || 'Tanggal tidak valid.') + '</p>'; return; }
      if (!j.slots.some(s => s.ok)) { slotsBox.innerHTML = '<p class="muted small">Tidak ada jam tersedia pada tanggal ini. Silakan pilih tanggal lain.</p>'; return; }
      slotsBox.innerHTML = '';
      j.slots.forEach(s => {
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'chip'; b.disabled = !s.ok;
        b.innerHTML = s.jam + (s.ok ? '<small>' + (s.sisa <= 1 ? 'sisa 1' : 'tersedia') + '</small>' : '<small>penuh</small>');
        b.addEventListener('click', () => {
          $$('.chip', slotsBox).forEach(c => c.classList.remove('sel'));
          b.classList.add('sel'); fJam.value = s.jam;
          const e = $('[data-err="jam"]', form); if (e) e.textContent = '';
        });
        slotsBox.appendChild(b);
      });
    } catch (err) {
      slotsBox.innerHTML = '<p class="muted small">Gagal memuat jadwal. Periksa koneksi Anda.</p>';
    }
  }
  fTgl.addEventListener('change', loadSlots);

  form.addEventListener('submit', async ev => {
    ev.preventDefault();
    clearErrors();
    const local = {};
    if (!$('#f_nama').value.trim()) local.nama = 'Nama wajib diisi.';
    if (!$('#f_hp').value.trim()) local.hp = 'Nomor WhatsApp wajib diisi.';
    if (!fTgl.value) local.tanggal = 'Pilih tanggal.';
    if (!fJam.value) local.jam = 'Pilih jam.';
    if (Object.keys(local).length) { showErrors(local); return; }

    submitBtn.disabled = true; const old = submitBtn.textContent; submitBtn.textContent = 'Mengirim…';
    try {
      const r = await fetch('pesan.php', { method: 'POST', body: new FormData(form) });
      const j = await r.json();
      if (!j.ok) {
        showErrors(j.errors || null, j.errors ? '' : j.msg);
        if (j.errors && j.errors.jam) loadSlots();
      } else {
        $('#okKode').textContent = j.kode;
        $('#okSum').innerHTML = '<b>' + j.ringkas.layanan + '</b><br>' + j.ringkas.tanggal + ' &middot; ' + j.ringkas.jam + '<br>Harga: ' + j.ringkas.harga;
        const wa = $('#okWa');
        if (j.wa) { wa.href = j.wa; wa.hidden = false; } else { wa.hidden = true; }
        formView.hidden = true; okView.hidden = false;
        modal.querySelector('.modal-box').scrollTop = 0;
      }
    } catch (err) {
      showErrors(null, 'Gagal mengirim pesanan. Periksa koneksi lalu coba lagi.');
    } finally {
      submitBtn.disabled = false; submitBtn.textContent = old;
    }
  });
})();
