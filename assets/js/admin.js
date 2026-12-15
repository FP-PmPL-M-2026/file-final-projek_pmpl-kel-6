/* ==========================================================
   Interaksi halaman ADMIN
   Data masih contoh (belum ke server), perubahan hilang saat
   halaman dimuat ulang.
   ========================================================== */
(() => {
  const page = document.body.dataset.page;
  const panel = $('#panel');
  const tbody = $('#isiTabel');
  let baris = $('#isiTabel tr.dipilih');

  $$('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));

  const badge = (kelas, teks, ikon) =>
    `<span class="badge-s ${kelas}"><i class="bi bi-${ikon}"></i> ${aman(teks)}</span>`;
  const ubahAngka = (id, delta) => { const el = $('#' + id); el.textContent = Number(el.textContent) + delta; };
  const tutupModal = (el) => bootstrap.Modal.getInstance(el)?.hide();

  /* ---------- Cari & filter tabel ---------- */
  const kunciFilter = {
    'kios-tenant': 'status', 'persentase-iuran': 'jenis', 'pembayaran-iuran': 'status',
    inventaris: 'lokasi', 'perawatan-barang': 'status', 'buku-kas': 'jenis'
  }[page];

  function saring() {
    if (!$('#cari')) return;
    const q = $('#cari').value.trim().toLowerCase();
    const f = $('#filter').value;
    let tampil = 0;
    $$('tr[data-row]', tbody).forEach((tr) => {
      const cocok = tr.textContent.toLowerCase().includes(q) && (!f || tr.dataset[kunciFilter] === f);
      tr.hidden = !cocok;
      if (cocok) tampil++;
    });
    $('#kosong').classList.toggle('tw-hidden', tampil > 0);
  }
  $('#cari')?.addEventListener('input', saring);
  $('#filter')?.addEventListener('change', saring);

  /* ---------- Pilih baris -> isi panel kanan ---------- */
  function pilih(tr) {
    $$('tr', tbody).forEach((x) => x.classList.toggle('dipilih', x === tr));
    baris = tr;
    isiPanel[page]?.(tr.dataset);
  }
  tbody?.addEventListener('click', (e) => {
    const tr = e.target.closest('tr[data-row]');
    if (!tr) return;
    pilih(tr);
    // Pada layar laptop kecil panel berada di bawah tabel
    if (e.target.closest('.aksi') && window.innerWidth < 1280) panel.scrollIntoView({ behavior: 'smooth' });
  });

  function tambahBaris(data, html) {
    const tr = document.createElement('tr');
    tr.setAttribute('data-row', '');
    Object.assign(tr.dataset, data);
    tr.innerHTML = html;
    tbody.prepend(tr);
    pilih(tr);
    saring();
  }
  const sel = (utama, sub) => `<td><span class="utama">${aman(utama)}</span><span class="sub">${aman(sub)}</span></td>`;
  const tombol = (teks, ikon = 'chevron-right') =>
    `<td class="text-end"><button type="button" class="aksi">${teks} <i class="bi bi-${ikon}"></i></button></td>`;

  const isiPanel = {};
  const F = panel?.elements;

  /* ---------- Dasbor ---------- */
  $('#bulanDasbor')?.addEventListener('change', (e) => {
    const [nilai, bulan] = e.target.value.split('|');
    $('#totalIuran').textContent = rupiah(Number(nilai));
    $('#notaBulan').textContent = `total penerimaan ${bulan} 2026`;
  });

  /* ---------- Kios & Tenant ---------- */
  const statusKios = (s) => s === 'Aktif' ? badge('s-hijau', 'Aktif', 'check2') : badge('s-abu', 'Nonaktif', 'dash');
  const barisKios = (d) => sel(d.nama, d.kode) + `<td>${aman(d.pemilik)}</td><td>${aman(d.zona)}</td><td>${statusKios(d.status)}</td>` +
    (d.status === 'Aktif' ? tombol('Edit', 'pencil') : tombol('Detail'));

  isiPanel['kios-tenant'] = (d) => {
    ['nama', 'pemilik', 'kode', 'zona', 'status'].forEach((k) => (F[k].value = d[k]));
    $('#tarifAktif').textContent = d.tarif;
    $('#panelBadge').innerHTML = badge(d.status === 'Aktif' ? 's-hijau' : 's-abu', `${d.kode} · ${d.status}`, d.status === 'Aktif' ? 'check2' : 'dash');
    $('#btnStatus').innerHTML = d.status === 'Aktif' ? '<i class="bi bi-dash-lg"></i> Nonaktifkan' : '<i class="bi bi-check2"></i> Aktifkan';
  };

  function simpanKios(status) {
    if (!panel.reportValidity()) return;
    const lama = baris.dataset.status;
    Object.assign(baris.dataset, {
      nama: F.nama.value, pemilik: F.pemilik.value, kode: F.kode.value, zona: F.zona.value, status
    });
    if (lama !== status) {
      ubahAngka('jmlAktif', status === 'Aktif' ? 1 : -1);
      ubahAngka('jmlNonaktif', status === 'Aktif' ? -1 : 1);
    }
    baris.innerHTML = barisKios(baris.dataset);
    pilih(baris); saring();
    notif(`Data kios ${baris.dataset.kode} disimpan.`);
  }

  if (page === 'kios-tenant') {
    panel.addEventListener('submit', (e) => { e.preventDefault(); simpanKios(F.status.value); });
    $('#btnStatus').addEventListener('click', () => simpanKios(baris.dataset.status === 'Aktif' ? 'Nonaktif' : 'Aktif'));
    $('#modalTambah form').addEventListener('submit', (e) => {
      e.preventDefault();
      const data = { ...Object.fromEntries(new FormData(e.target)), status: 'Aktif', tarif: '5% · Tarif global' };
      tambahBaris(data, barisKios(data));
      ubahAngka('jmlTotal', 1); ubahAngka('jmlAktif', 1);
      e.target.reset(); tutupModal($('#modalTambah'));
      notif(`Kios ${data.kode} ditambahkan.`);
    });
  }

  /* ---------- Persentase Iuran ---------- */
  if (page === 'persentase-iuran') {
    let tarifGlobal = '5';
    const valid = (v) => { const n = Number(v.replace(',', '.')); return n > 0 && n <= 100; };
    const barisTarif = (d) => sel(d.nama, d.kode) +
      `<td>${d.jenis === 'khusus' ? badge('s-biru', 'Tarif khusus', 'calendar') : badge('s-abu', 'Tarif global', 'dash')}</td>` +
      `<td class="angka">${aman(d.tarif)}%</td><td>${tanggal(d.mulai)}</td>` + tombol('Edit', 'pencil');

    isiPanel[page] = (d) => {
      F.tenant.value = `${d.kode} · ${d.nama}`;
      F.tarif.value = d.tarif;
      F.mulai.value = d.mulai;
      $('#btnHapus').disabled = d.jenis !== 'khusus';
    };
    F.tenant.addEventListener('change', () =>
      pilih($(`tr[data-kode="${F.tenant.value.split(' · ')[0]}"]`, tbody)));

    function setJenis(jenis) {
      if (baris.dataset.jenis === jenis) return;
      baris.dataset.jenis = jenis;
      ubahAngka('jmlKhusus', jenis === 'khusus' ? 1 : -1);
      ubahAngka('jmlGlobal', jenis === 'khusus' ? -1 : 1);
    }
    panel.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!panel.reportValidity()) return;
      if (!valid(F.tarif.value)) return notif('Persentase harus lebih dari 0 dan maksimal 100.');
      setJenis('khusus');
      Object.assign(baris.dataset, { tarif: F.tarif.value.replace('.', ','), mulai: F.mulai.value });
      baris.innerHTML = barisTarif(baris.dataset);
      pilih(baris); saring();
      notif(`Tarif khusus ${baris.dataset.nama} disimpan.`);
    });
    $('#btnHapus').addEventListener('click', () => {
      setJenis('global');
      baris.dataset.tarif = tarifGlobal;
      baris.innerHTML = barisTarif(baris.dataset);
      pilih(baris); saring();
      notif(`${baris.dataset.nama} kembali memakai tarif global.`);
    });
    $('#btnTambahKhusus').addEventListener('click', () => {
      const tr = $('tr[data-jenis="global"]', tbody);
      if (tr) pilih(tr);
      F.tarif.focus(); F.tarif.select();
      notif('Pilih tenant, isi persentase, lalu simpan.');
    });
    $('#modalGlobal form').addEventListener('submit', (e) => {
      e.preventDefault();
      const v = e.target.elements.global.value;
      if (!valid(v)) return notif('Persentase harus lebih dari 0 dan maksimal 100.');
      tarifGlobal = v.replace('.', ',');
      $('#tarifGlobal').textContent = $('#tarifGlobalPanel').textContent = tarifGlobal + '%';
      $$('tr[data-jenis="global"]', tbody).forEach((tr) => {
        tr.dataset.tarif = tarifGlobal;
        tr.innerHTML = barisTarif(tr.dataset);
      });
      pilih(baris); tutupModal($('#modalGlobal'));
      notif('Tarif global diperbarui.');
    });
  }

  /* ---------- Pembayaran Iuran ---------- */
  if (page === 'pembayaran-iuran') {
    const S = {
      menunggu: ['s-kuning', 'Menunggu Verifikasi', 'clock'],
      lunas: ['s-hijau', 'Lunas', 'check2'],
      ditolak: ['s-merah', 'Ditolak', 'x-lg']
    };
    isiPanel[page] = (d) => {
      $('#panelBadge').innerHTML = badge(...S[d.status]);
      $('#dTenant').textContent = `${d.kode} · ${d.nama}`;
      $('#dNominal').textContent = rupiah(Number(d.nominal));
      $('#dFile').textContent = `bukti-iuran-${d.kode.replace('-', '')}-mei.pdf`;
      F.alasan.value = d.alasan || '';
      F.alasan.classList.remove('is-invalid');
      const selesai = d.status !== 'menunggu';
      F.alasan.disabled = $('#btnLunas').disabled = $('#btnTolak').disabled = selesai;
      $$('.aksi', tbody).forEach((b) => b.classList.remove('aksi-solid'));
      $('.aksi', baris).classList.add('aksi-solid');
    };
    function putuskan(status) {
      const d = baris.dataset;
      if (status === 'ditolak' && !F.alasan.value.trim()) {
        F.alasan.classList.add('is-invalid'); F.alasan.focus(); return;
      }
      d.status = status;
      d.alasan = status === 'ditolak' ? F.alasan.value.trim() : '';
      ubahAngka('jmlTunggu', -1);
      if (status === 'ditolak') ubahAngka('jmlTolak', 1);
      else $('#totalIuran').textContent = rupiah(keAngka($('#totalIuran').textContent) + Number(d.nominal));
      baris.innerHTML = sel(d.nama, d.kode) + `<td>${d.tanggal}</td><td class="angka">${rupiah(Number(d.nominal))}</td><td>${badge(...S[status])}</td>` + tombol('Detail');
      pilih(baris); saring();
      notif(status === 'lunas' ? `Pembayaran ${d.nama} ditandai lunas.` : `Bukti ${d.nama} ditolak.`);
    }
    $('#btnLunas').addEventListener('click', () => putuskan('lunas'));
    $('#btnTolak').addEventListener('click', () => putuskan('ditolak'));
    F.alasan.addEventListener('input', () => F.alasan.classList.remove('is-invalid'));
    $('#modalBukti form').addEventListener('submit', (e) => { e.preventDefault(); tutupModal($('#modalBukti')); });

    // Unduh rekap pemasukan (CSV) berisi pembayaran lunas yang ada di tabel
    $('#btnRekap').addEventListener('click', () => {
      const data = [['Kios', 'Tenant', 'Tanggal', 'Nominal']];
      $$('tr[data-status="lunas"]', tbody).forEach(({ dataset: d }) => data.push([d.kode, d.nama, d.tanggal + ' 2026', d.nominal]));
      const csv = data.map((r) => r.map((c) => `"${c}"`).join(',')).join('\n');
      const a = document.createElement('a');
      a.href = URL.createObjectURL(new Blob(['﻿' + csv], { type: 'text/csv' }));
      a.download = 'rekap-pemasukan-mei-2026.csv';
      a.click();
      URL.revokeObjectURL(a.href);
    });

    // Dibuka dari dasbor: ?kios=B-03
    const kode = new URLSearchParams(location.search).get('kios');
    const tr = $$('tr[data-row]', tbody).find((x) => x.dataset.kode === kode);
    if (tr) pilih(tr);
  }

  /* ---------- Inventaris ---------- */
  if (page === 'inventaris') {
    const K = { Baik: ['s-hijau', 'check2'], 'Perlu Servis': ['s-kuning', 'clock'], Rusak: ['s-merah', 'x-lg'] };
    const kondisi = (k) => badge(K[k][0], k, K[k][1]);
    const barisAset = (d) => sel(d.nama, d.kode) + `<td>${aman(d.lokasi)}</td><td>${aman(d.kategori)}</td><td>${kondisi(d.kondisi)}</td>` + tombol('Kelola');
    let nomor = 113;

    isiPanel[page] = (d) => {
      ['nama', 'kategori', 'kondisi'].forEach((k) => (F[k].value = d[k]));
      $('#dLokasi').textContent = d.lokasi;
      $('#dPj').textContent = d.pj;
      $('#panelBadge').innerHTML = badge(K[d.kondisi][0], `${d.kode} · ${d.kondisi}`, K[d.kondisi][1]);
    };
    function segarkan() { baris.innerHTML = barisAset(baris.dataset); pilih(baris); saring(); }

    panel.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!panel.reportValidity()) return;
      const lama = baris.dataset.kondisi === 'Baik', baru = F.kondisi.value === 'Baik';
      if (lama !== baru) { ubahAngka('jmlBaik', baru ? 1 : -1); ubahAngka('jmlServis', baru ? -1 : 1); }
      Object.assign(baris.dataset, { nama: F.nama.value, kategori: F.kategori.value, kondisi: F.kondisi.value });
      segarkan();
      notif(`Aset ${baris.dataset.kode} diperbarui.`);
    });
    $('#btnPindah').addEventListener('click', () => {
      const tujuan = F.tujuan.value;
      if (tujuan === baris.dataset.lokasi) return notif('Aset sudah berada di lokasi tersebut.');
      const pj = { 'Kios A-07': 'Nasi Daun Jeruk', 'Kios B-03': 'Kopi Sudut', 'Kios C-02': 'Sate Bara' }[tujuan] || 'Pengelola';
      Object.assign(baris.dataset, { lokasi: tujuan, pj });
      segarkan();
      notif(`${baris.dataset.nama} dipindahkan ke ${tujuan}.`);
    });
    $('#modalTambah form').addEventListener('submit', (e) => {
      e.preventDefault();
      const data = { ...Object.fromEntries(new FormData(e.target)), kode: 'INV-' + nomor++, kondisi: 'Baik', pj: 'Pengelola' };
      tambahBaris(data, barisAset(data));
      ubahAngka('jmlAset', 1); ubahAngka('jmlBaik', 1);
      e.target.reset(); tutupModal($('#modalTambah'));
      notif(`Aset ${data.kode} ditambahkan.`);
    });
  }

  /* ---------- Perawatan Barang ---------- */
  if (page === 'perawatan-barang') {
    const P = {
      'Laporan baru': ['s-kuning', 'clock'], Terjadwal: ['s-biru', 'calendar'],
      Dikerjakan: ['s-kuning', 'clock'], Selesai: ['s-hijau', 'check2']
    };
    let nomor = 19;
    const barisRawat = (d) => sel(d.nama, `${d.kode} · ${d.aset}`) +
      `<td>${aman(d.lokasi)}</td><td>${d.tgl ? tanggal(d.tgl) : 'Belum dijadwal'}</td><td>${badge(P[d.status][0], d.status, P[d.status][1])}</td>` +
      tombol(d.status === 'Selesai' ? 'Detail' : 'Tinjau');

    isiPanel[page] = (d) => {
      $('#panelBadge').innerHTML = badge(P[d.status][0], `${d.kode} · ${d.status}`, P[d.status][1]);
      $('#dAset').textContent = `${d.nama} · ${d.aset}`;
      $('#dDesc').textContent = d.desc;
      F.tgl.value = d.tgl || '2026-06-02';
      F.status.value = d.status === 'Laporan baru' ? 'Terjadwal' : d.status;
      F.biaya.value = Number(d.biaya) ? Number(d.biaya).toLocaleString('id-ID') : '0';
    };
    function hitung(lama, baru) {
      if (lama === baru) return;
      if (lama === 'Laporan baru') ubahAngka('jmlBaru', -1);
      if (lama === 'Terjadwal') ubahAngka('jmlJadwal', -1);
      if (baru === 'Terjadwal') ubahAngka('jmlJadwal', 1);
    }
    panel.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!panel.reportValidity()) return;
      const d = baris.dataset;
      const biaya = keAngka(F.biaya.value);
      $('#totalBiaya').textContent = rupiah(keAngka($('#totalBiaya').textContent) + biaya - Number(d.biaya));
      hitung(d.status, F.status.value);
      Object.assign(d, { tgl: F.tgl.value, status: F.status.value, biaya });
      baris.innerHTML = barisRawat(d);
      pilih(baris); saring();
      notif(`Tindak lanjut ${d.kode} disimpan.`);
    });
    $('#modalTambah form').addEventListener('submit', (e) => {
      e.preventDefault();
      const form = Object.fromEntries(new FormData(e.target));
      const [nama, aset] = form.aset.split(' · ');
      const data = { ...form, nama, aset, kode: 'PRW-0' + nomor++, status: 'Terjadwal', biaya: 0 };
      tambahBaris(data, barisRawat(data));
      ubahAngka('jmlJadwal', 1);
      e.target.reset(); tutupModal($('#modalTambah'));
      notif(`Servis ${nama} dijadwalkan.`);
    });
  }

  /* ---------- Buku Kas ---------- */
  if (page === 'buku-kas') {
    let nomor = 19;
    $('#modalTambah form').addEventListener('submit', (e) => {
      e.preventDefault();
      const d = Object.fromEntries(new FormData(e.target));
      const n = keAngka(d.nominal);
      if (!n) return notif('Nominal harus lebih dari 0.');
      const keluar = keAngka($('#totalKeluar').textContent) + n;
      const bersih = keAngka($('#totalMasuk').textContent) - keluar;
      $('#totalKeluar').textContent = $('#pKeluar').textContent = rupiah(keluar);
      $('#totalBersih').textContent = $('#pBersih').textContent = rupiah(bersih);
      tambahBaris({ jenis: 'keluar' }, sel(d.nama, d.lokasi) +
        `<td>${Number(d.tgl.slice(8))} Mei</td><td>${badge('s-merah', 'Pengeluaran', 'dash')}</td><td>OPR-0${nomor++}</td>` +
        `<td class="text-end tw-font-bold !tw-text-[#94392a]">−${rupiah(n)}</td>`);
      $('#rincian').insertAdjacentHTML('afterbegin',
        `<li class="tw-flex tw-justify-between tw-border-0 tw-border-b tw-border-solid tw-border-garis tw-py-2"><span class="tw-text-redup">${aman(d.nama)}</span><strong>${rupiah(n)}</strong></li>`);
      $('#rincian').lastElementChild.remove();
      e.target.reset(); tutupModal($('#modalTambah'));
      notif('Pengeluaran dicatat.');
    });
    panel.addEventListener('submit', (e) => e.preventDefault());
  }

  // Cegah panel terkirim lewat tombol Enter pada halaman pembayaran
  if (page === 'pembayaran-iuran') panel.addEventListener('submit', (e) => e.preventDefault());

  // Samakan kondisi awal panel dengan baris terpilih
  if (baris && isiPanel[page]) isiPanel[page](baris.dataset);
})();
