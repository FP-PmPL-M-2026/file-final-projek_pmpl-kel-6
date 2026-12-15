<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Iuran kios · Ruang Kios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="tenant" data-page="iuran">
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
            <a href ="masuk.php" class="btn btn-danger tw-py-3"><i class="bi bi-box-arrow-right"></i></a>
        </div>
      </header>
      <main class="tw-mt-4 mb-4">
        <p class="label-atas">Keuangan · Kios A–12</p>
        <h1 class="tw-mt-1 tw-text-[30px] tw-font-extrabold">Iuran kios</h1>
        <p class="tw-mb-4 tw-mt-1 tw-text-sm tw-text-redup">Lihat tagihan dan riwayat iuran kios Anda.</p>
        <div class="tw-grid tw-grid-cols-1 tw-items-start tw-gap-5 md:tw-grid-cols-2 ">
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <section class="kartu-gelap tw-p-4">
              <div class="tw-flex tw-justify-between"><span class="tw-text-[11px] tw-font-bold tw-text-[#dff57a]">JUNI 2026</span><span class="badge-s s-kuning">Belum lunas</span></div>
              <p class="tw-mt-3 tw-text-[32px] tw-font-extrabold">Rp350.000</p>
              <p class="tw-text-xs tw-text-white/70">Jatuh tempo 30 Juni 2026</p>
            </section>
            <div class="tw-grid tw-grid-cols-1 tw-items-start tw-gap-5 md:tw-grid">
            <a href ="bayar-iuran.php" class="btn btn-hutan tw-py-3"><i class="bi bi-wallet2"></i> Bayar Iuran</a>
            </div>
            <section class="kartu tw-p-3.5 tw-text-xs">
              <h2 class="tw-mb-2 tw-text-base">Rincian tagihan</h2>
              <div class="tw-flex tw-justify-between tw-py-1 "><span class="tw-text-redup">Iuran pengelolaan</span><strong>Rp300.000</strong></div><div class="tw-flex tw-justify-between tw-py-1 "><span class="tw-text-redup">Iuran kebersihan</span><strong>Rp50.000</strong></div><div class="tw-flex tw-justify-between tw-py-1 tw-mt-2 !tw-pt-2 tw-border-0 tw-border-t tw-border-solid tw-border-garis"><span class="tw-text-redup">Total tagihan</span><strong>Rp350.000</strong></div>
            </section>
          </div>
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <section>
              <h2 class="tw-mb-2 tw-text-base">Riwayat iuran</h2>
            <div class="kartu tw-px-3.5 tw-py-1">
              <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta ">
                <span class="ikon-kotak"><i class="bi bi-receipt"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Mei 2026</strong><span class="tw-block tw-text-[11px] tw-text-redup">Rp350.000 · 23 Mei 2026</span></span>
                <span class="badge-s s-hijau">Lunas</span>
              </div>
              <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta tw-border-0 tw-border-t tw-border-solid tw-border-garis">
                <span class="ikon-kotak"><i class="bi bi-receipt"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">April 2026</strong><span class="tw-block tw-text-[11px] tw-text-redup">Rp350.000 · 21 Apr 2026</span></span>
                <span class="badge-s s-hijau">Lunas</span>
              </div>
              <div class="tw-flex tw-items-center tw-gap-3 tw-py-2.5 tw-text-tinta tw-border-0 tw-border-t tw-border-solid tw-border-garis">
                <span class="ikon-kotak"><i class="bi bi-receipt"></i></span>
                <span class="tw-min-w-0 tw-flex-1"><strong class="tw-block tw-text-[13px]">Maret 2026</strong><span class="tw-block tw-text-[11px] tw-text-redup">Rp350.000 · 24 Mar 2026</span></span>
                <span class="badge-s s-hijau">Lunas</span>
              </div>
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
