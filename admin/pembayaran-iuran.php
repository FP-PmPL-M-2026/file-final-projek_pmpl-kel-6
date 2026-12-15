<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Pembayaran Iuran · Food Court Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="admin" data-page="pembayaran-iuran">

  <!-- Pemberitahuan: halaman admin tidak tersedia di HP/tablet kecil -->
  <div class="hanya-desktop tw-min-h-screen tw-flex-col tw-items-center tw-justify-center tw-gap-3 tw-bg-gelap tw-p-8 tw-text-center tw-text-white">
    <i class="bi bi-laptop tw-text-6xl tw-text-lime"></i>
    <h2 class="tw-text-xl">Panel admin hanya untuk desktop</h2>
    <p class="tw-max-w-xs tw-text-sm tw-text-white/70">Buka halaman ini di komputer, laptop, atau MacBook dengan lebar layar minimal 1024 px.</p>
  </div>

  <div class="app-admin tw-flex tw-min-h-screen">
    <!-- Sidebar -->
    <aside class="tw-sticky tw-top-0 tw-flex tw-h-screen tw-w-[210px] tw-shrink-0 tw-flex-col tw-overflow-y-auto tw-bg-gelap tw-p-4 tw-text-white xl:tw-w-[236px]">
      <div class="tw-flex tw-items-center tw-gap-3 tw-px-2 tw-py-4">
        <span class="tw-grid tw-h-10 tw-w-10 tw-place-items-center tw-rounded-[10px] tw-bg-lime tw-text-lg tw-text-gelap"><i class="bi bi-shop"></i></span>
        <div><div class="tw-text-lg tw-font-bold tw-leading-tight">Food Court</div><div class="tw-text-[9px] tw-font-semibold tw-tracking-[.14em] tw-text-white/60">PANEL PENGELOLA</div></div>
      </div>
      <p class="tw-mb-3 tw-mt-6 tw-px-3 tw-text-[10px] tw-font-bold tw-tracking-[.14em] tw-text-white/50">MENU UTAMA</p>
      <nav class="nav-admin tw-flex tw-flex-col tw-gap-1">
          <a href="dasbor.php"><i class="bi bi-grid"></i>Dasbor</a>
          <a href="kios-tenant.php" ><i class="bi bi-shop"></i>Kios &amp; Tenant</a>
          <a href="persentase-iuran.php"><i class="bi bi-percent"></i>Persentase Iuran</a>
          <a href="pembayaran-iuran.php"class="aktif" aria-current="page"><i class="bi bi-wallet2"></i>Pembayaran Iuran</a>
          <a href="inventaris.php"><i class="bi bi-box"></i>Inventaris</a>
          <a href="perawatan-barang.php"><i class="bi bi-wrench"></i>Perawatan Barang</a>
          <a href="buku-kas.php"><i class="bi bi-journal-text"></i>Buku Kas</a>
      </nav>
      <div class="tw-mt-auto tw-rounded-lg tw-bg-white/10 tw-p-3">
        <div class="tw-text-[10px] tw-font-bold tw-tracking-[.12em] tw-text-lime">AKSES ADMIN</div>
        <div class="tw-text-xs">Pengelola Food Court</div>
      </div>
    </aside>

    <div class="tw-min-w-0 tw-flex-1">
      <header class="tw-flex tw-h-[61px] tw-items-center tw-justify-between tw-bg-white tw-px-5 xl:tw-px-8">
        <div class="tw-text-redup">Ruang kerja <span class="tw-mx-2">/</span> <strong class="tw-text-tinta">Pembayaran Iuran</strong></div>
        <span class="badge-s s-hijau tw-py-2"><i class="bi bi-shield-check"></i> Administrator</span>
      </header>
      <main class="tw-mx-auto tw-flex tw-max-w-[1600px] tw-flex-col tw-gap-4 tw-p-5 xl:tw-px-8 xl:tw-py-6">
        <section class="hero tw-flex tw-items-center tw-justify-between tw-gap-4 tw-px-7 tw-py-5">
          <div>
            <p class="tw-text-[11px] tw-font-bold tw-tracking-[.14em] tw-text-lime">MODUL ADMIN &nbsp;/&nbsp; 03</p>
            <h1 class="tw-text-[34px] tw-leading-tight">Pembayaran Iuran</h1>
            <p class="tw-mt-1 tw-text-sm tw-text-white/85">Tinjau bukti pembayaran tenant dan rekap penerimaan iuran.</p>
          </div>
          <button type="button" class="btn btn-lime tw-shrink-0" id="btnRekap"><i class="bi bi-download"></i> Rekap pemasukan</button>
        </section>
        <section class="tw-grid tw-grid-cols-3 tw-gap-4">
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Menunggu verifikasi</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlTunggu">6</p>
            <p class="tw-text-xs tw-text-redup">Bukti belum diperiksa</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Iuran terverifikasi</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="totalIuran">Rp12.450.000</p>
            <p class="tw-text-xs tw-text-redup">Penerimaan Mei 2026</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Bukti ditolak</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlTolak">1</p>
            <p class="tw-text-xs tw-text-redup">Tidak tercatat sebagai pemasukan</p>
          </article>
        </section>
        <section class="tw-grid tw-grid-cols-1 tw-gap-4 xl:tw-grid-cols-[minmax(0,1fr)_350px] 2xl:tw-grid-cols-[minmax(0,1fr)_374px]">
          <div class="kartu tw-min-w-0 tw-p-4">
            <h2 class="tw-text-xl">Daftar pembayaran</h2>
            <p class="tw-mb-3 tw-text-redup">Periksa pengajuan dan status iuran tenant.</p>
            <div class="tw-mb-3 tw-flex tw-gap-2">
              <div class="input-group tw-flex-1">
                <span class="input-group-text tw-bg-white"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="cari" placeholder="Cari tenant atau tagihan" aria-label="Cari tenant atau tagihan">
              </div><select class="form-select tw-w-auto" id="filter" aria-label="Filter status"><option value="">Semua status</option><option value="menunggu">Menunggu</option><option value="lunas">Lunas</option><option value="ditolak">Ditolak</option></select><select class="form-select tw-w-auto" id="periode" aria-label="Periode"><option value="mei">Mei 2026</option></select>
            </div>
            <div class="table-responsive">
              <table class="table tabel">
                <thead><tr><th>Kios / Tenant</th><th>Tanggal</th><th>Nominal</th><th>Status</th><th class="text-end">Tindakan</th></tr></thead>
                <tbody id="isiTabel">
                  <tr data-row data-nama="Nasi Daun Jeruk" data-kode="A-07" data-tanggal="28 Mei" data-nominal="875000" data-status="menunggu" data-alasan="" class="dipilih"><td><span class="utama">Nasi Daun Jeruk</span><span class="sub">A-07</span></td><td>28 Mei</td><td class="angka">Rp875.000</td><td><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Menunggu Verifikasi</span></td><td class="text-end"><button type="button" class="aksi aksi-solid">Verifikasi <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Kopi Sudut" data-kode="B-03" data-tanggal="27 Mei" data-nominal="640000" data-status="menunggu" data-alasan=""><td><span class="utama">Kopi Sudut</span><span class="sub">B-03</span></td><td>27 Mei</td><td class="angka">Rp640.000</td><td><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Menunggu Verifikasi</span></td><td class="text-end"><button type="button" class="aksi ">Verifikasi <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Bakmi Pojok" data-kode="A-12" data-tanggal="26 Mei" data-nominal="920000" data-status="lunas" data-alasan=""><td><span class="utama">Bakmi Pojok</span><span class="sub">A-12</span></td><td>26 Mei</td><td class="angka">Rp920.000</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Lunas</span></td><td class="text-end"><button type="button" class="aksi ">Detail <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Sate Bara" data-kode="C-02" data-tanggal="25 Mei" data-nominal="1150000" data-status="lunas" data-alasan=""><td><span class="utama">Sate Bara</span><span class="sub">C-02</span></td><td>25 Mei</td><td class="angka">Rp1.150.000</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Lunas</span></td><td class="text-end"><button type="button" class="aksi ">Detail <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Ayam Bakar Rasa" data-kode="C-04" data-tanggal="24 Mei" data-nominal="710000" data-status="ditolak" data-alasan="Nominal pada bukti tidak sesuai."><td><span class="utama">Ayam Bakar Rasa</span><span class="sub">C-04</span></td><td>24 Mei</td><td class="angka">Rp710.000</td><td><span class="badge-s s-merah"><i class="bi bi-x-lg"></i> Ditolak</span></td><td class="text-end"><button type="button" class="aksi ">Detail <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Dapur Sambal" data-kode="A-09" data-tanggal="23 Mei" data-nominal="530000" data-status="menunggu" data-alasan=""><td><span class="utama">Dapur Sambal</span><span class="sub">A-09</span></td><td>23 Mei</td><td class="angka">Rp530.000</td><td><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Menunggu Verifikasi</span></td><td class="text-end"><button type="button" class="aksi ">Verifikasi <i class="bi bi-chevron-right"></i></button></td></tr>
                </tbody>
              </table>
            </div>
            <p class="tw-hidden tw-py-8 tw-text-center tw-text-redup" id="kosong">Tidak ada data yang cocok.</p>
            <div class="tw-mt-3 tw-flex tw-items-center tw-justify-between tw-text-[11px] tw-text-redup">
              <span>Menampilkan 6 pengajuan · Periode Mei 2026</span>
              <div class="btn-group btn-group-sm" aria-label="Halaman">
                <button class="btn btn-garis" disabled aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <button class="btn btn-garis active">1</button>
                <button class="btn btn-garis" disabled aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
              </div>
            </div>
          </div>
          <form class="kartu tw-flex tw-flex-col tw-gap-3 tw-p-4" id="panel" novalidate>
            <div><div id="panelBadge"><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Menunggu Verifikasi</span></div>
              <h2 class="tw-mt-2 tw-text-xl">Verifikasi bukti</h2>
              <p class="tw-text-redup">Periksa lampiran sebelum mengesahkan iuran.</p></div>
            <dl class="tw-m-0 tw-grid tw-grid-cols-[auto_1fr] tw-gap-y-1 tw-rounded-lg tw-bg-kertas tw-p-3">
              <dt class="tw-font-normal tw-text-redup">Tenant</dt><dd class="tw-m-0 tw-text-right tw-font-bold" id="dTenant">A-07 · Nasi Daun Jeruk</dd>
              <dt class="tw-font-normal tw-text-redup">Periode iuran</dt><dd class="tw-m-0 tw-text-right tw-font-bold">Mei 2026</dd>
              <dt class="tw-font-normal tw-text-redup">Nominal diajukan</dt><dd class="tw-m-0 tw-text-right tw-font-bold" id="dNominal">Rp875.000</dd>
            </dl>
            <div><p class="form-label">Lampiran bukti bayar</p>
              <button type="button" class="btn btn-garis tw-flex tw-w-full tw-items-center tw-gap-3 tw-text-left" data-bs-toggle="modal" data-bs-target="#modalBukti">
                <span class="ikon-kotak"><i class="bi bi-file-earmark-text"></i></span>
                <span class="tw-flex-1"><span class="tw-block tw-font-bold tw-text-tinta" id="dFile">bukti-iuran-A07-mei.pdf</span><span class="tw-text-[11px] tw-font-normal tw-text-redup">PDF · 248 KB</span></span>
                <i class="bi bi-chevron-right"></i>
              </button></div>
            <div><label class="form-label" for="alasan">Alasan penolakan</label>
              <textarea class="form-control" id="alasan" name="alasan" rows="2" placeholder="Isi alasan jika bukti harus ditolak."></textarea>
              <div class="invalid-feedback">Alasan wajib diisi untuk menolak bukti.</div></div>
            <div class="tw-mt-auto tw-grid tw-grid-cols-2 tw-gap-2 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-pt-3">
              <button type="button" class="btn btn-bahaya" id="btnTolak"><i class="bi bi-x-lg"></i> Tolak bukti</button><button type="button" class="btn btn-hutan" id="btnLunas"><i class="bi bi-check2"></i> Tandai lunas</button>
            </div>
          </form>
        </section>
        <aside class="tw-flex tw-items-center tw-gap-3 tw-rounded-xl tw-bg-[#ecf4ea] tw-p-4">
          <span class="ikon-kotak"><i class="bi bi-info-circle"></i></span>
          <div><p class="tw-font-bold">Pencatatan penerimaan</p><p class="tw-text-xs tw-text-redup">Hanya pembayaran berstatus Lunas yang masuk ke Buku Kas. Alasan penolakan ditampilkan kepada tenant.</p></div>
        </aside>
      </main>
    </div>
  </div>
  <div class="modal fade" id="modalBukti" tabindex="-1" aria-labelledby="modalBuktiJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content">
        <div class="modal-header"><h2 class="modal-title tw-text-lg" id="modalBuktiJudul">Pratinjau bukti bayar</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body tw-flex tw-flex-col tw-gap-3"><div class="tw-rounded-lg tw-border-2 tw-border-dashed tw-border-garis tw-p-8 tw-text-center tw-text-redup"><i class="bi bi-file-earmark-pdf tw-text-4xl"></i><p>Contoh pratinjau. File asli akan tampil setelah terhubung ke server.</p></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-hutan">Selesai</button></div>
      </form>
    </div>
  </div>
  <div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="toast" class="toast text-bg-dark border-0" role="status"><div class="toast-body"></div></div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/common.js"></script>
  <script src="../assets/js/admin.js"></script>
</body>
</html>
