// JS ringan: pencarian baris, modal tambah/ubah, konfirmasi, dan chart (Chart.js).
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const rp = v => 'Rp' + Number(v).toLocaleString('id-ID');

// Cari: sembunyikan baris yang tidak cocok
document.getElementById('q')?.addEventListener('input', e => {
  const q = e.target.value.toLowerCase();
  $$('[data-row]').forEach(r => r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none');
});

// Modal: reset untuk tambah, isi untuk ubah
const modal = document.getElementById('formModal');
if (modal) {
  const form = modal.querySelector('form'), title = document.getElementById('formTitle');
  const today = new Date().toISOString().slice(0, 10);
  document.getElementById('btnAdd')?.addEventListener('click', () => {
    form.reset(); form.elements.id.value = ''; title.textContent = 'Tambah data';
    $$('input[type=date]', form).forEach(i => i.value = today);
  });
  $$('[data-edit]').forEach(b => b.addEventListener('click', () => {
    const d = JSON.parse(b.dataset.edit); title.textContent = 'Ubah data'; form.reset();
    form.elements.id.value = d.id;
    for (const [k, v] of Object.entries(d)) if (k !== 'id' && form.elements[k]) form.elements[k].value = v ?? '';
  }));
}

// Konfirmasi hapus & prompt nominal
$$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
$$('form[data-prompt]').forEach(f => f.addEventListener('submit', e => {
  if (!f.dataset.prompt) return;
  const v = prompt(f.dataset.prompt, f.dataset.default || '');
  if (v === null) return e.preventDefault();
  f.elements.value.value = v;
}));

// Chart
const C = window.CHARTS || {};
const PINK = '#d81b6a', ROSE = '#e48fbf', PLUM = '#6a0f45';
const PALETTE = [PINK, ROSE, PLUM, '#f2b5d2', '#9c2b66', '#c9798f'];
const money = { callbacks: { label: c => `${c.dataset.label ?? c.label}: ${rp(c.parsed.y ?? c.parsed)}` } };
const base = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' }, tooltip: money } };
const axis = { y: { ticks: { callback: v => Math.abs(v) >= 1e6 ? (v / 1e6) + ' jt' : v } } };
function draw(id, make) {
  const el = document.getElementById(id);
  if (el && C[id]) new Chart(el, make(C[id]));
}
draw('chartCashflow', d => ({ type: 'bar', data: { labels: d.labels, datasets: [
  { label: 'Pemasukan', data: d.income, backgroundColor: PINK }, { label: 'Pengeluaran', data: d.expense, backgroundColor: ROSE },
  { type: 'line', label: 'Selisih', data: d.net, borderColor: PLUM, backgroundColor: PLUM, tension: .3 }] }, options: { ...base, scales: axis } }));
draw('chartCategory', d => ({ type: 'doughnut', data: { labels: d.labels, datasets: [{ data: d.values, backgroundColor: PALETTE }] }, options: base }));
draw('chartInvoice', d => ({ type: 'pie', data: { labels: d.labels, datasets: [{ data: d.values, backgroundColor: PALETTE }] }, options: base }));
draw('chartProject', d => ({ type: 'bar', data: { labels: d.labels, datasets: [
  { label: 'Nilai kontrak', data: d.contract, backgroundColor: PLUM }, { label: 'Dana diterima', data: d.received, backgroundColor: PINK }, { label: 'Biaya proyek', data: d.expense, backgroundColor: ROSE }] },
  options: { ...base, scales: axis } }));
