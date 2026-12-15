<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Persentase Iuran · Food Court Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="admin" data-page="persentase-iuran">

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
          <a href="persentase-iuran.php" class="aktif" aria-current="page"><i class="bi bi-percent"></i>Persentase Iuran</a>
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
        <div class="tw-text-redup">Ruang kerja <span class="tw-mx-2">/</span> <strong class="tw-text-tinta">Persentase Iuran</strong></div>
        <span class="badge-s s-hijau tw-py-2"><i class="bi bi-shield-check"></i> Administrator</span>
      </header>
      <main class="tw-mx-auto tw-flex tw-max-w-[1600px] tw-flex-col tw-gap-4 tw-p-5 xl:tw-px-8 xl:tw-py-6">
        <section class="hero tw-flex tw-items-center tw-justify-between tw-gap-4 tw-px-7 tw-py-5">
          <div>
            <p class="tw-text-[11px] tw-font-bold tw-tracking-[.14em] tw-text-lime">MODUL ADMIN &nbsp;/&nbsp; 02</p>
            <h1 class="tw-text-[34px] tw-leading-tight">Persentase Iuran</h1>
            <p class="tw-mt-1 tw-text-sm tw-text-white/85">Atur tarif global atau tarif khusus untuk tenant tertentu.</p>
          </div>
          <button type="button" class="btn btn-lime tw-shrink-0" id="btnTambahKhusus"><i class="bi bi-plus-lg"></i> Tambah tarif khusus</button>
        </section>
        <section class="tw-grid tw-grid-cols-3 tw-gap-4">
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Tarif global</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="tarifGlobal">5%</p>
            <p class="tw-text-xs tw-text-redup">Tarif default food court</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Mengikuti tarif global</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlGlobal">21</p>
            <p class="tw-text-xs tw-text-redup">Kios aktif tanpa tarif khusus</p>
          </article>
          <article class="kartu tw-relative tw-p-4">
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Tarif khusus</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="jmlKhusus">3</p>
            <p class="tw-text-xs tw-text-redup">Kios aktif dengan pengecualian</p>
          </article>
        </section>
        <section class="tw-grid tw-grid-cols-1 tw-gap-4 xl:tw-grid-cols-[minmax(0,1fr)_350px] 2xl:tw-grid-cols-[minmax(0,1fr)_374px]">
          <div class="kartu tw-min-w-0 tw-p-4">
            <h2 class="tw-text-xl">Tarif per tenant</h2>
            <p class="tw-mb-3 tw-text-redup">Tarif aktif dan tanggal mulai berlaku.</p>
            <div class="tw-mb-3 tw-flex tw-gap-2">
              <div class="input-group tw-flex-1">
                <span class="input-group-text tw-bg-white"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="cari" placeholder="Cari tenant" aria-label="Cari tenant">
              </div><select class="form-select tw-w-auto" id="filter" aria-label="Filter jenis tarif"><option value="">Semua jenis tarif</option><option value="khusus">Tarif khusus</option><option value="global">Tarif global</option></select>
            </div>
            <div class="table-responsive">
              <table class="table tabel">
                <thead><tr><th>Kios / Tenant</th><th>Jenis tarif</th><th>Tarif</th><th>Berlaku sejak</th><th class="text-end">Tindakan</th></tr></thead>
                <tbody id="isiTabel">
                  <tr data-row data-nama="Nasi Daun Jeruk" data-kode="A-07" data-tarif="6" data-jenis="khusus" data-mulai="2026-05-01" class="dipilih"><td><span class="utama">Nasi Daun Jeruk</span><span class="sub">A-07</span></td><td><span class="badge-s s-biru"><i class="bi bi-calendar"></i> Tarif khusus</span></td><td class="angka">6%</td><td>1 Mei 2026</td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Kopi Sudut" data-kode="B-03" data-tarif="4" data-jenis="khusus" data-mulai="2026-05-01"><td><span class="utama">Kopi Sudut</span><span class="sub">B-03</span></td><td><span class="badge-s s-biru"><i class="bi bi-calendar"></i> Tarif khusus</span></td><td class="angka">4%</td><td>1 Mei 2026</td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Sate Bara" data-kode="C-02" data-tarif="4,5" data-jenis="khusus" data-mulai="2026-05-01"><td><span class="utama">Sate Bara</span><span class="sub">C-02</span></td><td><span class="badge-s s-biru"><i class="bi bi-calendar"></i> Tarif khusus</span></td><td class="angka">4,5%</td><td>1 Mei 2026</td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Bakmi Pojok" data-kode="A-12" data-tarif="5" data-jenis="global" data-mulai="2026-05-01"><td><span class="utama">Bakmi Pojok</span><span class="sub">A-12</span></td><td><span class="badge-s s-abu"><i class="bi bi-dash"></i> Tarif global</span></td><td class="angka">5%</td><td>1 Mei 2026</td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Ayam Bakar Rasa" data-kode="C-04" data-tarif="5" data-jenis="global" data-mulai="2026-05-01"><td><span class="utama">Ayam Bakar Rasa</span><span class="sub">C-04</span></td><td><span class="badge-s s-abu"><i class="bi bi-dash"></i> Tarif global</span></td><td class="angka">5%</td><td>1 Mei 2026</td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                  <tr data-row data-nama="Dapur Sambal" data-kode="A-09" data-tarif="5" data-jenis="global" data-mulai="2026-05-01"><td><span class="utama">Dapur Sambal</span><span class="sub">A-09</span></td><td><span class="badge-s s-abu"><i class="bi bi-dash"></i> Tarif global</span></td><td class="angka">5%</td><td>1 Mei 2026</td><td class="text-end"><button type="button" class="aksi">Edit <i class="bi bi-pencil"></i></button></td></tr>
                </tbody>
              </table>
            </div>
            <p class="tw-hidden tw-py-8 tw-text-center tw-text-redup" id="kosong">Tidak ada data yang cocok.</p>
            <div class="tw-mt-3 tw-flex tw-items-center tw-justify-between tw-text-[11px] tw-text-redup">
              <span>Menampilkan contoh data dari 24 kios aktif</span>
              <div class="btn-group btn-group-sm" aria-label="Halaman">
                <button class="btn btn-garis" disabled aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <button class="btn btn-garis active">1</button>
                <button class="btn btn-garis" disabled aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
              </div>
            </div>
          </div>
          <form class="kartu tw-flex tw-flex-col tw-gap-3 tw-p-4" id="panel" novalidate>
            <div><div id="panelBadge"><span class="badge-s s-hijau">PENGATURAN TARIF</span></div>
              <h2 class="tw-mt-2 tw-text-xl">Atur persentase</h2>
              <p class="tw-text-redup">Kelola tarif default atau pengecualian untuk tenant.</p></div>
            <div class="tw-flex tw-items-center tw-justify-between tw-rounded-lg tw-bg-[#e7f1e9] tw-p-3">
              <div><div class="tw-text-[11px] tw-font-semibold tw-text-redup">Tarif global</div><div class="tw-text-2xl tw-font-bold" id="tarifGlobalPanel">5%</div></div>
              <button type="button" class="btn btn-garis" data-bs-toggle="modal" data-bs-target="#modalGlobal"><i class="bi bi-pencil"></i> Ubah tarif global</button>
            </div>
