<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Inventaris kios · Ruang Kios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="tenant" data-page="inventaris">
  <!-- Sidebar (desktop) -->
  <aside class="tw-fixed tw-inset-y-0 tw-left-0 tw-hidden tw-w-60 tw-flex-col tw-border-0 tw-border-r tw-border-solid tw-border-garis tw-bg-white tw-p-4 lg:tw-flex">
    <div class="tw-mb-6 tw-flex tw-items-center tw-gap-2 tw-px-2">
          <span class="tw-grid tw-h-[30px] tw-w-[30px] tw-place-items-center tw-rounded-lg tw-bg-[#173d2d] tw-text-[#dff57a]"><i class="bi bi-shop"></i></span>
          <strong class="tw-text-lg">Ruang Kios</strong>
    </div>
     <nav class="nav-tenant tw-flex tw-flex-col tw-gap-1">
        <a href="kios.php"><i class="bi bi-shop"></i><span>Kios</span></a>
        <a href="iuran.php" class="aktif" aria-current="page"><i class="bi bi-receipt"></i><span>Iuran</span></a>
        <a href="inventaris.php"><i class="bi bi-box"></i><span>Inventaris</span></a>
        <a href="laporan.php"><i class="bi bi-file-earmark-text"></i><span>Laporan</span></a>
        <a href="omzet.php"><i class="bi bi-graph-up"></i><span>Omzet</span></a>
    </nav>
  </aside>

  <div class="lg:tw-pl-60">
    <div class="tw-mx-auto tw-max-w-xl tw-px-5 tw-pb-28 tw-pt-4 md:tw-max-w-3xl lg:tw-max-w-5xl lg:tw-px-8 lg:tw-pb-10">
      <header class="tw-flex tw-h-12 tw-items-center tw-justify-between">
        <div class="tw-flex tw-items-center tw-gap-2 lg:tw-invisible">
          <span class="tw-grid tw-h-[30px] tw-w-[30px] tw-place-items-center tw-rounded-lg tw-bg-[#173d2d] tw-text-[#dff57a]"><i class="bi bi-shop"></i></span>
          <strong class="tw-text-lg">Ruang Kios</strong>
        </div>
        <div class="tw-flex tw-flex-cols-2 tw-items-start tw-gap-5 md:tw-flex">
          <span class="badge-s s-hijau">TENANT</span>
            <a href ="/index.html" class="btn btn-danger tw-py-3"><i class="bi bi-box-arrow-right"></i></a>
        </div>
      </header>
      <main class="tw-mt-4">
        <p class="label-atas">Aset · Kios A–12</p>
        <h1 class="tw-mt-1 tw-text-[30px] tw-font-extrabold">Inventaris kios</h1>
        <p class="tw-mb-4 tw-mt-1 tw-text-sm tw-text-redup">Lihat barang yang terpasang di kios Anda.</p>
        <div class="tw-grid tw-grid-cols-1 tw-items-start tw-gap-5 md:tw-grid-cols-2 ">
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <div class="tw-flex tw-items-center tw-justify-between tw-rounded-xl tw-bg-[#e7f1e9] tw-p-3.5">
              <strong class="tw-text-[13px]">5 jenis barang</strong><span class="badge-s tw-bg-white tw-text-hutan">1 dalam perbaikan</span>
            </div>
            <a href="buat-laporan.html" class="btn btn-hutan tw-hidden tw-py-3 md:tw-block"><i class="bi bi-plus-lg"></i> Laporkan kerusakan</a>
          </div>
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <section>
              <h2 class="tw-mb-2 tw-text-base">Daftar barang</h2>
            <div class="kartu tw-px-3.5 tw-py-1">
              <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta ">
                <span class="ikon-kotak"><i class="bi bi-door-closed"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Kulkas</strong><span class="tw-block tw-text-[11px] tw-text-redup">INV-012 · 1 unit</span></span>
                <span class="badge-s s-kuning">Dalam perbaikan</span>
              </div>
              <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta tw-border-0 tw-border-t tw-border-solid tw-border-garis">
                <span class="ikon-kotak"><i class="bi bi-fire"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Kompor</strong><span class="tw-block tw-text-[11px] tw-text-redup">INV-013 · 1 unit</span></span>
                <span class="badge-s s-hijau">Baik</span>
              </div>
              <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta tw-border-0 tw-border-t tw-border-solid tw-border-garis">
                <span class="ikon-kotak"><i class="bi bi-table"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Meja</strong><span class="tw-block tw-text-[11px] tw-text-redup">INV-014 · 2 unit</span></span>
                <span class="badge-s s-hijau">Baik</span>
              </div>
              <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta tw-border-0 tw-border-t tw-border-solid tw-border-garis">
                <span class="ikon-kotak"><i class="bi bi-person-workspace"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Kursi</strong><span class="tw-block tw-text-[11px] tw-text-redup">INV-015 · 4 unit</span></span>
                <span class="badge-s s-hijau">Baik</span>
              </div>
              <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta tw-border-0 tw-border-t tw-border-solid tw-border-garis">
                <span class="ikon-kotak"><i class="bi bi-fan"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Kipas angin</strong><span class="tw-block tw-text-[11px] tw-text-redup">INV-016 · 1 unit</span></span>
                <span class="badge-s s-hijau">Baik</span>
              </div>
            </div>
            </section>
            <a href="buat-laporan.php" class="btn btn-hutan tw-py-3 md:tw-hidden"><i class="bi bi-plus-lg"></i> Laporkan kerusakan</a>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Navigasi bawah (HP & tablet) -->
 <nav class="nav-tenant bawah-aman tw-fixed tw-inset-x-0 tw-bottom-0 tw-z-20 tw-grid tw-grid-cols-5 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-bg-white tw-pt-2 lg:tw-hidden">
        <a href="kios.php" class="aktif" aria-current="page"><i class="bi bi-shop"></i><span>Kios</span></a>
        <a href="iuran.php"><i class="bi bi-receipt"></i><span>Iuran</span></a>
        <a href="inventaris.php"><i class="bi bi-box"></i><span>Inventaris</span></a>
        <a href="laporan.php"><i class="bi bi-file-earmark-text"></i><span>Laporan</span></a>
        <a href="omzet.php"><i class="bi bi-graph-up"></i><span>Omzet</span></a>
  </nav>
  <div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="toast" class="toast text-bg-dark border-0" role="status"><div class="toast-body"></div></div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/common.js"></script>
  <script src="../assets/js/tenant.js"></script>
</body>
</html>
