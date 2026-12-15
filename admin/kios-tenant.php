<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Kios &amp; Tenant · Food Court Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="admin" data-page="kios-tenant">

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
          <a href="kios-tenant.php" class="aktif" aria-current="page"><i class="bi bi-shop"></i>Kios &amp; Tenant</a>
          <a href="persentase-iuran.php"><i class="bi bi-percent"></i>Persentase Iuran</a>
          <a href="pembayaran-iuran.php"><i class="bi bi-wallet2"></i>Pembayaran Iuran</a>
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
        <div class="tw-text-redup">Ruang kerja <span class="tw-mx-2">/</span> <strong class="tw-text-tinta">Kios &amp; Tenant</strong></div>
        <span class="badge-s s-hijau tw-py-2"><i class="bi bi-shield-check"></i> Administrator</span>
      </header>
      <main class="tw-mx-auto tw-flex tw-max-w-[1600px] tw-flex-col tw-gap-4 tw-p-5 xl:tw-px-8 xl:tw-py-6">
        <section class="hero tw-flex tw-items-center tw-justify-between tw-gap-4 tw-px-7 tw-py-5">
          <div>
            <p class="tw-text-[11px] tw-font-bold tw-tracking-[.14em] tw-text-lime">MODUL ADMIN &nbsp;/&nbsp; 01</p>
            <h1 class="tw-text-[34px] tw-leading-tight">Kios &amp; Tenant</h1>
            <p class="tw-mt-1 tw-text-sm tw-text-white/85">Kelola profil tenant dan status operasional setiap kios.</p>
          </div>
          <button type="button" class="btn btn-lime tw-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg"></i> Tambah kios</button>
        </section>
        <section class="tw-grid tw-grid-cols-3 tw-gap-4">
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Kios terdaftar</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlTotal">26</p>
            <p class="tw-text-xs tw-text-redup">Seluruh kios food court</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Kios aktif</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlAktif">24</p>
            <p class="tw-text-xs tw-text-redup">Sedang beroperasi</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Kios nonaktif</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlNonaktif">2</p>
            <p class="tw-text-xs tw-text-redup">Riwayat tetap tersimpan</p>
          </article>
        </section>
        <section class="tw-grid tw-grid-cols-1 tw-gap-4 xl:tw-grid-cols-[minmax(0,1fr)_350px] 2xl:tw-grid-cols-[minmax(0,1fr)_374px]">
          <div class="kartu tw-min-w-0 tw-p-4">
            <h2 class="tw-text-xl">Daftar kios</h2>
            <p class="tw-mb-3 tw-text-redup">Profil tenant dan status kios food court.</p>
            <div class="tw-mb-3 tw-flex tw-gap-2">
              <div class="input-group tw-flex-1">
                <span class="input-group-text tw-bg-white"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="cari" placeholder="Cari kios atau tenant" aria-label="Cari kios atau tenant">
              </div><select class="form-select tw-w-auto" id="filter" aria-label="Filter status"><option value="">Semua status</option><option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option></select>
            </div>
            <div class="table-responsive">
              <table class="table tabel">
                <thead><tr><th>Kios / Tenant</th><th>Pemilik</th><th>Zona</th><th>Status</th><th class="text-end">Tindakan</th></tr></thead>
                <tbody id="isiTabel">
                  <tr data-row data-nama="Nasi Daun Jeruk" data-kode="A-07" data-pemilik="Dewi Puspita" data-zona="Zona A" data-status="Aktif" data-tarif="6% · Tarif khusus" class="dipilih"><td><span class="utama">Nasi Daun Jeruk</span><span class="sub">A-07</span></td><td>Dewi Puspita</td><td>Zona A</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Aktif</span></td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Kopi Sudut" data-kode="B-03" data-pemilik="Fajar Hadi" data-zona="Zona B" data-status="Aktif" data-tarif="4% · Tarif khusus"><td><span class="utama">Kopi Sudut</span><span class="sub">B-03</span></td><td>Fajar Hadi</td><td>Zona B</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Aktif</span></td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Bakmi Pojok" data-kode="A-12" data-pemilik="Rina Saputri" data-zona="Zona A" data-status="Aktif" data-tarif="5% · Tarif global"><td><span class="utama">Bakmi Pojok</span><span class="sub">A-12</span></td><td>Rina Saputri</td><td>Zona A</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Aktif</span></td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Sate Bara" data-kode="C-02" data-pemilik="Rizky Pratama" data-zona="Zona C" data-status="Aktif" data-tarif="4,5% · Tarif khusus"><td><span class="utama">Sate Bara</span><span class="sub">C-02</span></td><td>Rizky Pratama</td><td>Zona C</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Aktif</span></td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Es Teh Kebun" data-kode="B-08" data-pemilik="Maya Putri" data-zona="Zona B" data-status="Nonaktif" data-tarif="5% · Tarif global"><td><span class="utama">Es Teh Kebun</span><span class="sub">B-08</span></td><td>Maya Putri</td><td>Zona B</td><td><span class="badge-s s-abu"><i class="bi bi-dash"></i> Nonaktif</span></td><td class="text-end"><button type="button" class="aksi">Detail <i class="bi bi-chevron-right"></i></button></td></tr>
                  <tr data-row data-nama="Roti Pagi" data-kode="C-06" data-pemilik="Dimas Akbar" data-zona="Zona C" data-status="Nonaktif" data-tarif="5% · Tarif global"><td><span class="utama">Roti Pagi</span><span class="sub">C-06</span></td><td>Dimas Akbar</td><td>Zona C</td><td><span class="badge-s s-abu"><i class="bi bi-dash"></i> Nonaktif</span></td><td class="text-end"><button type="button" class="aksi">Detail <i class="bi bi-chevron-right"></i></button></td></tr>
                </tbody>
              </table>
            </div>
            <p class="tw-hidden tw-py-8 tw-text-center tw-text-redup" id="kosong">Tidak ada data yang cocok.</p>
            <div class="tw-mt-3 tw-flex tw-items-center tw-justify-between tw-text-[11px] tw-text-redup">
              <span>Menampilkan contoh data dari seluruh kios</span>
              <div class="btn-group btn-group-sm" aria-label="Halaman">
                <button class="btn btn-garis" disabled aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <button class="btn btn-garis active">1</button>
                <button class="btn btn-garis" disabled aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
              </div>
            </div>
          </div>
          <form class="kartu tw-flex tw-flex-col tw-gap-3 tw-p-4" id="panel" novalidate>
            <div><div id="panelBadge"><span class="badge-s s-hijau"><i class="bi bi-check2"></i> A-07 · Aktif</span></div>
              <h2 class="tw-mt-2 tw-text-xl">Edit kios</h2>
              <p class="tw-text-redup">Perbarui profil dan status tenant yang dipilih.</p></div>
