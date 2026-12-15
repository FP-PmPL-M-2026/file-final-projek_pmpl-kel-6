<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Kios saya · Ruang Kios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="tenant" data-page="kios">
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
        <p class="label-atas">Dasbor tenant</p>
        <h1 class="tw-mt-1 tw-text-[30px] tw-font-extrabold">Kios saya</h1>
        <p class="tw-mb-4 tw-mt-1 tw-text-sm tw-text-redup">Lihat informasi dan aktivitas kios Anda.</p>
        <div class="tw-grid tw-grid-cols-1 tw-items-start tw-gap-5 md:tw-grid-cols-2 ">
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <section class="kartu-gelap tw-p-4">
              <div class="tw-flex tw-justify-between"><span class="tw-text-[11px] tw-font-bold tw-tracking-[.12em] tw-text-[#dff57a]">KIOS A–12</span><span class="badge-s tw-bg-[#dff0b8] tw-text-[#173d2d]">Aktif</span></div>
              <div class="tw-mt-3 tw-flex tw-items-end tw-justify-between">
                <div><h2 class="tw-text-[28px]">Dapur Sari</h2><p class="tw-text-xs tw-text-white/70"><i class="bi bi-geo-alt"></i> Blok A · Lantai 1</p></div>
                <i class="bi bi-shop tw-text-5xl tw-text-[#8fbf8f]"></i>
              </div>
              <div class="tw-mt-3 tw-flex tw-justify-between tw-border-0 tw-border-t tw-border-solid tw-border-white/40 tw-pt-3 tw-text-[11px]"><span class="tw-text-white/70">Tenant terdaftar</span><strong>Sari Wulandari</strong></div>
            </section>
            <section>
              <h2 class="tw-mb-2 tw-text-base">Ringkasan kios</h2>
              <div class="tw-grid tw-grid-cols-2 tw-gap-2.5">
                <a href="iuran.php" class="kartu tw-p-3.5 tw-text-tinta"><p class="tw-text-[11px] tw-text-redup">Iuran Juni</p><p class="tw-my-1 tw-text-lg tw-font-bold">Rp350.000</p><span class="badge-s s-kuning">Belum lunas</span></a>
                <a href="laporan.php" class="kartu tw-p-3.5 tw-text-tinta"><p class="tw-text-[11px] tw-text-redup">Laporan aktif</p><p class="tw-my-1 tw-text-lg tw-font-bold" id="jmlLaporan">1 laporan</p><span class="badge-s s-hijau" id="statusLaporan">Dalam perbaikan</span></a>
              </div>
            </section>
          </div>
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <section>
              <h2 class="tw-mb-2 tw-text-base">Akses cepat</h2>
            <div class="kartu tw-px-3.5 tw-py-1">
              <a href="inventaris.php" class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta ">
                <span class="ikon-kotak"><i class="bi bi-box"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Inventaris kios</strong><span class="tw-block tw-text-[11px] tw-text-redup">Lihat 5 jenis barang terpasang</span></span>
                <i class="bi bi-chevron-right tw-text-redup"></i>
              </a>
              <a href="buat-laporan.php" class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta tw-border-0 tw-border-t tw-border-solid tw-border-garis">
                <span class="ikon-kotak"><i class="bi bi-plus-lg"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Buat laporan</strong><span class="tw-block tw-text-[11px] tw-text-redup">Komplain barang atau minta perbaikan</span></span>
                <i class="bi bi-chevron-right tw-text-redup"></i>
              </a>
              <a href="omzet.php" class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta tw-border-0 tw-border-t tw-border-solid tw-border-garis">
                <span class="ikon-kotak"><i class="bi bi-graph-up"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Input omzet</strong><span class="tw-block tw-text-[11px] tw-text-redup">Catat penjualan harian kios</span></span>
                <i class="bi bi-chevron-right tw-text-redup"></i>
              </a>
            </div>
            </section>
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
