<?php
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/KaryawanController.php';
AuthController::requireLogin();

$karyawanController = new KaryawanController();
$data = $karyawanController->index();

$total = count($data);
$aktif = count(array_filter($data, fn($d) => $d['status'] === 'Aktif'));
$tidakAktif = $total - $aktif;
$bulanIni = count(array_filter($data, function ($d) {
    return $d['tanggal_masuk'] && date('Y-m', strtotime($d['tanggal_masuk'])) === date('Y-m');
}));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Manajemen Karyawan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include __DIR__ . '/view/partial_sidebar.php'; ?>

    <div class="main">
        <div class="topbar">
            <h1>Dashboard</h1>
            <div class="user-info">Selamat datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</div>
        </div>

        <div class="stat-cards">
            <div class="stat-card bg-blue"><h4><?= $total ?></h4><p>Total Karyawan</p></div>
            <div class="stat-card bg-green"><h4><?= $aktif ?></h4><p>Karyawan Aktif</p></div>
            <div class="stat-card bg-yellow"><h4><?= $tidakAktif ?></h4><p>Tidak Aktif</p></div>
            <div class="stat-card bg-purple"><h4><?= $bulanIni ?></h4><p>Baru Bulan Ini</p></div>
        </div>

        <div class="card">
            <h3 style="margin-bottom:14px;">Data Karyawan Terbaru</h3>
            <table>
                <thead>
                <tr>
                    <th>ID</th><th>Nama Lengkap</th><th>Jabatan</th><th>Departemen</th><th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach (array_slice($data, 0, 5) as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                        <td><?= htmlspecialchars($row['departemen']) ?></td>
                        <td>
                            <span class="badge <?= $row['status'] === 'Aktif' ? 'badge-aktif' : 'badge-tidak' ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($data)): ?>
                    <tr><td colspan="5" style="text-align:center;color:#9ca3af;">Belum ada data</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
