/* Fungsi bantu yang dipakai halaman admin dan tenant */
const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

// Format angka ke Rupiah: 1250000 -> "Rp1.250.000"
const rupiah = (n) => (n < 0 ? '−' : '') + 'Rp' + Math.abs(n).toLocaleString('id-ID');

// Ambil angka saja dari teks: "Rp1.250.000" -> 1250000
const keAngka = (teks) => Number(String(teks).replace(/\D/g, '')) || 0;

// Amankan teks dari pengguna sebelum dimasukkan ke HTML
const aman = (teks) => String(teks).replace(/[&<>"']/g, (c) =>
  ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

// "2026-06-02" -> "2 Jun 2026"
const tanggal = (iso, bulan = 'short') => new Date(iso + 'T00:00:00')
  .toLocaleDateString('id-ID', { day: 'numeric', month: bulan, year: 'numeric' });

// Notifikasi singkat (Bootstrap Toast)
function notif(pesan) {
  const el = $('#toast');
  if (!el) return;
  $('.toast-body', el).textContent = pesan;
  bootstrap.Toast.getOrCreateInstance(el, { delay: 3000 }).show();
}

// Input nominal otomatis diberi titik ribuan
document.addEventListener('input', (e) => {
  if (!e.target.matches('[data-rupiah]')) return;
  const n = keAngka(e.target.value);
  e.target.value = n ? n.toLocaleString('id-ID') : '';
});

/* Pengajuan pembayaran iuran: dipakai bersama halaman tenant dan admin.
   Sementara disimpan di localStorage (satu browser yang sama). Saat server
   sudah ada, cukup ganti isi dua fungsi ini dengan panggilan API. */
const KUNCI_BAYAR = 'rk_bayar';
function bacaBayar() {
  try {
    const d = JSON.parse(localStorage.getItem(KUNCI_BAYAR));
    return d && d.status ? d : null;
  } catch { return null; }
}
function simpanBayar(data) {
  try {
    if (data) localStorage.setItem(KUNCI_BAYAR, JSON.stringify(data));
    else localStorage.removeItem(KUNCI_BAYAR);
    return true;
  } catch { return false; }
}
// Muat ulang jika data berubah dari tab lain (misalnya admin memverifikasi)
function pantauBayar() {
  window.addEventListener('storage', (e) => { if (e.key === KUNCI_BAYAR) location.reload(); });
}
