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
$emailInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = trim($_POST['email'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    if ($emailInput === '' || $passwordInput === '') {
        $error = 'Email dan kata sandi wajib diisi.';
    } else {
        try {
            $stmt = $pdo->prepare("
                SELECT u.id_user, u.nama_lengkap, u.email, u.password_hash, u.role, u.is_active,
                       t.id_tenant, t.kode_kios, t.nama_kios
                FROM users u
                LEFT JOIN tenants t ON t.id_user = u.id_user
                WHERE u.email = :email
                LIMIT 1
            ");
            $stmt->execute(['email' => $emailInput]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($passwordInput, $user['password_hash'])) {
                $error = 'Email atau kata sandi tidak valid.';
            } elseif (!(bool)$user['is_active']) {
                $error = 'Akun Anda sedang nonaktif. Hubungi pengelola food court.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['id_user'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['id_tenant'] = $user['id_tenant'] ? (int)$user['id_tenant'] : null;
                $_SESSION['kode_kios'] = $user['kode_kios'] ?? null;

                if ($user['role'] === 'admin') {
                    header('Location: ../admin/dasbor.php');
                    exit;
                }

                header('Location: kios.php');
                exit;
            }
        } catch (Throwable $e) {
            $error = 'Terjadi kesalahan saat memproses login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Masuk · Ruang Kios</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="../assets/js/tailwind-config.js"></script>
</head>
<body class="tenant" data-page="masuk">
  <main class="tw-mx-auto tw-flex tw-min-h-screen tw-max-w-md tw-flex-col tw-justify-center tw-px-5 tw-py-10">
    <div class="tw-mb-6 tw-flex tw-items-center tw-gap-2.5">
      <span class="tw-grid tw-h-9 tw-w-9 tw-place-items-center tw-rounded-lg tw-bg-[#173d2d] tw-text-[#dff57a]">
        <i class="bi bi-shop"></i>
      </span>
      <div>
        <strong class="tw-block tw-text-lg tw-leading-tight">Ruang Kios</strong>
        <span class="tw-text-xs tw-text-redup">Portal Pengelola &amp; Tenant Food Court</span>
      </div>
    </div>

    <div class="kartu tw-p-5">
      <p class="label-atas">Autentikasi Akun</p>
      <h1 class="tw-mt-1 tw-text-2xl tw-font-extrabold">Masuk</h1>
      <p class="tw-mt-1 tw-text-sm tw-text-redup">Silakan masuk menggunakan email dan kata sandi terdaftar.</p>

      <?php if ($error !== ''): ?>
        <div class="alert alert-danger mt-3 py-2 small" role="alert">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="" class="tw-mt-4 tw-flex tw-flex-col tw-gap-3">
        <div>
          <label for="email" class="form-label small fw-semibold">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            class="form-control"
            placeholder="nama@email.com"
            value="<?= htmlspecialchars($emailInput) ?>"
            required
            autofocus
          >
        </div>

        <div>
          <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            placeholder="Masukkan kata sandi"
            required
          >
        </div>

        <button type="submit" class="btn btn-hutan tw-mt-2 tw-w-full tw-py-2.5">
          <i class="bi bi-box-arrow-in-right"></i> Masuk ke Akun
        </button>
      </form>

      <div class="tw-mt-4 tw-border-0 tw-border-t tw-border-solid tw-border-garis tw-pt-3 tw-text-center tw-text-xs tw-text-redup">
        Belum memiliki akun tenant?
        <a href="daftar.php" class="tw-font-bold tw-text-hutan">Daftar di sini</a>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/common.js"></script>
</body>
</html>
