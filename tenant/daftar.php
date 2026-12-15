<?php
require_once __DIR__ . '/../config/koneksi.php';

// Jika sudah login, arahkan sesuai peran
if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: ../admin/dasbor.php');
        exit;
    }
    if ($_SESSION['role'] === 'tenant') {
        header('Location: kios.php');
        exit;
    }
}

$error = '';
$success = '';

$namaLengkap = '';
$email = '';
$kodeKios = '';
$namaKios = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';
    $kodeKios = strtoupper(trim($_POST['kode_kios'] ?? ''));
    $namaKios = trim($_POST['nama_kios'] ?? '');

    if ($namaLengkap === '' || $email === '' || $password === '' || $kodeKios === '' || $namaKios === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Kata sandi minimal 6 karakter.';
    } elseif ($password !== $konfirmasiPassword) {
        $error = 'Konfirmasi kata sandi tidak cocok.';
    } else {
        try {
            // Cek duplikasi email di tabel users
            $stmtCekEmail = $pdo->prepare("SELECT id_user FROM users WHERE email = :email LIMIT 1");
            $stmtCekEmail->execute(['email' => $email]);
            if ($stmtCekEmail->fetch()) {
                $error = 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.';
            } else {
                // Cek duplikasi kode_kios di tabel tenants
                $stmtCekKios = $pdo->prepare("SELECT id_tenant FROM tenants WHERE kode_kios = :kode_kios LIMIT 1");
                $stmtCekKios->execute(['kode_kios' => $kodeKios]);
                if ($stmtCekKios->fetch()) {
                    $error = 'Kode kios "' . htmlspecialchars($kodeKios) . '" sudah digunakan.';
                } else {
                    $pdo->beginTransaction();

                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                    // Insert akun baru dengan role 'tenant'
                    $stmtUser = $pdo->prepare("
                        INSERT INTO users (nama_lengkap, email, password_hash, role, is_active)
                        VALUES (:nama_lengkap, :email, :password_hash, 'tenant', TRUE)
                    ");
                    $stmtUser->execute([
                        'nama_lengkap'  => $namaLengkap,
                        'email'         => $email,
                        'password_hash' => $passwordHash,
                    ]);
                    $idUserBaru = (int) $pdo->lastInsertId();

                    // Insert data kios awal dengan tarif default 10.00% (dapat diubah Admin)
                    $stmtTenant = $pdo->prepare("
                        INSERT INTO tenants (id_user, kode_kios, nama_kios, persentase_iuran, status_kios)
                        VALUES (:id_user, :kode_kios, :nama_kios, 10.00, 'aktif')
                    ");
                    $stmtTenant->execute([
                        'id_user'   => $idUserBaru,
                        'kode_kios' => $kodeKios,
                        'nama_kios' => $namaKios,
                    ]);

                    $pdo->commit();

                    $success = 'Pendaftaran akun tenant dan kios berhasil. Silakan masuk menggunakan email dan kata sandi Anda.';
                    $namaLengkap = '';
                    $email = '';
                    $kodeKios = '';
                    $namaKios = '';
                }
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Terjadi kesalahan saat menyimpan pendaftaran.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Daftar Tenant · Ruang Kios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="tenant" data-page="daftar">
  <main class="tw-mx-auto tw-flex tw-min-h-screen tw-max-w-md tw-flex-col tw-justify-center tw-px-5 tw-py-10">
    <div class="tw-mb-6 tw-flex tw-items-center tw-gap-2.5">
      <span class="tw-grid tw-h-9 tw-w-9 tw-place-items-center tw-rounded-lg tw-bg-[#173d2d] tw-text-[#dff57a]">
        <i class="bi bi-shop"></i>
      </span>
      <div>
        <strong class="tw-block tw-text-lg tw-leading-tight">Ruang Kios</strong>
        <span class="tw-text-xs tw-text-redup">Pendaftaran Pemilik Tenant Food Court</span>
      </div>
    </div>

    <div class="kartu tw-p-5">
      <p class="label-atas">Registrasi Kios</p>
      <h1 class="tw-mt-1 tw-text-2xl tw-font-extrabold">Daftar Tenant</h1>
      <p class="tw-mt-1 tw-text-sm tw-text-redup">Lengkapi data pemilik dan kios untuk mulai mengelola iuran serta inventaris.</p>

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger mt-3 py-2 small" role="alert">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="alert alert-success mt-3 py-2 small" role="alert">
          <?= htmlspecialchars($success) ?>
          <div class="mt-2">
            <a href="masuk.php" class="fw-bold text-success text-decoration-underline">Lanjut ke halaman Masuk</a>
          </div>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="tw-mt-4 tw-flex tw-flex-col tw-gap-3">
        <div>
          <label for="nama_lengkap" class="form-label small fw-semibold">Nama Lengkap Pemilik</label>
          <input
            type="text"
            id="nama_lengkap"
            name="nama_lengkap"
            class="form-control"
            placeholder="Contoh: Budi Santoso"
            value="<?= htmlspecialchars($namaLengkap) ?>"
            required
          >
        </div>

        <div class="row g-2">
          <div class="col-5">
            <label for="kode_kios" class="form-label small fw-semibold">Kode Kios</label>
            <input
              type="text"
              id="kode_kios"
              name="kode_kios"
              class="form-control"
              placeholder="A-01"
              value="<?= htmlspecialchars($kodeKios) ?>"
              required
            >
          </div>
          <div class="col-7">
            <label for="nama_kios" class="form-label small fw-semibold">Nama Kios / Lapak</label>
            <input
              type="text"
              id="nama_kios"
              name="nama_kios"
              class="form-control"
              placeholder="Warung Makan Berkah"
              value="<?= htmlspecialchars($namaKios) ?>"
              required
            >
          </div>
        </div>

        <div>
          <label for="email" class="form-label small fw-semibold">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            class="form-control"
            placeholder="tenant@contoh.com"
            value="<?= htmlspecialchars($email) ?>"
            required
          >
        </div>

        <div>
          <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            placeholder="Minimal 6 karakter"
            required
          >
        </div>

        <div>
          <label for="konfirmasi_password" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
          <input
            type="password"
            id="konfirmasi_password"
            name="konfirmasi_password"
            class="form-control"
            placeholder="Ulangi kata sandi"
            required
          >
        </div>

        <button type="submit" class="btn btn-hutan tw-mt-2 tw-w-full tw-py-2.5">
          <i class="bi bi-person-plus"></i> Daftar Akun Tenant
        </button>
      </form>

      <div class="tw-mt-4 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-pt-3 tw-text-center tw-text-xs tw-text-redup">
        Sudah punya akun?
        <a href="masuk.php" class="tw-font-bold tw-text-hutan">Masuk di sini</a>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/common.js"></script>
</body>
</html>
