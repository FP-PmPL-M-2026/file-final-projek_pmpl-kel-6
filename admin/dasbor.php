<?php
require_once __DIR__ . '/../config/koneksi.php';
$adminId = (int) ($_SESSION['id_user'] ?? 1);

// Ringkasan Kas (SUM & AVG per jenis_kas)
$kasRows = $pdo->query("
    SELECT
        jenis_kas,
        COALESCE(SUM(nominal), 0) AS total_nominal,
        COALESCE(AVG(nominal), 0) AS rata_nominal,
        COUNT(*) AS jumlah_data
    FROM buku_kas_transparansi
    GROUP BY jenis_kas
")->fetchAll();

$kasMap = [];
foreach ($kasRows as $r) {
    $kasMap[$r['jenis_kas']] = $r;
}
$totalKasMasuk  = (float) ($kasMap['pemasukan_iuran']['total_nominal'] ?? 0);
$totalKasKeluar = (float) ($kasMap['pengeluaran_perawatan']['total_nominal'] ?? 0);
$rataKasMasuk   = (float) ($kasMap['pemasukan_iuran']['rata_nominal'] ?? 0);
$rataKasKeluar  = (float) ($kasMap['pengeluaran_perawatan']['rata_nominal'] ?? 0);
$saldoKas       = $totalKasMasuk - $totalKasKeluar;


// Data diagram bulanan kas
$chartKas = $pdo->query("
    SELECT
        DATE_FORMAT(tanggal_transaksi, '%Y-%m') AS periode,
        COALESCE(SUM(CASE WHEN jenis_kas = 'pemasukan_iuran' THEN nominal ELSE 0 END), 0) AS pemasukan,
        COALESCE(SUM(CASE WHEN jenis_kas = 'pengeluaran_perawatan' THEN nominal ELSE 0 END), 0) AS pengeluaran
    FROM buku_kas_transparansi
    GROUP BY DATE_FORMAT(tanggal_transaksi, '%Y-%m')
    ORDER BY periode ASC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Dasbor · Food Court Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="admin" data-page="dasbor">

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
          <a href="dasbor.php" class="aktif" aria-current="page"><i class="bi bi-grid"></i>Dasbor</a>
          <a href="kios-tenant.php"><i class="bi bi-shop"></i>Kios &amp; Tenant</a>
          <a href="persentase-iuran.php"><i class="bi bi-percent"></i>Persentase Iuran</a>
          <a href="pembayaran-iuran.php"><i class="bi bi-wallet2"></i>Pembayaran Iuran</a>
          <a href="inventaris.php"><i class="bi bi-box"></i>Inventaris</a>
          <a href="perawatan-barang.php"><i class="bi bi-wrench"></i>Perawatan Barang</a>
          <a href="buku-kas.php"><i class="bi bi-journal-text"></i>Buku Kas</a>
          <?php require_once __DIR__ . '/../includes/sidebar_admin.php'; ?>
      </nav>
      <div class="tw-mt-auto tw-rounded-lg tw-bg-white/10 tw-p-3">
        <div class="tw-text-[10px] tw-font-bold tw-tracking-[.12em] tw-text-lime">AKSES ADMIN</div>
        <div class="tw-text-xs">Pengelola Food Court</div>
      </div>
    </aside>

    <div class="tw-min-w-0 tw-flex-1">
      <header class="tw-flex tw-h-[61px] tw-items-center tw-justify-between tw-bg-white tw-px-5 xl:tw-px-8">
        <div class="tw-text-redup">Ruang kerja <span class="tw-mx-2">/</span> <strong class="tw-text-tinta">Dasbor</strong></div>
        <span class="badge-s s-hijau tw-py-2"><i class="bi bi-shield-check"></i> Administrator</span>
      </header>
      <main class="tw-mx-auto tw-flex tw-max-w-[1600px] tw-flex-col tw-gap-4 tw-p-5 xl:tw-px-8 xl:tw-py-6">
        <section class="hero tw-flex tw-items-center tw-justify-between tw-gap-4 tw-px-7 tw-py-5">
          <div>
            <p class="tw-text-[11px] tw-font-bold tw-tracking-[.14em] tw-text-lime">OPERASIONAL FOOD COURT</p>
            <h1 class="tw-text-[34px] tw-leading-tight">Dasbor admin</h1>
            <p class="tw-mt-1 tw-text-sm tw-text-white/85">Pantau iuran, inventaris, dan perawatan kios dalam satu tempat.</p>
          </div>
          <select class="form-select tw-w-auto" id="bulanDasbor" aria-label="Pilih bulan"><option value="12450000|Mei">Mei 2026</option><option value="11900000|April">April 2026</option><option value="11000000|Maret">Maret 2026</option><option value="9800000|Februari">Februari 2026</option><option value="8700000|Januari">Januari 2026</option></select>
        </section>
        <section class="tw-grid tw-grid-cols-3 tw-gap-4">
          <article class="kartu tw-relative tw-p-4"><span class="ikon-kotak tw-absolute tw-right-4 tw-top-4"><i class="bi bi-shop"></i></span>
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Kios aktif</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="s1"><?php echo $totalKasMasuk?></p>
            <p class="tw-text-xs tw-text-redup">dari 26 kios terdaftar</p>
          </article>
          <article class="kartu tw-relative tw-p-4"><span class="ikon-kotak tw-absolute tw-right-4 tw-top-4"><i class="bi bi-box"></i></span>
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Inventaris tercatat</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="s2">128</p>
            <p class="tw-text-xs tw-text-redup">di kios dan area umum</p>
          </article>
          <article class="kartu tw-relative tw-p-4"><span class="ikon-kotak tw-absolute tw-right-4 tw-top-4"><i class="bi bi-wallet2"></i></span>
            <p class="tw-text-xs tw-font-semibold tw-text-redup">Iuran terverifikasi</p>
            <p class="tw-text-2xl tw-font-bold tw-tracking-tight xl:tw-text-[28px]" id="totalIuran">Rp12.450.000</p>
            <p class="tw-text-xs tw-text-redup"><span id="notaBulan">total penerimaan Mei 2026</span></p>
          </article>
        </section>
        <section class="tw-grid tw-grid-cols-[minmax(0,1.9fr)_minmax(0,1fr)] tw-gap-4">
          <div class="kartu tw-p-5">
            <div class="tw-flex tw-items-start tw-justify-between">
              <div><h2 class="tw-text-lg">Arus kas operasional</h2><p class="tw-text-redup">Iuran terverifikasi dan biaya perawatan</p></div>
              <a href="buku-kas.html" class="tw-font-bold tw-text-hutan">Buka buku kas <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="tw-my-3 tw-flex tw-gap-4 tw-text-[11px] tw-text-redup">
              <span><i class="bi bi-square-fill tw-text-[#276a4c]"></i> Pemasukan iuran</span><span><i class="bi bi-square-fill tw-text-[#bbd87f]"></i> Pengeluaran perawatan</span>
            </div>
            <div class="tw-flex tw-gap-3">
              <div class="tw-flex tw-h-[128px] tw-flex-col tw-justify-between tw-text-[10px] tw-text-redup"><span>Rp15 jt</span><span>Rp10 jt</span><span>Rp5 jt</span><span>Rp0</span></div>
              <div class="tw-flex tw-flex-1">
                <div class="tw-flex tw-flex-1 tw-flex-col tw-items-center">
                  <div class="tw-flex tw-h-[128px] tw-items-end tw-gap-0.5">
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#276a4c]" style="height:58.0%" data-bs-toggle="tooltip" title="Pemasukan Jan: Rp8.700.000" tabindex="0"></span>
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#bbd87f]" style="height:14.7%" data-bs-toggle="tooltip" title="Pengeluaran Jan: Rp2.200.000" tabindex="0"></span>
                  </div>
                  <span class="tw-mt-2 tw-text-[11px] tw-text-redup">Jan</span>
                </div>
                <div class="tw-flex tw-flex-1 tw-flex-col tw-items-center">
                  <div class="tw-flex tw-h-[128px] tw-items-end tw-gap-0.5">
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#276a4c]" style="height:65.3%" data-bs-toggle="tooltip" title="Pemasukan Feb: Rp9.800.000" tabindex="0"></span>
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#bbd87f]" style="height:18.0%" data-bs-toggle="tooltip" title="Pengeluaran Feb: Rp2.700.000" tabindex="0"></span>
                  </div>
                  <span class="tw-mt-2 tw-text-[11px] tw-text-redup">Feb</span>
                </div>
                <div class="tw-flex tw-flex-1 tw-flex-col tw-items-center">
                  <div class="tw-flex tw-h-[128px] tw-items-end tw-gap-0.5">
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#276a4c]" style="height:73.3%" data-bs-toggle="tooltip" title="Pemasukan Mar: Rp11.000.000" tabindex="0"></span>
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#bbd87f]" style="height:24.0%" data-bs-toggle="tooltip" title="Pengeluaran Mar: Rp3.600.000" tabindex="0"></span>
                  </div>
                  <span class="tw-mt-2 tw-text-[11px] tw-text-redup">Mar</span>
                </div>
                <div class="tw-flex tw-flex-1 tw-flex-col tw-items-center">
                  <div class="tw-flex tw-h-[128px] tw-items-end tw-gap-0.5">
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#276a4c]" style="height:79.3%" data-bs-toggle="tooltip" title="Pemasukan Apr: Rp11.900.000" tabindex="0"></span>
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#bbd87f]" style="height:20.7%" data-bs-toggle="tooltip" title="Pengeluaran Apr: Rp3.100.000" tabindex="0"></span>
                  </div>
                  <span class="tw-mt-2 tw-text-[11px] tw-text-redup">Apr</span>
                </div>
                <div class="tw-flex tw-flex-1 tw-flex-col tw-items-center">
                  <div class="tw-flex tw-h-[128px] tw-items-end tw-gap-0.5">
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#276a4c]" style="height:83.0%" data-bs-toggle="tooltip" title="Pemasukan Mei: Rp12.450.000" tabindex="0"></span>
                    <span class="tw-w-[22px] tw-rounded-t-[5px] tw-bg-[#bbd87f]" style="height:25.3%" data-bs-toggle="tooltip" title="Pengeluaran Mei: Rp3.800.000" tabindex="0"></span>
                  </div>
                  <span class="tw-mt-2 tw-text-[11px] tw-font-bold">Mei</span>
                </div>
              </div>
            </div>
          </div>
          <div class="kartu tw-p-4">
            <h2 class="tw-text-lg">Perlu tindak lanjut</h2>
            <p class="tw-mb-3 tw-text-redup">Prioritas kerja pengelola food court</p>
              <a href="pembayaran-iuran.html" class="tw-flex tw-items-center tw-gap-3 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-py-3 tw-text-tinta">
                <span class="ikon-kotak s-kuning"><i class="bi bi-wallet2"></i></span>
                <span class="tw-flex-1"><strong class="tw-block">Verifikasi pembayaran</strong><span class="tw-text-[11px] tw-text-redup">Bukti iuran menunggu ditinjau</span></span>
                <span class="badge-s s-kuning">6</span><i class="bi bi-chevron-right"></i>
              </a>
              <a href="perawatan-barang.html" class="tw-flex tw-items-center tw-gap-3 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-py-3 tw-text-tinta">
                <span class="ikon-kotak s-merah"><i class="bi bi-wrench"></i></span>
                <span class="tw-flex-1"><strong class="tw-block">Laporan kerusakan</strong><span class="tw-text-[11px] tw-text-redup">Inventaris perlu ditangani</span></span>
                <span class="badge-s s-merah">3</span><i class="bi bi-chevron-right"></i>
              </a>
              <a href="perawatan-barang.html" class="tw-flex tw-items-center tw-gap-3 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-py-3 tw-text-tinta">
                <span class="ikon-kotak s-hijau"><i class="bi bi-calendar"></i></span>
                <span class="tw-flex-1"><strong class="tw-block">Jadwal servis</strong><span class="tw-text-[11px] tw-text-redup">Terjadwal dalam 7 hari ke depan</span></span>
                <span class="badge-s s-hijau">2</span><i class="bi bi-chevron-right"></i>
              </a>
          </div>
        </section>
        <section class="kartu tw-p-5">
          <div class="tw-mb-3 tw-flex tw-items-start tw-justify-between">
            <div><h2 class="tw-text-lg">Pembayaran iuran terbaru</h2><p class="tw-text-redup">Bukti pembayaran yang dikirim oleh tenant.</p></div>
            <a href="pembayaran-iuran.html" class="btn btn-garis">Lihat semua pembayaran <i class="bi bi-arrow-right"></i></a>
          </div>
          <div class="table-responsive"><table class="table tabel">
            <thead><tr><th>Kios / Tenant</th><th>Periode</th><th>Tanggal pengajuan</th><th>Nominal iuran</th><th>Status</th><th class="text-end">Tindakan</th></tr></thead>
            <tbody>
                <tr><td><span class="badge-s s-hijau">A-07</span> <strong class="tw-ml-1 tw-text-tinta">Nasi Daun Jeruk</strong></td><td>Mei 2026</td><td>28 Mei 2026</td><td class="angka">Rp875.000</td><td><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Menunggu Verifikasi</span></td><td class="text-end"><a class="aksi aksi-solid" href="pembayaran-iuran.html?kios=A-07">Verifikasi <i class="bi bi-chevron-right"></i></a></td></tr>
                <tr><td><span class="badge-s s-hijau">B-03</span> <strong class="tw-ml-1 tw-text-tinta">Kopi Sudut</strong></td><td>Mei 2026</td><td>27 Mei 2026</td><td class="angka">Rp640.000</td><td><span class="badge-s s-kuning"><i class="bi bi-clock"></i> Menunggu Verifikasi</span></td><td class="text-end"><a class="aksi aksi-solid" href="pembayaran-iuran.html?kios=B-03">Verifikasi <i class="bi bi-chevron-right"></i></a></td></tr>
                <tr><td><span class="badge-s s-hijau">A-12</span> <strong class="tw-ml-1 tw-text-tinta">Bakmi Pojok</strong></td><td>Mei 2026</td><td>26 Mei 2026</td><td class="angka">Rp920.000</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Lunas</span></td><td class="text-end"><a class="aksi " href="pembayaran-iuran.html?kios=A-12">Lihat detail <i class="bi bi-chevron-right"></i></a></td></tr>
                <tr><td><span class="badge-s s-hijau">C-02</span> <strong class="tw-ml-1 tw-text-tinta">Sate Bara</strong></td><td>Mei 2026</td><td>25 Mei 2026</td><td class="angka">Rp1.150.000</td><td><span class="badge-s s-hijau"><i class="bi bi-check2"></i> Lunas</span></td><td class="text-end"><a class="aksi " href="pembayaran-iuran.html?kios=C-02">Lihat detail <i class="bi bi-chevron-right"></i></a></td></tr>
            </tbody>
          </table></div>
        </section>
      </main>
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
