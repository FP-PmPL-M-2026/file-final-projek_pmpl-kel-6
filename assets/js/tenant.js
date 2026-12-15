/* ==========================================================
   Interaksi halaman TENANT
   Laporan dan omzet baru disimpan di browser (localStorage)
   sampai nanti dihubungkan ke server.
   ========================================================== */
(() => {
  const page = document.body.dataset.page;
  const baca = (kunci) => {
    try { return JSON.parse(localStorage.getItem(kunci)) || []; } catch { return []; }
  };
  const simpan = (kunci, data) => {
    try { localStorage.setItem(kunci, JSON.stringify(data)); return true; } catch { return false; }
  };
  const laporan = baca('rk_laporan');

  /* ---------- Iuran & pembayaran ---------- */
  const TAGIHAN = 350000;
  const bayar = bacaBayar();
  const STATUS = {
    menunggu: ['s-kuning', 'Menunggu verifikasi'],
    lunas: ['s-hijau', 'Lunas'],
    ditolak: ['s-merah', 'Ditolak']
  };
  if (['iuran', 'kios', 'bayar-iuran'].includes(page)) pantauBayar();

  if (bayar) {
    const [kelas, teks] = STATUS[bayar.status];
    $$('[data-status-iuran]').forEach((el) => {
      el.textContent = teks;
      el.className = `badge-s ${kelas}`;
    });
    const tombol = $('#btnBayar');
    if (tombol) {
      if (bayar.status === 'menunggu') tombol.innerHTML = '<i class="bi bi-clock"></i> Lihat status pembayaran';
      if (bayar.status === 'ditolak') tombol.innerHTML = '<i class="bi bi-arrow-repeat"></i> Bayar ulang';
      if (bayar.status === 'lunas') tombol.classList.add('tw-hidden');
    }
    if (page === 'iuran' && bayar.status === 'lunas') {
      $('#riwayatBaru').classList.remove('tw-hidden');
      $('#riwayatBaru').innerHTML = `
        <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5">
          <span class="ikon-kotak"><i class="bi bi-receipt"></i></span>
          <span class="tw-flex-1"><strong class="tw-block tw-text-[13px]">Juni 2026</strong><span class="tw-block tw-text-[11px] tw-text-redup">${rupiah(bayar.nominal)} · ${tanggal(bayar.tgl)} · ${aman(bayar.metode)}</span></span>
          <span class="badge-s s-hijau">Lunas</span>
        </div>`;
    }
  }

  const formBayar = $('#formBayar');
  if (formBayar) {
    const { nominal, bukti } = formBayar.elements;
    // GANTI dengan data asli pengelola
    const PETUNJUK = {
      'Transfer bank': ['Rekening bank pengelola (contoh)', 'Nama bank · nomor rekening · atas nama pengelola. Transfer sesuai nominal, lalu unggah buktinya.'],
      'E-wallet': ['E-wallet pengelola (contoh)', 'Nama dompet digital · nomor akun pengelola. Kirim sesuai nominal, lalu unggah buktinya.'],
      Tunai: ['Bayar tunai', 'Kirim pengajuan ini, lalu serahkan uang ke pengelola dan tunjukkan kode pembayarannya.']
    };

    function tampilkanHasil(b) {
      const tunai = b.metode === 'Tunai', lunas = b.status === 'lunas';
      formBayar.classList.add('tw-hidden');
      $('#hasilBayar').classList.replace('tw-hidden', 'tw-flex');
      $('#hasilBadge').textContent = STATUS[b.status][1];
      $('#hasilBadge').className = `badge-s ${STATUS[b.status][0]}`;
      $('#hasilJudul').textContent = lunas ? 'Pembayaran lunas' : tunai ? 'Serahkan uang ke pengelola' : 'Pembayaran terkirim';
      $('#hasilPesan').textContent = lunas ? 'Pengelola sudah mengonfirmasi pembayaran iuran Anda.'
        : tunai ? 'Tunjukkan kode di bawah saat menyerahkan uang. Iuran dinyatakan lunas setelah pengelola mengonfirmasi.'
        : 'Pengelola akan memeriksa bukti Anda sebelum iuran dinyatakan lunas.';
      $('#btnBatalBayar').classList.toggle('tw-hidden', lunas);
      const rincian = [['Kode', b.kode], ['Nominal', rupiah(b.nominal)], ['Metode', b.metode]];
      if (b.bukti) rincian.push(['Bukti', b.bukti.nama]);
      $('#hasilRincian').innerHTML = rincian.map(([k, v]) =>
        `<dt class="tw-font-normal tw-text-redup">${k}</dt><dd class="tw-m-0 tw-break-all tw-text-right tw-font-bold">${aman(v)}</dd>`).join('');
    }
    if (bayar && bayar.status !== 'ditolak') tampilkanHasil(bayar);
    if (bayar?.status === 'ditolak') {
      $('#infoTolak').classList.remove('tw-hidden');
      $('#alasanTolak').textContent = 'Alasan: ' + bayar.alasan;
    }

    const metodeDipilih = () => $('input[name="metode"]:checked', formBayar)?.value;

    formBayar.addEventListener('change', (e) => {
      if (e.target.name !== 'metode') return;
      const m = e.target.value, tunai = m === 'Tunai';
      $('#salahMetode').classList.add('tw-hidden');
      $('#petunjuk').classList.remove('tw-hidden');
      [$('#petunjukJudul').textContent, $('#petunjukIsi').textContent] = PETUNJUK[m];
      // Bukti hanya diminta untuk cashless
      $('#kolomBukti').classList.toggle('tw-hidden', tunai);
      bukti.disabled = tunai;
      bukti.required = !tunai;
      bukti.value = '';
      bukti.classList.remove('is-invalid');
    });

    function cekNominal() {
      const n = keAngka(nominal.value);
      const pesan = !n ? 'Isi nominal pembayaran.' : n !== TAGIHAN ? 'Iuran harus dibayar penuh: Rp350.000.' : '';
      $('#salahNominal').textContent = pesan;
      nominal.classList.toggle('is-invalid', !!pesan);
      return !pesan;
    }
    function cekBukti() {
      if (bukti.disabled) return true;
      const f = bukti.files[0];
      const pesan = !f ? 'Unggah bukti pembayaran.'
        : !['image/jpeg', 'image/png', 'application/pdf'].includes(f.type) ? 'File harus JPG, PNG, atau PDF.'
        : f.size > 2 * 1024 * 1024 ? 'Ukuran file maksimal 2 MB.' : '';
      $('#salahBukti').textContent = pesan;
      bukti.classList.toggle('is-invalid', !!pesan);
      return !pesan;
    }
    const bacaFile = (f) => new Promise((ok, gagal) => {
      const r = new FileReader();
      r.onload = () => ok({ nama: f.name, ukuran: f.size, isi: r.result });
      r.onerror = gagal;
      r.readAsDataURL(f);
    });
    nominal.addEventListener('input', () => nominal.classList.remove('is-invalid'));
    bukti.addEventListener('change', cekBukti);
    $('#btnPenuh').addEventListener('click', () => {
      nominal.value = TAGIHAN.toLocaleString('id-ID');
      nominal.classList.remove('is-invalid');
    });

    formBayar.addEventListener('submit', async (e) => {
      e.preventDefault();
      const metode = metodeDipilih();
      $('#salahMetode').classList.toggle('tw-hidden', !!metode);
      const nominalOk = cekNominal(), buktiOk = cekBukti();
      if (!nominalOk) return nominal.focus();
      if (!metode) return $('#mTransfer').focus();
      if (!buktiOk) return bukti.focus();

      let lampiran = null;
      try { if (!bukti.disabled) lampiran = await bacaFile(bukti.files[0]); }
      catch { return notif('File bukti tidak bisa dibaca. Pilih ulang filenya.'); }

      const data = {
        kode: 'IUR-0626-12', kios: 'A-12', tenant: 'Dapur Sari', periode: 'Juni 2026',
        tgl: '2026-06-15', // mengikuti tanggal pada data contoh
        nominal: TAGIHAN, metode, bukti: lampiran, status: 'menunggu', alasan: ''
      };
      if (!simpanBayar(data)) return notif('Pengajuan tidak bisa disimpan. Coba file yang lebih kecil.');
      $('#infoTolak').classList.add('tw-hidden');
      tampilkanHasil(data);
      window.scrollTo({ top: 0 });
    });

    $('#btnBatalBayar').addEventListener('click', () => {
      // Cek ulang: bisa saja admin sudah memutuskan
      if (bacaBayar()?.status === 'menunggu') simpanBayar(null);
      location.reload();
    });
  }

  // Kios saya: jumlah laporan aktif
  if (page === 'kios' && laporan.length) {
    $('#jmlLaporan').textContent = `${laporan.length + 1} laporan`;
    $('#statusLaporan').textContent = 'Sedang ditangani';
  }

  // Daftar laporan: tambahkan laporan baru di atas
  if (page === 'laporan') {
    laporan.forEach((l) => {
      $('#daftarAktif').insertAdjacentHTML('afterbegin', `
        <article class="kartu tw-p-3.5">
          <div class="tw-flex tw-items-center tw-justify-between"><span class="tw-text-[11px] tw-font-bold tw-text-redup">${aman(l.id)}</span><span class="badge-s s-biru">Menunggu</span></div>
          <h3 class="tw-mt-2 tw-text-base tw-break-words">${aman(l.judul)}</h3>
          <p class="tw-text-[11px] tw-text-redup">${aman(l.jenis)} · ${tanggal(l.tgl, 'long')}</p>
          <a href="status-perbaikan.html?id=${encodeURIComponent(l.id)}" class="tw-mt-2 tw-block tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-pt-2 tw-text-xs tw-font-bold tw-text-hutan">Lihat status perbaikan <i class="bi bi-arrow-right"></i></a>
        </article>`);
    });
  }

  // Buat laporan
  const formLaporan = $('#formLaporan');
  formLaporan?.addEventListener('submit', (e) => {
    e.preventDefault();
    $$('input.form-control, textarea', formLaporan).forEach((el) => (el.value = el.value.trim()));
    formLaporan.classList.add('was-validated');
    if (!formLaporan.checkValidity()) return $(':invalid', formLaporan)?.focus();

    const data = Object.fromEntries(new FormData(formLaporan));
    data.id = 'LP-0' + (28 + laporan.length);
    data.tgl = '2026-06-15'; // mengikuti tanggal pada data contoh
    if (!simpan('rk_laporan', [...laporan, data])) return notif('Laporan tidak bisa disimpan di browser ini.');
    location.href = 'laporan.html';
  });

  // Detail laporan baru (status-perbaikan.html?id=LP-028)
  if (page === 'status-perbaikan') {
    const id = new URLSearchParams(location.search).get('id');
    const l = laporan.find((x) => x.id === id);
    if (l) {
      $('#dLabel').textContent = `${l.jenis} · ${l.id}`;
      $('#dJudul').textContent = l.judul;
      $('#dDeskripsi').textContent = l.deskripsi;
      $('#dBarang').textContent = l.barang;
      $('#dIkon').className = 'bi bi-box';
      $('#dStatus').textContent = 'Menunggu';
      $('#dStatus').className = 'badge-s s-biru';
      $('#riwayatStatus').innerHTML = `
        <div class="kartu tw-flex tw-items-center tw-gap-3 tw-p-3.5">
          <span class="ikon-kotak"><i class="bi bi-send"></i></span>
          <span><strong class="tw-block tw-text-[13px]">Laporan terkirim</strong><span class="tw-text-[11px] tw-text-redup">${tanggal(l.tgl, 'long')} · Menunggu diterima pengelola.</span></span>
        </div>`;
    }
  }

  // Omzet
  const formOmzet = $('#formOmzet');
  if (formOmzet) {
    const data = new Map([['2026-06-12', 1250000], ['2026-06-13', 1250000], ['2026-06-14', 1450000]]);
    baca('rk_omzet').forEach(([t, n]) => data.set(t, n));

    const tampilkan = () => {
      const urut = [...data].sort((a, b) => b[0].localeCompare(a[0]));
      $('#totalOmzet').textContent = rupiah(urut.reduce((s, [, n]) => s + n, 0));
      $('#jmlCatatan').textContent = `Dari ${urut.length} catatan harian`;
      $('#riwayatOmzet').innerHTML = urut.slice(0, 7).map(([t, n], i) => `
        <div class="tw-flex tw-justify-between tw-py-2 tw-text-xs ${i ? 'tw-border-0 tw-border-t tw-border-solid tw-border-garis' : ''}">
          <span class="tw-text-redup">${tanggal(t, 'long')}</span><strong>${rupiah(n)}</strong>
        </div>`).join('');
    };
    tampilkan();

    formOmzet.addEventListener('submit', (e) => {
      e.preventDefault();
      formOmzet.classList.add('was-validated');
      if (!formOmzet.checkValidity()) return;
      const { tgl, total } = formOmzet.elements;
      const n = keAngka(total.value);
      if (!n) return notif('Total penjualan harus lebih dari 0.');
      const diperbarui = data.has(tgl.value);
      data.set(tgl.value, n);
      const tersimpan = simpan('rk_omzet', [...data]);
      tampilkan();
      total.value = '';
      formOmzet.classList.remove('was-validated');
      notif(!tersimpan ? 'Tercatat, tetapi tidak bisa disimpan di browser ini.'
        : diperbarui ? 'Omzet tanggal tersebut diperbarui.' : 'Omzet disimpan.');
    });
  }
})();
