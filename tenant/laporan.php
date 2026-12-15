<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tenant') {
    header('Location: masuk.php');
    exit;
}

$ringkasan = $pdo->query("
    SELECT
        COALESCE(SUM(CASE WHEN jenis_kas = 'pemasukan_iuran' THEN nominal ELSE 0 END), 0) AS total_pemasukan,
        COALESCE(SUM(CASE WHEN jenis_kas = 'pengeluaran_perawatan' THEN nominal ELSE 0 END), 0) AS total_pengeluaran
    FROM buku_kas_transparansi
")->fetch();

$saldoBersih = (float)$ringkasan['total_pemasukan'] - (float)$ringkasan['total_pengeluaran'];

$kasList = $pdo->query("
    SELECT jenis_kas, judul_transaksi, keterangan, nominal, tanggal_transaksi
    FROM buku_kas_transparansi
    ORDER BY tanggal_transaksi DESC, id_kas DESC
")->fetchAll();

// Ambil data kios milik tenant aktif (jika tersedia)
$stmtKios = $pdo->prepare("SELECT * FROM tenants WHERE id_user = :id_user LIMIT 1");
$stmtKios->execute(['id_user' => (int)$_SESSION['user_id']]);
$kiosAktif = $stmtKios->fetch();

// Ambil laporan/perawatan aktif & riwayat dari database jika ada
$laporanAktif = [];
$riwayatLaporan = [];
if ($kiosAktif) {
    $stmtLap = $pdo->prepare("
        SELECT lp.*, ia.nama_barang, ia.kode_aset
        FROM log_perawatan lp
        JOIN inventaris_aset ia ON ia.id_aset = lp.id_aset
        WHERE ia.id_tenant = :id_tenant
        ORDER BY lp.created_at DESC
    ");
    $stmtLap->execute(['id_tenant' => (int)$kiosAktif['id_tenant']]);
    foreach ($stmtLap->fetchAll() as $item) {
        if (in_array($item['status_perawatan'], ['dilaporkan', 'diproses'], true)) {
            $laporanAktif[] = $item;
        } else {
            $riwayatLaporan[] = $item;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Laporan saya · Ruang Kios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="tenant" data-page="laporan">
  <!-- Sidebar (desktop) -->
  <aside class="tw-fixed tw-inset-y-0 tw-left-0 tw-hidden tw-w-60 tw-flex-col tw-border-0 tw-border-r tw-border-solid tw-border-garis tw-bg-white tw-p-4 lg:tw-flex">
    <div class="tw-mb-6 tw-flex tw-items-center tw-gap-2 tw-px-2">
          <span class="tw-grid tw-h-[30px] tw-w-[30px] tw-place-items-center tw-rounded-lg tw-bg-[#173d2d] tw-text-[#dff57a]"><i class="bi bi-shop"></i></span>
          <strong class="tw-text-lg">Ruang Kios</strong>
    </div>
    <nav class="nav-tenant tw-flex tw-flex-col tw-gap-1">
        <a href="kios.php"><i class="bi bi-shop"></i><span>Kios</span></a>
        <a href="iuran.php"><i class="bi bi-receipt"></i><span>Iuran</span></a>
        <a href="inventaris.php"><i class="bi bi-box"></i><span>Inventaris</span></a>
        <a href="laporan.php" class="aktif" aria-current="page"><i class="bi bi-file-earmark-text"></i><span>Laporan</span></a>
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
        <p class="label-atas">Layanan · Kios A–12</p>
        <h1 class="tw-mt-1 tw-text-[30px] tw-font-extrabold">Laporan saya</h1>
        <p class="tw-mb-4 tw-mt-1 tw-text-sm tw-text-redup">Ajukan komplain dan pantau tindak lanjutnya.</p>
        <div class="tw-grid tw-grid-cols-1 tw-items-start tw-gap-5 md:tw-grid-cols-2 ">
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <a href="buat-laporan.php" class="btn btn-hutan tw-py-3"><i class="bi bi-plus-lg"></i> Buat laporan</a>
            <section>
              <h2 class="tw-mb-2 tw-text-base">Sedang ditangani</h2>
              <div class="tw-flex tw-flex-col tw-gap-2.5" id="daftarAktif">
              <article class="kartu tw-p-3.5">
                <div class="tw-flex tw-items-center tw-justify-between"><span class="tw-text-[11px] tw-font-bold tw-text-redup">LP-027</span><span class="badge-s s-kuning">Dalam perbaikan</span></div>
                <h3 class="tw-mt-2 tw-text-base">Kulkas tidak dingin</h3><p class="tw-text-[11px] tw-text-redup">Permintaan perbaikan · 12 Juni 2026</p><a href="status-perbaikan.html?id=LP-027" class="tw-mt-2 tw-block tw-pt-2 tw-text-xs tw-font-bold tw-text-hutan tw-border-0 tw-border-t tw-border-solid tw-border-garis">Lihat status perbaikan <i class="bi bi-arrow-right"></i></a>
              </article>
              </div>
            </section>
          </div>
          <div class="tw-flex tw-min-w-0 tw-flex-col tw-gap-4">
            <section>
              <h2 class="tw-mb-2 tw-text-base">Riwayat laporan</h2>
              <article class="kartu tw-p-3.5">
                <div class="tw-flex tw-items-center tw-justify-between"><span class="tw-text-[11px] tw-font-bold tw-text-redup">LP-019</span><span class="badge-s s-hijau">Selesai</span></div>
                <h3 class="tw-mt-2 tw-text-base">Kursi tidak stabil</h3><p class="tw-text-[11px] tw-text-redup">Komplain barang · 3 Juni 2026</p>
              </article>
            </section>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Navigasi bawah (HP & tablet) -->
  <nav class="nav-tenant bawah-aman tw-fixed tw-inset-x-0 tw-bottom-0 tw-z-20 tw-grid tw-grid-cols-5 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-bg-white tw-pt-2 lg:tw-hidden">
        <a href="kios.php"><i class="bi bi-shop"></i><span>Kios</span></a>
        <a href="iuran.php"><i class="bi bi-receipt"></i><span>Iuran</span></a>
        <a href="inventaris.php"><i class="bi bi-box"></i><span>Inventaris</span></a>
        <a href="laporan.php" class="aktif" aria-current="page"><i class="bi bi-file-earmark-text"></i><span>Laporan</span></a>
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
