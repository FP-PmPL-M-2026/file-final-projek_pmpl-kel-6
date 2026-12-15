<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Omzet · Ruang Kios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="tenant" data-page="omzet">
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
        <p class="label-atas">Penjualan · Kios A–12</p>
        <h1 class="tw-mt-1 tw-text-[30px] tw-font-extrabold">Omzet</h1>
        <p class="tw-mb-4 tw-mt-1 tw-text-sm tw-text-redup">Catat omzet harian dan lihat riwayat kios Anda.</p>
        <div class="tw-grid tw-grid-cols-1 tw-items-start tw-gap-5 md:tw-grid-cols-2 ">
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <section class="kartu-gelap tw-p-4">
              <p class="tw-text-[11px] tw-font-bold tw-tracking-[.1em] tw-text-[#dff57a]">TOTAL TERCATAT · JUNI 2026</p>
              <p class="tw-my-1 tw-text-[28px] tw-font-extrabold" id="totalOmzet">Rp3.950.000</p>
              <p class="tw-text-[11px] tw-text-white/70" id="jmlCatatan">Dari 3 catatan harian</p>
            </section>
            <form class="kartu tw-flex tw-flex-col tw-gap-2.5 tw-p-3.5" id="formOmzet" novalidate>
              <h2 class="tw-text-base">Input omzet harian</h2>
              <div><label class="form-label tw-text-xs tw-font-bold" for="tgl">Tanggal penjualan *</label><input type="date" class="form-control" id="tgl" name="tgl" value="2026-06-15" min="2026-06-01" max="2026-06-30" required><div class="invalid-feedback">Pilih tanggal di bulan Juni 2026.</div></div>
              <div><label class="form-label tw-text-xs tw-font-bold" for="total">Total penjualan (Rp) *</label><input class="form-control" id="total" name="total" inputmode="numeric" data-rupiah placeholder="Contoh: 1.250.000" required><div class="invalid-feedback">Isi total penjualan.</div></div>
              <button type="submit" class="btn btn-hutan tw-py-2.5"><i class="bi bi-check2"></i> Simpan omzet</button>
            </form>
          </div>
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <section>
              <h2 class="tw-mb-2 tw-text-base">Riwayat terbaru</h2>
              <div class="kartu tw-px-3.5 tw-py-1" id="riwayatOmzet">
                <div class="tw-flex tw-justify-between tw-py-2 tw-text-xs "><span class="tw-text-redup">14 Juni 2026</span><strong>Rp1.450.000</strong></div><div class="tw-flex tw-justify-between tw-py-2 tw-text-xs tw-border-0 tw-border-t tw-border-solid tw-border-garis"><span class="tw-text-redup">13 Juni 2026</span><strong>Rp1.250.000</strong></div><div class="tw-flex tw-justify-between tw-py-2 tw-text-xs tw-border-0 tw-border-t tw-border-solid tw-border-garis"><span class="tw-text-redup">12 Juni 2026</span><strong>Rp1.250.000</strong></div>
              </div>
            </section>
          </div>
        </div><br>
        <!-- Diagram's -->
        <div class="card draggable tw-grid tw-grid-cols-1 tw-items-start tw-gap-5">
          <div class="card-header bg-transparent">
            <h5 class="h3 mb-0">Grafik Omzet</h5>
          </div>
          <div class="card-body">
            <div class="chart">
              <canvas id="chart-bars" class="chart-bar chart-canvas"></canvas>
            </div>
          </div>
        </div>
        <script>
var chartsBar = document.querySelectorAll(".chart-bar");

chartsBar.forEach(function(chart) {
   if (!chart.getAttribute('data-chart-initialized')) {
    
    new Chart(chart, {
       type: "bar",
       data: {
         labels: ["Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
         datasets: [
           {
             label: "Sales",
             tension: 0.4,
             borderWidth: 0,
             pointRadius: 0,
             backgroundColor: "#fb6340",
             data: [25, 20, 30, 22, 17, 29],
             maxBarThickness: 10,
           },
         ],
       },
       options: {
         responsive: true,
         maintainAspectRatio: false,
         legend: {
           display: false,
         },
         tooltips: {
           enabled: true,
           mode: "index",
           intersect: false,
         },
         scales: {
           yAxes: [
             {
               gridLines: {
                 borderDash: [2],
                 borderDashOffset: [2],
                 drawTicks: false,
                 drawBorder: false,
                 lineWidth: 1,
                 zeroLineWidth: 0,
                 zeroLineBorderDash: [0],
                 zeroLineBorderDashOffset: [2],
               },
               ticks: {
                 beginAtZero: true,
                 padding: 10,
                 fontSize: 13,
                 lineHeight: 5,
                 fontColor: "#8898aa",
                 fontFamily: "Open Sans",
               },
             },
           ],
           xAxes: [
             {
               gridLines: {
                 display: false,
                 drawBorder: false,
                 drawOnChartArea: false,
                 drawTicks: false,
               },
               ticks: {
                 padding: 20,
                 fontSize: 13,
                 fontColor: "#8898aa",
                 fontFamily: "Open Sans",
               },
             },
           ],
         },
       },
    }); 
    chart.setAttribute("data-chart-initialized", "true");
  }
});
</script>
  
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
