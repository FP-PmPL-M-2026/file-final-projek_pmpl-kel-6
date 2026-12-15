<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Daftar akun admin · Food Court</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="admin auth-admin" data-peran="admin" data-mode="daftar">
  <div class="hanya-desktop tw-min-h-screen tw-flex-col tw-items-center tw-justify-center tw-gap-3 tw-bg-gelap tw-p-8 tw-text-center tw-text-white">
    <i class="bi bi-laptop tw-text-6xl tw-text-lime"></i>
    <h2 class="tw-text-xl">Panel admin hanya untuk desktop</h2>
    <p class="tw-max-w-xs tw-text-sm tw-text-white/70">Buka halaman ini di komputer, laptop, atau MacBook dengan lebar layar minimal 1024 px.</p>
  </div>
  <div class="app-admin tw-grid tw-min-h-screen tw-grid-cols-[minmax(0,1fr)_minmax(0,1fr)] tw-text-[14px]">
    <aside class="panel-kiri tw-relative tw-flex tw-flex-col tw-justify-between tw-overflow-hidden tw-p-12 tw-text-white">
      <div class="tw-flex tw-items-center tw-gap-3">
        <span class="tw-grid tw-h-11 tw-w-11 tw-place-items-center tw-rounded-xl tw-bg-lime tw-text-xl tw-text-gelap"><i class="bi bi-shop"></i></span>
        <div><div class="tw-text-lg tw-font-bold tw-leading-tight">Food Court</div><div class="tw-text-[10px] tw-font-semibold tw-tracking-[.16em] tw-text-white/60">PANEL PENGELOLA</div></div>
      </div>
      <div class="tw-max-w-[480px]">
        <span class="badge-s tw-bg-white/10 tw-text-lime tw-tracking-widest"><i class="bi bi-shield-check"></i> AKSES ADMIN</span>
        <h2 class="tw-mt-4 tw-text-[44px] tw-leading-[1.1] xl:tw-text-5xl">Kelola operasional food court</h2>
        <p class="tw-mb-8 tw-mt-3 tw-text-base tw-text-white/75">Pantau iuran, inventaris, dan perawatan kios dalam satu tempat.</p>
        <div class="tw-flex tw-flex-col tw-gap-4 tw-rounded-2xl tw-border tw-border-solid tw-border-white/15 tw-bg-white/5 tw-p-5">
          <p class="tw-text-[11px] tw-font-bold tw-tracking-[.14em] tw-text-white/70">MODUL OPERASIONAL</p>
          <div class="tw-flex tw-items-center tw-gap-3"><span class="ikon-kotak !tw-bg-white/10 !tw-text-lime"><i class="bi bi-shop"></i></span><div class="tw-flex-1"><p class="tw-text-sm tw-font-bold">Kios &amp; tenant</p><p class="tw-text-xs tw-text-white/60">Kelola data kios dan pemiliknya.</p></div><span class="tw-text-xs tw-text-white/60">01</span></div><div class="tw-flex tw-items-center tw-gap-3"><span class="ikon-kotak !tw-bg-white/10 !tw-text-lime"><i class="bi bi-wallet2"></i></span><div class="tw-flex-1"><p class="tw-text-sm tw-font-bold">Pembayaran iuran</p><p class="tw-text-xs tw-text-white/60">Tinjau dan verifikasi pembayaran.</p></div><span class="tw-text-xs tw-text-white/60">02</span></div><div class="tw-flex tw-items-center tw-gap-3"><span class="ikon-kotak !tw-bg-white/10 !tw-text-lime"><i class="bi bi-box"></i></span><div class="tw-flex-1"><p class="tw-text-sm tw-font-bold">Inventaris &amp; perawatan</p><p class="tw-text-xs tw-text-white/60">Pantau aset dan laporan kerusakan.</p></div><span class="tw-text-xs tw-text-white/60">03</span></div>
        </div>
      </div>
      <div class="tw-flex tw-justify-between tw-text-[11px] tw-font-semibold tw-tracking-[.14em] tw-text-white/60"><span>KHUSUS TIM PENGELOLA</span><span>FOOD COURT</span></div>
    </aside>
    <main class="tw-flex tw-flex-col tw-bg-kertas tw-px-10 tw-py-8">
      <div class="tw-flex tw-justify-between tw-text-xs"><span class="tw-font-bold tw-tracking-[.16em] tw-text-redup">PORTAL ADMIN</span><span class="tw-font-semibold tw-text-hutan"><i class="bi bi-lock"></i> Akses terbatas</span></div>
      <div class="tw-flex tw-flex-1 tw-items-center tw-justify-center">
        <div class="tw-w-full tw-max-w-[448px]">
          <h1 class="tw-text-[34px]">Daftar akun admin</h1>
          <p class="tw-mb-5 tw-mt-2 tw-text-base tw-text-redup">Gunakan kode undangan dari tim pengelola untuk membuat akun admin.</p>
          <form id="formAuth" class="tw-flex tw-flex-col tw-gap-3.5" novalidate>
            <div class="alert alert-danger tw-hidden tw-py-2 tw-text-[13px]" role="alert" id="galat"></div>
          <div>
            <label class="form-label" for="nama">Nama lengkap</label>
            <div class="tw-relative">
              <i class="bi bi-person tw-pointer-events-none tw-absolute tw-left-3.5 tw-top-1/2 tw--translate-y-1/2 tw-text-redup"></i>
              <input type="text" class="form-control in-ikon" id="nama" name="nama" placeholder="Nama sesuai data pengelola" autocomplete="name"  required>
              
              <div class="invalid-feedback"></div>
            </div>
          </div>
          <div>
            <label class="form-label" for="email">Email pengelola</label>
            <div class="tw-relative">
              <i class="bi bi-envelope tw-pointer-events-none tw-absolute tw-left-3.5 tw-top-1/2 tw--translate-y-1/2 tw-text-redup"></i>
              <input type="email" class="form-control in-ikon" id="email" name="email" placeholder="nama@contoh.com" autocomplete="email"  required>
              
              <div class="invalid-feedback"></div>
            </div>
          </div>
          <div>
            <label class="form-label" for="kode">Kode undangan</label>
            <div class="tw-relative">
              <i class="bi bi-key tw-pointer-events-none tw-absolute tw-left-3.5 tw-top-1/2 tw--translate-y-1/2 tw-text-redup"></i>
              <input type="text" class="form-control in-ikon" id="kode" name="kode" placeholder="Masukkan kode dari tim pengelola" autocomplete="off"  required>
              
              <div class="invalid-feedback"></div>
            </div>
          </div>
          <div>
            <label class="form-label" for="sandi">Kata sandi</label>
            <div class="tw-relative">
              <i class="bi bi-lock tw-pointer-events-none tw-absolute tw-left-3.5 tw-top-1/2 tw--translate-y-1/2 tw-text-redup"></i>
              <input type="password" class="form-control in-ikon in-mata" id="sandi" name="sandi" placeholder="Buat kata sandi" autocomplete="new-password"  required>
              <button type="button" class="tw-absolute tw-right-3 tw-top-1/2 tw--translate-y-1/2 tw-border-0 tw-bg-transparent tw-p-1 tw-text-redup" data-mata="sandi" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
              <div class="invalid-feedback"></div>
            </div><div class="form-text">Minimal 8 karakter.</div>
          </div>
          <div>
            <label class="form-label" for="ulang">Konfirmasi kata sandi</label>
            <div class="tw-relative">
              <i class="bi bi-lock tw-pointer-events-none tw-absolute tw-left-3.5 tw-top-1/2 tw--translate-y-1/2 tw-text-redup"></i>
              <input type="password" class="form-control in-ikon in-mata" id="ulang" name="ulang" placeholder="Ulangi kata sandi" autocomplete="new-password"  required>
              <button type="button" class="tw-absolute tw-right-3 tw-top-1/2 tw--translate-y-1/2 tw-border-0 tw-bg-transparent tw-p-1 tw-text-redup" data-mata="ulang" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
              <div class="invalid-feedback"></div>
            </div>
          </div>
            <button type="submit" class="btn btn-hutan tw-mt-2 tw-py-3 tw-text-sm">Daftar sebagai admin <i class="bi bi-arrow-right"></i></button>
          </form>
          <p class="tw-mt-4 tw-text-center tw-text-[13px] tw-text-redup">Sudah punya akun admin? <a href="masuk.html" class="tw-font-bold tw-text-hutan">Masuk</a></p>
        </div>
      </div>
      <p class="tw-text-center tw-text-xs tw-text-redup">Butuh bantuan? Hubungi tim pengelola Food Court.</p>
    </main>
  </div>
  <div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="toast" class="toast text-bg-dark border-0" role="status"><div class="toast-body"></div></div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/common.js"></script>
  <script src="../assets/js/auth.js"></script>
</body>
</html>
