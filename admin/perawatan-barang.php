<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Perawatan Barang · Food Court Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="admin" data-page="perawatan-barang">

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
          <a href="perawatan-barang.php"class="aktif" aria-current="page"><i class="bi bi-wrench"></i>Perawatan Barang</a>
          <a href="buku-kas.php"><i class="bi bi-journal-text"></i>Buku Kas</a>
      </nav>
      <div class="tw-mt-auto tw-rounded-lg tw-bg-white/10 tw-p-3">
        <div class="tw-text-[10px] tw-font-bold tw-tracking-[.12em] tw-text-lime">AKSES ADMIN</div>
        <div class="tw-text-xs">Pengelola Food Court</div>
      </div>
    </aside>

    <div class="tw-min-w-0 tw-flex-1">
      <header class="tw-flex tw-h-[61px] tw-items-center tw-justify-between tw-bg-white tw-px-5 xl:tw-px-8">
        <div class="tw-text-redup">Ruang kerja <span class="tw-mx-2">/</span> <strong class="tw-text-tinta">Perawatan Barang</strong></div>
        <span class="badge-s s-hijau tw-py-2"><i class="bi bi-shield-check"></i> Administrator</span>
      </header>
      <main class="tw-mx-auto tw-flex tw-max-w-[1600px] tw-flex-col tw-gap-4 tw-p-5 xl:tw-px-8 xl:tw-py-6">
        <section class="hero tw-flex tw-items-center tw-justify-between tw-gap-4 tw-px-7 tw-py-5">
          <div>
            <p class="tw-text-[11px] tw-font-bold tw-tracking-[.14em] tw-text-lime">MODUL ADMIN &nbsp;/&nbsp; 05</p>
            <h1 class="tw-text-[34px] tw-leading-tight">Perawatan Barang</h1>
            <p class="tw-mt-1 tw-text-sm tw-text-white/85">Tindak lanjuti laporan kerusakan, jadwalkan servis, dan catat biaya.</p>
          </div>
          <button type="button" class="btn btn-lime tw-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-calendar"></i> Jadwalkan servis</button>
        </section>
        <section class="tw-grid tw-grid-cols-3 tw-gap-4">
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Laporan baru</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlBaru">3</p>
            <p class="tw-text-xs tw-text-redup">Belum ditangani admin</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Servis terjadwal</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlJadwal">2</p>
            <p class="tw-text-xs tw-text-redup">Dalam 7 hari ke depan</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Biaya perawatan</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="totalBiaya">Rp3.800.000</p>
            <p class="tw-text-xs tw-text-redup">Pengeluaran Mei 2026</p>
          </article>
        </section>
        <section class="tw-grid tw-grid-cols-1 tw-gap-4 xl:tw-grid-cols-[minmax(0,1fr)_350px] 2xl:tw-grid-cols-[minmax(0,1fr)_374px]">
          <div class="kartu tw-min-w-0 tw-p-4">
            <h2 class="tw-text-xl">Laporan &amp; jadwal</h2>
            <p class="tw-mb-3 tw-text-redup">Pantau laporan kerusakan dan antrean servis.</p>
            <div class="tw-mb-3 tw-flex tw-gap-2">
              <div class="input-group tw-flex-1">
                <span class="input-group-text tw-bg-white"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="cari" placeholder="Cari aset atau nomor laporan" aria-label="Cari aset atau nomor laporan">
              </div><select class="form-select tw-w-auto" id="filter" aria-label="Filter status"><option value="">Semua status</option><option value="Laporan baru">Laporan baru</option><option value="Terjadwal">Terjadwal</option><option value="Dikerjakan">Dikerjakan</option><option value="Selesai">Selesai</option></select>
            </div>
            <div class="table-responsive">
              <table class="table tabel">
                <thead><tr><th>Laporan / Aset</th><th>Lokasi</th><th>Jadwal servis</th><th>Status</th><th class="text-end">Tindakan</th></tr></thead>
                <tbody id="isiTabel">
                  <tr data-row data-nama="Kulkas 2 pintu" data-kode="PRW-018" data-aset="INV-024" data-lokasi="Kios A-07" data-tgl="" data-status="Laporan baru" data-biaya="0" data-desc="Suhu kulkas tidak stabil sejak pagi. Dilaporkan oleh Nasi Daun Jeruk, kios A-07." class="dipilih"><td><span class="utama">Kulkas 2 pintu</span><span class="sub">PRW-018 · INV-024</span></td><td>Kios A-07</td><td>Belum dijadwal</td><td><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Laporan baru</span></td><td class="text-end"><button type="button" class="aksi">Tinjau <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Kipas dinding" data-kode="PRW-017" data-aset="INV-091" data-lokasi="Area umum" data-tgl="2026-06-03" data-status="Terjadwal" data-biaya="0" data-desc="Kipas tidak berputar."><td><span class="utama">Kipas dinding</span><span class="sub">PRW-017 · INV-091</span></td><td>Area umum</td><td>3 Jun 2026</td><td><span class="badge-s s-biru"><i class="bi bi-calendar"></i> Terjadwal</span></td><td class="text-end"><button type="button" class="aksi">Tinjau <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Kompor 2 tungku" data-kode="PRW-016" data-aset="INV-049" data-lokasi="Kios C-04" data-tgl="2026-06-05" data-status="Terjadwal" data-biaya="0" data-desc="Api salah satu tungku tidak menyala."><td><span class="utama">Kompor 2 tungku</span><span class="sub">PRW-016 · INV-049</span></td><td>Kios C-04</td><td>5 Jun 2026</td><td><span class="badge-s s-biru"><i class="bi bi-calendar"></i> Terjadwal</span></td><td class="text-end"><button type="button" class="aksi">Tinjau <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Exhaust fan" data-kode="PRW-015" data-aset="INV-076" data-lokasi="Area umum" data-tgl="2026-05-28" data-status="Dikerjakan" data-biaya="0" data-desc="Suara mesin berisik."><td><span class="utama">Exhaust fan</span><span class="sub">PRW-015 · INV-076</span></td><td>Area umum</td><td>28 Mei 2026</td><td><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Dikerjakan</span></td><td class="text-end"><button type="button" class="aksi">Tinjau <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Freezer" data-kode="PRW-014" data-aset="INV-028" data-lokasi="Kios A-12" data-tgl="2026-05-25" data-status="Selesai" data-biaya="450000" data-desc="Freezer kurang dingin."><td><span class="utama">Freezer</span><span class="sub">PRW-014 · INV-028</span></td><td>Kios A-12</td><td>25 Mei 2026</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Selesai</span></td><td class="text-end"><button type="button" class="aksi">Detail <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Keran wastafel" data-kode="PRW-013" data-aset="INV-080" data-lokasi="Area umum" data-tgl="2026-05-22" data-status="Selesai" data-biaya="275000" data-desc="Keran bocor."><td><span class="utama">Keran wastafel</span><span class="sub">PRW-013 · INV-080</span></td><td>Area umum</td><td>22 Mei 2026</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Selesai</span></td><td class="text-end"><button type="button" class="aksi">Detail <i class="bi bi-chevron-right"></i></button></td></tr>
                </tbody>
              </table>
            </div>
            <p class="tw-hidden tw-py-8 tw-text-center tw-text-redup" id="kosong">Tidak ada data yang cocok.</p>
            <div class="tw-mt-3 tw-flex tw-items-center tw-justify-between tw-text-[11px] tw-text-redup">
              <span>Menampilkan aktivitas perawatan terbaru</span>
              <div class="btn-group btn-group-sm" aria-label="Halaman">
                <button class="btn btn-garis" disabled aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <button class="btn btn-garis active">1</button>
                <button class="btn btn-garis" disabled aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
              </div>
            </div>
          </div>
          <form class="kartu tw-flex tw-flex-col tw-gap-3 tw-p-4" id="panel" novalidate>
            <div><div id="panelBadge"><span class="badge-s s-kuning"><i class="bi bi-clock"></i> PRW-018 · Laporan baru</span></div>
              <h2 class="tw-mt-2 tw-text-xl">Tindak lanjut laporan</h2>
              <p class="tw-text-redup">Atur servis dan biaya perawatan untuk aset ini.</p></div>
