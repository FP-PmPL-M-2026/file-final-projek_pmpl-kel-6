<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Buku Kas · Food Court Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="admin" data-page="buku-kas">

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
          <a href="pembayaran-iuran.php"><i class="bi bi-wallet2"></i>Pembayaran Iuran</a>
          <a href="inventaris.php"><i class="bi bi-box"></i>Inventaris</a>
          <a href="perawatan-barang.php"><i class="bi bi-wrench"></i>Perawatan Barang</a>
          <a href="buku-kas.php"class="aktif" aria-current="page"><i class="bi bi-journal-text"></i>Buku Kas</a>
      </nav>
      <div class="tw-mt-auto tw-rounded-lg tw-bg-white/10 tw-p-3">
        <div class="tw-text-[10px] tw-font-bold tw-tracking-[.12em] tw-text-lime">AKSES ADMIN</div>
        <div class="tw-text-xs">Pengelola Food Court</div>
      </div>
    </aside>

    <div class="tw-min-w-0 tw-flex-1">
      <header class="tw-flex tw-h-[61px] tw-items-center tw-justify-between tw-bg-white tw-px-5 xl:tw-px-8">
        <div class="tw-text-redup">Ruang kerja <span class="tw-mx-2">/</span> <strong class="tw-text-tinta">Buku Kas</strong></div>
        <span class="badge-s s-hijau tw-py-2"><i class="bi bi-shield-check"></i> Administrator</span>
      </header>
      <main class="tw-mx-auto tw-flex tw-max-w-[1600px] tw-flex-col tw-gap-4 tw-p-5 xl:tw-px-8 xl:tw-py-6">
        <section class="hero tw-flex tw-items-center tw-justify-between tw-gap-4 tw-px-7 tw-py-5">
          <div>
            <p class="tw-text-[11px] tw-font-bold tw-tracking-[.14em] tw-text-lime">MODUL ADMIN &nbsp;/&nbsp; 06</p>
            <h1 class="tw-text-[34px] tw-leading-tight">Buku Kas</h1>
            <p class="tw-mt-1 tw-text-sm tw-text-white/85">Kelola pemasukan iuran dan pengeluaran perawatan yang tampil untuk tenant.</p>
          </div>
          <button type="button" class="btn btn-lime tw-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah pengeluaran</button>
        </section>
        <section class="tw-grid tw-grid-cols-3 tw-gap-4">
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Pemasukan iuran</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="totalMasuk">Rp12.450.000</p>
            <p class="tw-text-xs tw-text-redup">Mei 2026 · pembayaran lunas</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Pengeluaran perawatan</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="totalKeluar">Rp3.800.000</p>
            <p class="tw-text-xs tw-text-redup">Mei 2026 · biaya tercatat</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Arus kas bersih</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="totalBersih">Rp8.650.000</p>
            <p class="tw-text-xs tw-text-redup">Pemasukan dikurangi pengeluaran</p>
          </article>
        </section>
        <section class="tw-grid tw-grid-cols-1 tw-gap-4 xl:tw-grid-cols-[minmax(0,1fr)_350px] 2xl:tw-grid-cols-[minmax(0,1fr)_374px]">
          <div class="kartu tw-min-w-0 tw-p-4">
            <h2 class="tw-text-xl">Jurnal kas operasional</h2>
            <p class="tw-mb-3 tw-text-redup">Riwayat penerimaan iuran dan biaya perawatan.</p>
            <div class="tw-mb-3 tw-flex tw-gap-2">
              <div class="input-group tw-flex-1">
                <span class="input-group-text tw-bg-white"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="cari" placeholder="Cari transaksi" aria-label="Cari transaksi">
              </div><select class="form-select tw-w-auto" id="filter" aria-label="Filter jenis"><option value="">Semua jenis</option><option value="masuk">Pemasukan</option><option value="keluar">Pengeluaran</option></select><select class="form-select tw-w-auto" id="periode" aria-label="Periode"><option value="mei">Mei 2026</option></select>
            </div>
            <div class="table-responsive">
              <table class="table tabel">
                <thead><tr><th>Keterangan</th><th>Tanggal</th><th>Jenis</th><th>Referensi</th><th class="text-end">Nominal</th></tr></thead>
                <tbody id="isiTabel">
                  <tr data-row data-jenis="masuk" class="dipilih"><td><span class="utama">Iuran Bakmi Pojok</span><span class="sub">Pembayaran terverifikasi</span></td><td>26 Mei</td><td><span class="badge-s s-hijau"><i class="bi bi-arrow-up"></i> Pemasukan</span></td><td>IUR-0526-12</td><td class="text-end tw-whitespace-nowrap tw-font-bold !tw-text-[#1f5a3d]">+Rp920.000</td></tr>
                  <tr data-row data-jenis="keluar"><td><span class="utama">Servis freezer</span><span class="sub">Perawatan kios A-12</span></td><td>25 Mei</td><td><span class="badge-s s-merah"><i class="bi bi-dash"></i> Pengeluaran</span></td><td>PRW-014</td><td class="text-end tw-whitespace-nowrap tw-font-bold !tw-text-[#94392a]">−Rp450.000</td></tr>
                  <tr data-row data-jenis="masuk"><td><span class="utama">Iuran Sate Bara</span><span class="sub">Pembayaran terverifikasi</span></td><td>25 Mei</td><td><span class="badge-s s-hijau"><i class="bi bi-arrow-up"></i> Pemasukan</span></td><td>IUR-0526-02</td><td class="text-end tw-whitespace-nowrap tw-font-bold !tw-text-[#1f5a3d]">+Rp1.150.000</td></tr>
                  <tr data-row data-jenis="keluar"><td><span class="utama">Perbaikan wastafel</span><span class="sub">Area umum</span></td><td>22 Mei</td><td><span class="badge-s s-merah"><i class="bi bi-dash"></i> Pengeluaran</span></td><td>PRW-013</td><td class="text-end tw-whitespace-nowrap tw-font-bold !tw-text-[#94392a]">−Rp275.000</td></tr>
                  <tr data-row data-jenis="masuk"><td><span class="utama">Iuran Roti Bakar Sore</span><span class="sub">Pembayaran terverifikasi</span></td><td>21 Mei</td><td><span class="badge-s s-hijau"><i class="bi bi-arrow-up"></i> Pemasukan</span></td><td>IUR-0526-08</td><td class="text-end tw-whitespace-nowrap tw-font-bold !tw-text-[#1f5a3d]">+Rp580.000</td></tr>
                  <tr data-row data-jenis="keluar"><td><span class="utama">Servis exhaust fan</span><span class="sub">Area umum</span></td><td>19 Mei</td><td><span class="badge-s s-merah"><i class="bi bi-dash"></i> Pengeluaran</span></td><td>PRW-012</td><td class="text-end tw-whitespace-nowrap tw-font-bold !tw-text-[#94392a]">−Rp350.000</td></tr>
                </tbody>
              </table>
            </div>
            <p class="tw-hidden tw-py-8 tw-text-center tw-text-redup" id="kosong">Tidak ada data yang cocok.</p>
            <div class="tw-mt-3 tw-flex tw-items-center tw-justify-between tw-text-[11px] tw-text-redup">
              <span>Menampilkan transaksi terbaru · Mei 2026</span>
              <div class="btn-group btn-group-sm" aria-label="Halaman">
                <button class="btn btn-garis" disabled aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <button class="btn btn-garis active">1</button>
                <button class="btn btn-garis" disabled aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
              </div>
            </div>
          </div>
          <form class="kartu tw-flex tw-flex-col tw-gap-3 tw-p-4" id="panel" novalidate>
            <div><div id="panelBadge"><span class="badge-s s-hijau"><i class="bi bi-eye"></i> TAMPILAN TENANT</span></div>
              <h2 class="tw-mt-2 tw-text-xl">Pratinjau transparansi</h2>
              <p class="tw-text-redup">Informasi yang dapat dibaca tenant pada periode Mei 2026.</p></div>
            <div class="tw-flex tw-flex-col tw-gap-1 tw-rounded-lg tw-bg-[#e7f1e9] tw-p-3">
              <div class="tw-flex tw-justify-between"><span class="tw-text-redup">Total iuran terkumpul</span><strong>Rp12.450.000</strong></div>
              <div class="tw-flex tw-justify-between"><span class="tw-text-redup">Total biaya perawatan</span><strong id="pKeluar">Rp3.800.000</strong></div>
              <div class="tw-flex tw-justify-between"><span class="tw-text-redup">Arus kas bersih</span><strong id="pBersih">Rp8.650.000</strong></div>
            </div>
            <div><p class="tw-font-bold">Rincian biaya perawatan terbaru</p>
              <ul class="tw-m-0 tw-list-none tw-p-0" id="rincian"><li class="tw-flex tw-justify-between tw-border-0 tw-border-b tw-border-solid tw-border-garis tw-py-2"><span class="tw-text-redup">Servis freezer</span><strong>Rp450.000</strong></li><li class="tw-flex tw-justify-between tw-border-0 tw-border-b tw-border-solid tw-border-garis tw-py-2"><span class="tw-text-redup">Perbaikan wastafel</span><strong>Rp275.000</strong></li><li class="tw-flex tw-justify-between tw-border-0 tw-border-b tw-border-solid tw-border-garis tw-py-2"><span class="tw-text-redup">Servis exhaust fan</span><strong>Rp350.000</strong></li></ul></div>
            <div class="tw-mt-auto tw-rounded-lg tw-bg-kertas tw-p-2 tw-text-center tw-font-bold tw-text-hutan"><i class="bi bi-eye"></i> Akses tenant: hanya baca</div>
          </form>
        </section>
        <aside class="tw-flex tw-items-center tw-gap-3 tw-rounded-xl tw-bg-[#ecf4ea] tw-p-4">
          <span class="ikon-kotak"><i class="bi bi-info-circle"></i></span>
          <div><p class="tw-font-bold">Transparansi untuk tenant</p><p class="tw-text-xs tw-text-redup">Ringkasan iuran dan rincian biaya perawatan otomatis tampil di panel tenant dalam mode hanya baca.</p></div>
        </aside>
      </main>
    </div>
  </div>
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content">
        <div class="modal-header"><h2 class="modal-title tw-text-lg" id="modalTambahJudul">Tambah pengeluaran</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body tw-flex tw-flex-col tw-gap-3"><div><label class="form-label" for="m-nama">Keterangan</label><input type="text" class="form-control" id="m-nama" name="nama" value="" required></div><div><label class="form-label" for="m-lokasi">Area / kios</label><select class="form-select" id="m-lokasi" name="lokasi" ><option>Kios A-07</option><option>Kios B-03</option><option>Kios C-02</option><option selected>Area umum</option><option>Gudang</option></select></div><div><label class="form-label" for="m-tgl">Tanggal</label><input type="date" class="form-control" id="m-tgl" name="tgl" value="2026-05-28" required min="2026-05-01" max="2026-05-31"></div><div><label class="form-label" for="m-nominal">Nominal (Rp)</label><input type="text" class="form-control" id="m-nominal" name="nominal" value="" inputmode="numeric" data-rupiah required></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-hutan">Catat pengeluaran</button></div>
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
