<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tenant') {
    header('Location: masuk.php');
    exit;
}

$idUser = (int) $_SESSION['user_id'];

// Ambil data kios & persentase iuran aktif milik tenant
$stmtTenant = $pdo->prepare("SELECT * FROM tenants WHERE id_user = :id_user AND status_kios = 'aktif' LIMIT 1");
$stmtTenant->execute(['id_user' => $idUser]);
$tenant = $stmtTenant->fetch();

if (!$tenant) {
    die("Data kios tidak ditemukan atau tidak aktif.");
}

$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $periode = trim($_POST['periode_tagihan'] ?? '');
    $omzet = (float) ($_POST['dasar_omzet'] ?? 0);
    $metode = trim($_POST['metode_pembayaran'] ?? 'Transfer Bank');
    $bukti = trim($_POST['url_bukti_bayar'] ?? '');

    if ($periode === '' || $omzet <= 0) {
        $error = "Periode dan omzet penjualan wajib diisi dengan benar.";
    } else {
        $persentase = (float) $tenant['persentase_iuran'];
        $nominalIuran = round(($omzet * $persentase) / 100, 2);

        $sql = "INSERT INTO transaksi_iuran (
                    id_tenant, periode_tagihan, dasar_omzet, persentase_berlaku,
                    nominal_iuran, metode_pembayaran, url_bukti_bayar,
                    status_pembayaran, tanggal_bayar
                ) VALUES (
                    :id_tenant, :periode, :omzet, :persentase,
                    :nominal_iuran, :metode, :bukti,
                    'menunggu_verifikasi', NOW()
                )";
        $stmtInsert = $pdo->prepare($sql);
        $stmtInsert->execute([
            'id_tenant'      => $tenant['id_tenant'],
            'periode'        => $periode,
            'omzet'          => $omzet,
            'persentase'     => $persentase,
            'nominal_iuran'  => $nominalIuran,
            'metode'         => $metode,
            'bukti'          => $bukti !== '' ? $bukti : null,
        ]);

        $pesan = "Pembayaran iuran sebesar Rp " . number_format($nominalIuran, 0, ',', '.') . " berhasil dikirim dan menunggu verifikasi Admin.";
    }
}

// Ambil riwayat iuran tenant ini saja
$stmtRiwayat = $pdo->prepare("SELECT * FROM transaksi_iuran WHERE id_tenant = :id_tenant ORDER BY created_at DESC");
$stmtRiwayat->execute(['id_tenant' => $tenant['id_tenant']]);
$riwayatIuran = $stmtRiwayat->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bayar Iuran - <?= htmlspecialchars($tenant['nama_kios']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h1>Pembayaran Iuran - <?= htmlspecialchars($tenant['nama_kios']) ?> (<?= htmlspecialchars($tenant['kode_kios']) ?>)</h1>
    <p>Tarif iuran aktif saat ini: <strong><?= number_format((float)$tenant['persentase_iuran'], 2) ?>%</strong></p>

    <?php if ($pesan): ?><p style="color:green;"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
    <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form method="POST">
        <label>Periode Tagihan (YYYY-MM):
            <input type="month" name="periode_tagihan" required value="<?= date('Y-m') ?>">
        </label><br><br>
        <label>Total Omzet Penjualan (Rp):
            <input type="number" step="0.01" min="0" name="dasar_omzet" required>
        </label><br><br>
        <label>Metode Pembayaran:
            <select name="metode_pembayaran">
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="QRIS">QRIS</option>
                <option value="Tunai">Tunai</option>
            </select>
        </label><br><br>
        <label>Link / Nama File Bukti Bayar:
            <input type="text" name="url_bukti_bayar" placeholder="misal: bukti-dec-2026.jpg">
        </label><br><br>
        <button type="submit">Kirim Pembayaran Iuran</button>
    </form>

    <h2>Riwayat Pembayaran Iuran</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>Periode</th>
            <th>Omzet</th>
            <th>Tarif</th>
            <th>Nominal Iuran</th>
            <th>Status</th>
        </tr>
        <?php foreach ($riwayatIuran as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['periode_tagihan']) ?></td>
            <td>Rp <?= number_format((float)$row['dasar_omzet'], 0, ',', '.') ?></td>
            <td><?= number_format((float)$row['persentase_berlaku'], 2) ?>%</td>
            <td>Rp <?= number_format((float)$row['nominal_iuran'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
