    </main>
  </div>
</div>
<script>
const mb = document.getElementById('menuBtn'), sb = document.getElementById('sidebar');
if (mb && sb) mb.addEventListener('click', () => sb.classList.toggle('open'));
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', ev => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));
document.querySelectorAll('select[data-autosubmit]').forEach(s => s.addEventListener('change', () => s.form.submit()));
</script>
</body>
</html>