<div class="tw-rounded-lg tw-bg-kertas tw-p-3"><p class="tw-font-bold" id="dAset">Kulkas 2 pintu · INV-024</p><p class="tw-text-redup" id="dDesc">Suhu kulkas tidak stabil sejak pagi. Dilaporkan oleh Nasi Daun Jeruk, kios A-07.</p></div>
<div class="tw-grid tw-grid-cols-2 tw-gap-2"><div><label class="form-label" for="f-tgl">Tanggal servis</label><input type="date" class="form-control" id="f-tgl" name="tgl" value="2026-06-02" required></div><div><label class="form-label" for="f-status">Status perbaikan</label><select class="form-select" id="f-status" name="status" ><option selected>Terjadwal</option><option>Dikerjakan</option><option>Selesai</option></select></div></div>
<div><label class="form-label" for="f-biaya">Biaya perawatan (Rp)</label><input type="text" class="form-control" id="f-biaya" name="biaya" value="0" inputmode="numeric" data-rupiah></div>
<div class="tw-rounded-lg tw-bg-[#e7f1e9] tw-p-3"><p class="tw-text-xs tw-font-bold">Isi biaya setelah servis</p><p class="tw-text-redup">Biaya yang dicatat akan menjadi pengeluaran di Buku Kas.</p></div>
            <div class="tw-mt-auto tw-grid tw-grid-cols-1 tw-gap-2 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-pt-3">
              <button type="submit" class="btn btn-hutan"><i class="bi bi-check2"></i> Simpan tindak lanjut</button>
            </div>
          </form>
        </section>
        <aside class="tw-flex tw-items-center tw-gap-3 tw-rounded-xl tw-bg-[#ecf4ea] tw-p-4">
          <span class="ikon-kotak"><i class="bi bi-info-circle"></i></span>
          <div><p class="tw-font-bold">Alur tindak lanjut</p><p class="tw-text-xs tw-text-redup">Tenant dapat melihat status perbaikan. Biaya perawatan yang dicatat masuk ke Buku Kas sebagai pengeluaran.</p></div>
        </aside>
      </main>
    </div>
  </div>
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content">
        <div class="modal-header"><h2 class="modal-title tw-text-lg" id="modalTambahJudul">Jadwalkan servis</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body tw-flex tw-flex-col tw-gap-3"><div><label class="form-label" for="m-aset">Aset</label><select class="form-select" id="m-aset" name="aset" ><option selected>Kulkas 2 pintu · INV-024</option><option>Kipas dinding · INV-091</option><option>Kompor 2 tungku · INV-049</option><option>Exhaust fan · INV-076</option></select></div><div><label class="form-label" for="m-lokasi">Lokasi</label><select class="form-select" id="m-lokasi" name="lokasi" ><option>Kios A-07</option><option>Kios B-03</option><option>Kios C-02</option><option selected>Area umum</option><option>Gudang</option></select></div><div><label class="form-label" for="m-tgl">Tanggal servis</label><input type="date" class="form-control" id="m-tgl" name="tgl" value="2026-06-02" required></div><div><label class="form-label" for="m-desc">Catatan</label><input type="text" class="form-control" id="m-desc" name="desc" value="" required></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-hutan">Jadwalkan</button></div>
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
