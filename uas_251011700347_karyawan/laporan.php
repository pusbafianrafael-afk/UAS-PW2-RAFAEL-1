<?php
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/KaryawanController.php';
require_once __DIR__ . '/model/Karyawan.php';
AuthController::requireLogin();

// Ambil status filter dari URL, default "Semua"
$status = isset($_GET['status']) ? trim($_GET['status']) : 'Semua';
$validStatus = ['Semua', 'Aktif', 'Tidak Aktif'];
if (!in_array($status, $validStatus, true)) {
    $status = 'Semua';
}

$karyawanModel = new Karyawan();
$data = $karyawanModel->filterByStatus($status);

// Hitung jumlah per status untuk ditampilkan di chip filter
$allData = $karyawanModel->all();
$countSemua = count($allData);
$countAktif = count(array_filter($allData, fn($d) => $d['status'] === 'Aktif'));
$countTidakAktif = $countSemua - $countAktif;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Karyawan - Manajemen Karyawan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include __DIR__ . '/view/partial_sidebar.php'; ?>

    <div class="main">
        <div class="topbar">
            <h1>Laporan Data Karyawan</h1>
            <div>
                <a href="export_pdf.php?status=<?= urlencode($status) ?>" class="btn btn-danger btn-sm" style="width:auto;">&#128196; Export PDF</a>
                <a href="export_excel.php?status=<?= urlencode($status) ?>" class="btn btn-success btn-sm" style="width:auto;">&#128202; Export Excel</a>
            </div>
        </div>

        <div class="card">
            <div class="filter-chips">
                <a href="laporan.php?status=Semua" class="filter-chip <?= $status === 'Semua' ? 'active' : '' ?>">
                    Semua Status <span class="count">(<?= $countSemua ?>)</span>
                </a>
                <a href="laporan.php?status=Aktif" class="filter-chip <?= $status === 'Aktif' ? 'active' : '' ?>">
                    Aktif <span class="count">(<?= $countAktif ?>)</span>
                </a>
                <a href="laporan.php?status=Tidak+Aktif" class="filter-chip <?= $status === 'Tidak Aktif' ? 'active' : '' ?>">
                    Tidak Aktif <span class="count">(<?= $countTidakAktif ?>)</span>
                </a>
            </div>

            <table>
                <thead>
                <tr>
                    <th>ID</th><th>Nama Lengkap</th><th>Jabatan</th><th>Departemen</th>
                    <th>Email</th><th>No. Telepon</th><th>Tanggal Masuk</th><th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($data as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                        <td><?= htmlspecialchars($row['departemen']) ?></td>
                        <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['no_telepon'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['tanggal_masuk'] ?? '-') ?></td>
                        <td>
                            <span class="badge <?= $row['status'] === 'Aktif' ? 'badge-aktif' : 'badge-tidak' ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($data)): ?>
                    <tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:24px;">Tidak ada data untuk status ini</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
