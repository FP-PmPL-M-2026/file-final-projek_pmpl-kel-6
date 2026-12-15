<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Inventaris · Food Court Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="admin" data-page="inventaris">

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
          <a href="inventaris.php"class="aktif" aria-current="page"><i class="bi bi-box"></i>Inventaris</a>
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
        <div class="tw-text-redup">Ruang kerja <span class="tw-mx-2">/</span> <strong class="tw-text-tinta">Inventaris</strong></div>
        <span class="badge-s s-hijau tw-py-2"><i class="bi bi-shield-check"></i> Administrator</span>
      </header>
      <main class="tw-mx-auto tw-flex tw-max-w-[1600px] tw-flex-col tw-gap-4 tw-p-5 xl:tw-px-8 xl:tw-py-6">
        <section class="hero tw-flex tw-items-center tw-justify-between tw-gap-4 tw-px-7 tw-py-5">
          <div>
            <p class="tw-text-[11px] tw-font-bold tw-tracking-[.14em] tw-text-lime">MODUL ADMIN &nbsp;/&nbsp; 04</p>
            <h1 class="tw-text-[34px] tw-leading-tight">Inventaris</h1>
            <p class="tw-mt-1 tw-text-sm tw-text-white/85">Data, alokasikan, dan pindahkan aset kios maupun area umum.</p>
          </div>
          <button type="button" class="btn btn-lime tw-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah aset</button>
        </section>
        <section class="tw-grid tw-grid-cols-3 tw-gap-4">
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Aset tercatat</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlAset">128</p>
            <p class="tw-text-xs tw-text-redup">Di kios dan area umum</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Kondisi baik</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlBaik">116</p>
            <p class="tw-text-xs tw-text-redup">Siap digunakan</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Perlu servis / rusak</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlServis">12</p>
            <p class="tw-text-xs tw-text-redup">Perlu tindak lanjut</p>
          </article>
        </section>
        <section class="tw-grid tw-grid-cols-1 tw-gap-4 xl:tw-grid-cols-[minmax(0,1fr)_350px] 2xl:tw-grid-cols-[minmax(0,1fr)_374px]">
          <div class="kartu tw-min-w-0 tw-p-4">
            <h2 class="tw-text-xl">Daftar aset</h2>
            <p class="tw-mb-3 tw-text-redup">Lokasi penempatan dan kondisi setiap barang.</p>
            <div class="tw-mb-3 tw-flex tw-gap-2">
              <div class="input-group tw-flex-1">
                <span class="input-group-text tw-bg-white"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="cari" placeholder="Cari nama atau kode aset" aria-label="Cari nama atau kode aset">
              </div><select class="form-select tw-w-auto" id="filter" aria-label="Filter lokasi"><option value="">Semua lokasi</option><option value="Kios A-07">Kios A-07</option><option value="Kios B-03">Kios B-03</option><option value="Kios C-02">Kios C-02</option><option value="Area umum">Area umum</option><option value="Gudang">Gudang</option></select>
            </div>
            <div class="table-responsive">
              <table class="table tabel">
                <thead><tr><th>Aset</th><th>Lokasi</th><th>Kategori</th><th>Kondisi</th><th class="text-end">Tindakan</th></tr></thead>
                <tbody id="isiTabel">
                  <tr data-row data-nama="Kulkas 2 pintu" data-kode="INV-024" data-lokasi="Kios A-07" data-kategori="Elektronik" data-kondisi="Perlu Servis" data-pj="Nasi Daun Jeruk" class="dipilih"><td><span class="utama">Kulkas 2 pintu</span><span class="sub">INV-024</span></td><td>Kios A-07</td><td>Elektronik</td><td><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Perlu Servis</span></td><td class="text-end"><button type="button" class="aksi">Kelola <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Kompor 2 tungku" data-kode="INV-037" data-lokasi="Kios B-03" data-kategori="Peralatan dapur" data-kondisi="Baik" data-pj="Kopi Sudut"><td><span class="utama">Kompor 2 tungku</span><span class="sub">INV-037</span></td><td>Kios B-03</td><td>Peralatan dapur</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Baik</span></td><td class="text-end"><button type="button" class="aksi">Kelola <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Meja makan" data-kode="INV-062" data-lokasi="Area umum" data-kategori="Furnitur" data-kondisi="Baik" data-pj="Pengelola"><td><span class="utama">Meja makan</span><span class="sub">INV-062</span></td><td>Area umum</td><td>Furnitur</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Baik</span></td><td class="text-end"><button type="button" class="aksi">Kelola <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Kipas dinding" data-kode="INV-091" data-lokasi="Area umum" data-kategori="Elektronik" data-kondisi="Rusak" data-pj="Pengelola"><td><span class="utama">Kipas dinding</span><span class="sub">INV-091</span></td><td>Area umum</td><td>Elektronik</td><td><span class="badge-s s-merah"><i class="bi bi-x-lg"></i> Rusak</span></td><td class="text-end"><button type="button" class="aksi">Kelola <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Kursi makan" data-kode="INV-105" data-lokasi="Gudang" data-kategori="Furnitur" data-kondisi="Baik" data-pj="Pengelola"><td><span class="utama">Kursi makan</span><span class="sub">INV-105</span></td><td>Gudang</td><td>Furnitur</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Baik</span></td><td class="text-end"><button type="button" class="aksi">Kelola <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Etalase kaca" data-kode="INV-112" data-lokasi="Kios C-02" data-kategori="Furnitur" data-kondisi="Baik" data-pj="Sate Bara"><td><span class="utama">Etalase kaca</span><span class="sub">INV-112</span></td><td>Kios C-02</td><td>Furnitur</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Baik</span></td><td class="text-end"><button type="button" class="aksi">Kelola <i class="bi bi-chevron-right"></i></button></td></tr>
                </tbody>
              </table>
            </div>
            <p class="tw-hidden tw-py-8 tw-text-center tw-text-redup" id="kosong">Tidak ada data yang cocok.</p>
            <div class="tw-mt-3 tw-flex tw-items-center tw-justify-between tw-text-[11px] tw-text-redup">
              <span>Menampilkan contoh data dari seluruh aset</span>
              <div class="btn-group btn-group-sm" aria-label="Halaman">
                <button class="btn btn-garis" disabled aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <button class="btn btn-garis active">1</button>
                <button class="btn btn-garis" disabled aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
              </div>
            </div>
          </div>
          <form class="kartu tw-flex tw-flex-col tw-gap-3 tw-p-4" id="panel" novalidate>
            <div><div id="panelBadge"><span class="badge-s s-kuning"><i class="bi bi-clock"></i> INV-024 · Perlu Servis</span></div>
              <h2 class="tw-mt-2 tw-text-xl">Kelola aset</h2>
              <p class="tw-text-redup">Atur kondisi serta alokasi barang yang dipilih.</p></div>
