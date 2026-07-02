<?php
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/KaryawanController.php';
AuthController::requireLogin();

$keyword = trim($_GET['keyword'] ?? '');
$karyawanController = new KaryawanController();
$data = $karyawanController->index($keyword);

$flashSuccess = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan - Manajemen Karyawan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include __DIR__ . '/view/partial_sidebar.php'; ?>

    <div class="main">
        <div class="topbar">
            <h1>Data Karyawan</h1>
            <div class="user-info"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></div>
        </div>

        <?php if ($flashSuccess): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="toolbar">
                <form method="GET" action="karyawan.php" class="search-box">
                    <input type="text" name="keyword" placeholder="Cari nama / jabatan / departemen..."
                           value="<?= htmlspecialchars($keyword) ?>">
                    <button type="submit" class="btn btn-sm">Cari</button>
                    <?php if ($keyword): ?>
                        <a href="karyawan.php" class="btn btn-secondary btn-sm">Reset</a>
                    <?php endif; ?>
                </form>
                <a href="karyawan_form.php" class="btn btn-sm" style="width:auto;">+ Tambah Karyawan</a>
            </div>

            <table>
                <thead>
                <tr>
                    <th>Foto</th><th>ID</th><th>Nama Lengkap</th><th>Jabatan</th>
                    <th>Departemen</th><th>No. Telepon</th><th>Status</th><th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($data as $row): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['foto'])): ?>
                                <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" class="foto-thumb">
                            <?php else: ?>
                                <div class="foto-thumb"></div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                        <td><?= htmlspecialchars($row['departemen']) ?></td>
                        <td><?= htmlspecialchars($row['no_telepon'] ?? '-') ?></td>
                        <td>
                            <span class="badge <?= $row['status'] === 'Aktif' ? 'badge-aktif' : 'badge-tidak' ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="karyawan_form.php?id=<?= $row['id'] ?>" class="btn btn-sm" style="width:auto;">Edit</a>
                            <a href="karyawan_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" style="width:auto;"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($data)): ?>
                    <tr><td colspan="8" style="text-align:center;color:#9ca3af;">Data tidak ditemukan</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
