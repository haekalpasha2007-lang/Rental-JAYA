// Sidebar responsif
const sidebar = document.getElementById('sidebar'), overlay = document.getElementById('overlay');
document.getElementById('burger').addEventListener('click', () => { sidebar.classList.toggle('open'); overlay.classList.toggle('show'); });
overlay.addEventListener('click', () => { sidebar.classList.remove('open'); overlay.classList.remove('show'); });

// Alert hilang otomatis
document.querySelectorAll('.alert').forEach(a => setTimeout(() => a.remove(), 5000));

// Konfirmasi hapus / aksi
document.querySelectorAll('form[data-confirm]').forEach(f =>
  f.addEventListener('submit', ev => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));

// Validasi form
function setError(input, msg) {
  const field = input.closest('.field'); if (!field) return;
  field.classList.add('invalid');
  let err = field.querySelector('.err');
  if (!err) { err = document.createElement('div'); err.className = 'err'; field.appendChild(err); }
  err.textContent = msg;
}
function clearError(input) { const f = input.closest('.field'); if (f) f.classList.remove('invalid'); }

function validateInput(input) {
  clearError(input);
  const v = input.value.trim();
  if (input.required && v === '') { setError(input, 'Kolom ini wajib diisi.'); return false; }
  if (v === '') return true;
  if (input.dataset.pattern && !new RegExp('^' + input.dataset.pattern + '$').test(v)) { setError(input, input.dataset.msg || 'Format tidak valid.'); return false; }
  if (input.type === 'number') {
    const n = parseFloat(v);
    if (input.min !== '' && n < parseFloat(input.min)) { setError(input, 'Nilai minimal ' + input.min + '.'); return false; }
    if (input.max !== '' && n > parseFloat(input.max)) { setError(input, 'Nilai maksimal ' + input.max + '.'); return false; }
  }
  return true;
}

document.querySelectorAll('form.validate').forEach(form => {
  form.noValidate = true;
  const fields = form.querySelectorAll('input:not([type=hidden]), select, textarea');
  fields.forEach(i => { i.addEventListener('blur', () => validateInput(i)); i.addEventListener('input', () => clearError(i)); });
  form.addEventListener('submit', ev => {
    let ok = true;
    fields.forEach(i => { if (!validateInput(i)) ok = false; });
    const a = form.querySelector('[name=tanggal_sewa]'), b = form.querySelector('[name=tanggal_kembali]');
    if (a && b && a.value && b.value && b.value < a.value) { setError(b, 'Tanggal kembali tidak boleh sebelum tanggal sewa.'); ok = false; }
    if (!ok) { ev.preventDefault(); const first = form.querySelector('.invalid input, .invalid select, .invalid textarea'); if (first) first.focus(); }
  });
});

// Hanya angka untuk input dengan data-digits
document.querySelectorAll('input[data-digits]').forEach(i =>
  i.addEventListener('input', () => { i.value = i.value.replace(/\D/g, ''); }));

// Estimasi biaya sewa
const fKend = document.getElementById('id_kendaraan'), tS = document.getElementById('tanggal_sewa'), tK = document.getElementById('tanggal_kembali'), est = document.getElementById('estimasi');
function hitung() {
  if (!fKend || !est) return;
  const opt = fKend.options[fKend.selectedIndex], harga = parseFloat(opt?.dataset.harga || 0);
  if (!harga || !tS.value || !tK.value || tK.value < tS.value) { est.textContent = '-'; return; }
  const hari = Math.max(1, Math.round((new Date(tK.value) - new Date(tS.value)) / 86400000));
  est.textContent = hari + ' hari × Rp ' + harga.toLocaleString('id-ID') + ' = Rp ' + (hari * harga).toLocaleString('id-ID');
}
[fKend, tS, tK].forEach(el => el && el.addEventListener('change', hitung));

// Info sisa tagihan pada form pembayaran
const selSewa = document.getElementById('id_penyewaan'), inJumlah = document.getElementById('jumlah_bayar'), infoSisa = document.getElementById('info_sisa');
if (selSewa) selSewa.addEventListener('change', () => {
  const sisa = parseFloat(selSewa.options[selSewa.selectedIndex]?.dataset.sisa || 0);
  infoSisa.textContent = sisa ? 'Sisa tagihan: Rp ' + sisa.toLocaleString('id-ID') : '';
  if (sisa) { inJumlah.value = sisa; inJumlah.max = sisa; }
});

// Pencarian tabel
const cari = document.getElementById('cari');
if (cari) cari.addEventListener('input', () => {
  const q = cari.value.toLowerCase();
  document.querySelectorAll('table tbody tr').forEach(tr => { tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none'; });
});