<div><label class="form-label" for="f-tenant">Tenant</label><select class="form-select" id="f-tenant" name="tenant" ><option selected>A-07 · Nasi Daun Jeruk</option><option>B-03 · Kopi Sudut</option><option>C-02 · Sate Bara</option><option>A-12 · Bakmi Pojok</option><option>C-04 · Ayam Bakar Rasa</option><option>A-09 · Dapur Sambal</option></select></div>
<div class="tw-grid tw-grid-cols-2 tw-gap-2"><div><label class="form-label" for="f-tarif">Persentase iuran (%)</label><input type="text" class="form-control" id="f-tarif" name="tarif" value="6" inputmode="decimal" required></div><div><label class="form-label" for="f-mulai">Berlaku sejak</label><input type="date" class="form-control" id="f-mulai" name="mulai" value="2026-05-01" required></div></div>
<div class="tw-rounded-lg tw-bg-kertas tw-p-3"><p class="tw-text-xs tw-font-bold">Rumus iuran</p><p class="tw-text-redup">Omzet yang dilaporkan × tarif aktif.</p></div>
            <div class="tw-mt-auto tw-grid tw-grid-cols-2 tw-gap-2 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-pt-3">
              <button type="button" class="btn btn-garis" id="btnHapus">Hapus tarif khusus</button><button type="submit" class="btn btn-hutan">Simpan tarif khusus</button>
            </div>
          </form>
        </section>
        <aside class="tw-flex tw-items-center tw-gap-3 tw-rounded-xl tw-bg-[#ecf4ea] tw-p-4">
          <span class="ikon-kotak"><i class="bi bi-info-circle"></i></span>
          <div><p class="tw-font-bold">Prioritas tarif</p><p class="tw-text-xs tw-text-redup">Tarif khusus tenant mengesampingkan tarif global. Perubahan tarif tidak mengubah tagihan yang sudah terbit.</p></div>
        </aside>
      </main>
    </div>
  </div>
  <div class="modal fade" id="modalGlobal" tabindex="-1" aria-labelledby="modalGlobalJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content">
        <div class="modal-header"><h2 class="modal-title tw-text-lg" id="modalGlobalJudul">Ubah tarif global</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body tw-flex tw-flex-col tw-gap-3"><div><label class="form-label" for="f-global">Tarif global baru (%)</label><input type="text" class="form-control" id="f-global" name="global" value="5" inputmode="decimal" required></div></div>
        <div class="modal-footer"><button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-hutan">Simpan</button></div>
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
