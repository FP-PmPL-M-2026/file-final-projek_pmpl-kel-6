<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Buat laporan · Ruang Kios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="tenant" data-page="buat-laporan">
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
        <a href="laporan.php" class="tw-flex tw-items-center tw-gap-3 tw-text-tinta" aria-label="Kembali"><i class="bi bi-arrow-left tw-text-lg tw-text-hutan"></i><strong class="tw-text-base">Buat laporan</strong></a>
        <div class="tw-flex tw-flex-cols-2 tw-items-start tw-gap-5 md:tw-flex">
          <span class="badge-s s-hijau">TENANT</span>
            <a href ="/index.html" class="btn btn-danger tw-py-3"><i class="bi bi-box-arrow-right"></i></a>
        </div>      </header>
      <main class="tw-mt-4">
        <p class="label-atas">Layanan · Kios A–12</p>
        <h1 class="tw-mt-1 tw-text-[30px] tw-font-extrabold">Buat laporan</h1>
        <p class="tw-mb-4 tw-mt-1 tw-text-sm tw-text-redup">Laporkan kendala pada barang di kios Anda.</p>
        <form id="formLaporan" class="tw-flex tw-max-w-2xl tw-flex-col tw-gap-3" novalidate>
          <fieldset>
            <legend class="tw-mb-1.5 tw-text-xs tw-font-bold">Jenis laporan *</legend>
            <div class="tw-grid tw-grid-cols-2 tw-gap-2">
              <input type="radio" class="btn-check" name="jenis" id="jKomplain" value="Komplain barang">
              <label class="btn btn-garis tw-py-2 tw-text-xs" for="jKomplain"><i class="bi bi-file-earmark-text"></i> Komplain barang</label>
              <input type="radio" class="btn-check" name="jenis" id="jPerbaikan" value="Permintaan perbaikan" checked>
              <label class="btn btn-garis tw-py-2 tw-text-xs" for="jPerbaikan"><i class="bi bi-wrench"></i> Perbaikan</label>
            </div>
          </fieldset>
          <div><label class="form-label tw-text-xs tw-font-bold" for="barang">Barang yang dilaporkan *</label>
            <select class="form-select" id="barang" name="barang" required>
              <option value="">Pilih barang inventaris</option>
              <option>Kulkas · INV-012</option><option>Kompor · INV-013</option><option>Meja · INV-014</option><option>Kursi · INV-015</option><option>Kipas angin · INV-016</option>
            </select><div class="invalid-feedback">Pilih barang yang bermasalah.</div></div>
          <div><label class="form-label tw-text-xs tw-font-bold" for="judul">Judul laporan *</label>
            <input class="form-control" id="judul" name="judul" maxlength="80" placeholder="Contoh: Kulkas tidak dingin" required><div class="invalid-feedback">Judul wajib diisi.</div></div>
          <div><label class="form-label tw-text-xs tw-font-bold" for="deskripsi">Deskripsi kendala *</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" maxlength="500" placeholder="Jelaskan kerusakan atau masalah yang Anda temukan." required></textarea><div class="invalid-feedback">Deskripsi wajib diisi.</div></div>
          <div class="tw-flex tw-items-center tw-gap-3 tw-rounded-xl tw-bg-[#e7f1e9] tw-p-3 tw-text-xs tw-text-hutan"><i class="bi bi-info-circle tw-text-base"></i><span>Tanda * wajib diisi. Pantau tindak lanjut di Laporan saya.</span></div>
          <button type="submit" class="btn btn-hutan tw-hidden tw-py-3 lg:tw-block"><i class="bi bi-arrow-right"></i> Kirim laporan</button>
        </form>
      </main>
    </div>
  </div>

  <div class="bawah-aman tw-fixed tw-inset-x-0 tw-bottom-0 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-bg-white tw-px-5 tw-pt-2.5 lg:tw-hidden">
    <button type="submit" form="formLaporan" class="btn btn-hutan tw-mx-auto tw-block tw-w-full tw-max-w-2xl tw-py-2.5"><i class="bi bi-arrow-right"></i> Kirim laporan</button>
  </div>
  <div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="toast" class="toast text-bg-dark border-0" role="status"><div class="toast-body"></div></div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/common.js"></script>
  <script src="../assets/js/tenant.js"></script>
</body>
</html>