<div><label class="form-label" for="f-nama">Nama tenant</label><input type="text" class="form-control" id="f-nama" name="nama" value="Nasi Daun Jeruk" required></div>
<div><label class="form-label" for="f-pemilik">Nama pemilik</label><input type="text" class="form-control" id="f-pemilik" name="pemilik" value="Dewi Puspita" required></div>
<div class="tw-grid tw-grid-cols-2 tw-gap-2"><div><label class="form-label" for="f-kode">Kode kios</label><input type="text" class="form-control" id="f-kode" name="kode" value="A-07" required></div><div><label class="form-label" for="f-zona">Zona</label><select class="form-select" id="f-zona" name="zona" ><option selected>Zona A</option><option>Zona B</option><option>Zona C</option></select></div></div>
<div><label class="form-label" for="f-status">Status operasional</label><select class="form-select" id="f-status" name="status" ><option selected>Aktif</option><option>Nonaktif</option></select></div>
<div class="tw-flex tw-justify-between tw-rounded-lg tw-bg-kertas tw-p-3"><span class="tw-text-redup">Tarif iuran aktif</span><strong id="tarifAktif">6% · Tarif khusus</strong></div>
            <div class="tw-mt-auto tw-grid tw-grid-cols-2 tw-gap-2 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-pt-3">
              <button type="button" class="btn btn-bahaya" id="btnStatus"><i class="bi bi-dash-lg"></i> Nonaktifkan</button><button type="submit" class="btn btn-hutan"><i class="bi bi-check2"></i> Simpan perubahan</button>
            </div>
          </form>
        </section>
        <aside class="tw-flex tw-items-center tw-gap-3 tw-rounded-xl tw-bg-[#ecf4ea] tw-p-4">
          <span class="ikon-kotak"><i class="bi bi-info-circle"></i></span>
          <div><p class="tw-font-bold">Menonaktifkan kios</p><p class="tw-text-xs tw-text-redup">Kios nonaktif tidak menerima tagihan baru. Riwayat iuran dan inventarisnya tetap dapat ditinjau.</p></div>
        </aside>
      </main>
    </div>
  </div>
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content">
        <div class="modal-header"><h2 class="modal-title tw-text-lg" id="modalTambahJudul">Tambah kios</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body tw-flex tw-flex-col tw-gap-3"><div><label class="form-label" for="m-nama">Nama tenant</label><input type="text" class="form-control" id="m-nama" name="nama" value="" required></div><div><label class="form-label" for="m-pemilik">Nama pemilik</label><input type="text" class="form-control" id="m-pemilik" name="pemilik" value="" required></div><div><label class="form-label" for="m-kode">Kode kios</label><input type="text" class="form-control" id="m-kode" name="kode" value="" required placeholder="Contoh: B-10"></div><div><label class="form-label" for="m-zona">Zona</label><select class="form-select" id="m-zona" name="zona" ><option selected>Zona A</option><option>Zona B</option><option>Zona C</option></select></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-hutan">Tambah kios</button></div>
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