<div><label class="form-label" for="f-nama">Nama aset</label><input type="text" class="form-control" id="f-nama" name="nama" value="Kulkas 2 pintu" required></div>
<div class="tw-grid tw-grid-cols-2 tw-gap-2"><div><label class="form-label" for="f-kategori">Kategori</label><select class="form-select" id="f-kategori" name="kategori" ><option selected>Elektronik</option><option>Peralatan dapur</option><option>Furnitur</option></select></div><div><label class="form-label" for="f-kondisi">Kondisi</label><select class="form-select" id="f-kondisi" name="kondisi" ><option>Baik</option><option selected>Perlu Servis</option><option>Rusak</option></select></div></div>
<div class="tw-rounded-lg tw-bg-kertas tw-p-3"><div class="tw-flex tw-justify-between"><span class="tw-text-redup">Lokasi saat ini</span><strong id="dLokasi">Kios A-07</strong></div><div class="tw-flex tw-justify-between"><span class="tw-text-redup">Penanggung jawab</span><strong id="dPj">Nasi Daun Jeruk</strong></div></div>
<div><label class="form-label" for="f-tujuan">Pindahkan ke</label><select class="form-select" id="f-tujuan" name="tujuan" ><option>Kios A-07</option><option>Kios B-03</option><option>Kios C-02</option><option selected>Area umum</option><option>Gudang</option></select></div>
            <div class="tw-mt-auto tw-grid tw-grid-cols-2 tw-gap-2 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-pt-3">
              <button type="submit" class="btn btn-garis"><i class="bi bi-check2"></i> Perbarui kondisi</button><button type="button" class="btn btn-hutan" id="btnPindah"><i class="bi bi-arrow-left-right"></i> Pindahkan aset</button>
            </div>
          </form>
        </section>
        <aside class="tw-flex tw-items-center tw-gap-3 tw-rounded-xl tw-bg-[#ecf4ea] tw-p-4">
          <span class="ikon-kotak"><i class="bi bi-info-circle"></i></span>
          <div><p class="tw-font-bold">Lokasi aset</p><p class="tw-text-xs tw-text-redup">Aset dapat ditempatkan di kios tenant, area umum, atau gudang. Perubahan lokasi tersimpan dalam riwayat aset.</p></div>
        </aside>
      </main>
    </div>
  </div>
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content">
        <div class="modal-header"><h2 class="modal-title tw-text-lg" id="modalTambahJudul">Tambah aset</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body tw-flex tw-flex-col tw-gap-3"><div><label class="form-label" for="m-nama">Nama aset</label><input type="text" class="form-control" id="m-nama" name="nama" value="" required></div><div><label class="form-label" for="m-kategori">Kategori</label><select class="form-select" id="m-kategori" name="kategori" ><option selected>Elektronik</option><option>Peralatan dapur</option><option>Furnitur</option></select></div><div><label class="form-label" for="m-lokasi">Lokasi</label><select class="form-select" id="m-lokasi" name="lokasi" ><option>Kios A-07</option><option>Kios B-03</option><option>Kios C-02</option><option>Area umum</option><option selected>Gudang</option></select></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-hutan">Tambah aset</button></div>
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
