<?php
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/KaryawanController.php';
AuthController::requireLogin();

$controller = new KaryawanController();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$isEdit = $id !== null;
$existing = $isEdit ? $controller->show($id) : null;

if ($isEdit && !$existing) {
    header('Location: karyawan.php');
    exit;
}

// Daftar pilihan Departemen & Jabatan (agar user tinggal pilih, tidak perlu ketik manual)
$daftarDepartemen = [
    'Teknologi Informasi',
    'Sumber Daya Manusia',
    'Keuangan',
    'Marketing',
    'Produksi',
];

$daftarJabatan = [
    'Staff IT',
    'Staff HRD',
    'Staff Marketing',
    'Staff Keuangan',
    'Staff Produksi',
    'Supervisor Marketing',
    'Supervisor Produksi',
    'Manager IT',
    'Manager Keuangan',
    'Manager Produksi',
    'Manager HRD',
];

$daftarStatus = ['Aktif', 'Tidak Aktif'];

$errors = [];
$formData = $existing ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = $_POST;

    if ($isEdit) {
        $result = $controller->update($id, $_POST, $_FILES['foto'] ?? []);
    } else {
        $result = $controller->store($_POST, $_FILES['foto'] ?? []);
    }

    if ($result['success']) {
        $_SESSION['flash_success'] = $isEdit ? 'Data karyawan berhasil diperbarui.' : 'Data karyawan berhasil ditambahkan.';
        header('Location: karyawan.php');
        exit;
    } else {
        $errors = $result['errors'];
    }
}

/**
 * Fungsi bantu untuk render custom dropdown (pengganti <select> bawaan browser)
 * supaya seluruh tampilan (termasuk hover/selected/scrollbar) bisa full oranye.
 */
function renderCustomSelect(string $name, array $options, string $selectedValue, string $placeholder): void
{
    $selectedLabel = $selectedValue !== '' ? $selectedValue : '';
    ?>
    <div class="custom-select" data-name="<?= htmlspecialchars($name) ?>">
        <input type="hidden" name="<?= htmlspecialchars($name) ?>" value="<?= htmlspecialchars($selectedValue) ?>">
        <div class="cs-trigger <?= $selectedLabel === '' ? 'placeholder' : '' ?>">
            <?= $selectedLabel !== '' ? htmlspecialchars($selectedLabel) : htmlspecialchars($placeholder) ?>
        </div>
        <div class="cs-panel">
            <?php foreach ($options as $opt): ?>
                <div class="cs-option <?= $opt === $selectedValue ? 'selected' : '' ?>" data-value="<?= htmlspecialchars($opt) ?>">
                    <?= htmlspecialchars($opt) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edit' : 'Tambah' ?> Karyawan - Manajemen Karyawan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include __DIR__ . '/view/partial_sidebar.php'; ?>

    <div class="main">
        <div class="topbar">
            <h1><?= $isEdit ? 'Edit Karyawan' : 'Tambah Karyawan Baru' ?></h1>
            <a href="karyawan.php" class="btn btn-secondary btn-sm" style="width:auto;">&larr; Kembali</a>
        </div>

        <div class="card" style="max-width:600px;">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $err): ?>
                        <div>&bull; <?= htmlspecialchars($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($formData['nama_lengkap'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <?php renderCustomSelect('jabatan', $daftarJabatan, $formData['jabatan'] ?? '', '-- Pilih Jabatan --'); ?>
                </div>

                <div class="form-group">
                    <label>Departemen</label>
                    <?php renderCustomSelect('departemen', $daftarDepartemen, $formData['departemen'] ?? '', '-- Pilih Departemen --'); ?>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($formData['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telepon" value="<?= htmlspecialchars($formData['no_telepon'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" value="<?= htmlspecialchars($formData['tanggal_masuk'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <?php renderCustomSelect('status', $daftarStatus, $formData['status'] ?? 'Aktif', '-- Pilih Status --'); ?>
                </div>
                <div class="form-group">
                    <label>Foto (JPG/PNG, maks 2MB)<?= $isEdit ? ' - kosongkan jika tidak diganti' : '' ?></label>
                    <input type="file" name="foto" accept="image/jpeg,image/png">
                    <?php if ($isEdit && !empty($existing['foto'])): ?>
                        <div style="margin-top:10px;">
                            <img src="uploads/<?= htmlspecialchars($existing['foto']) ?>" class="foto-thumb" style="width:64px;height:64px;">
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
            </form>
        </div>
    </div>
</div>

<script>
// ===== Custom Dropdown Logic =====
document.querySelectorAll('.custom-select').forEach(function (cs) {
    var trigger = cs.querySelector('.cs-trigger');
    var panel = cs.querySelector('.cs-panel');
    var hiddenInput = cs.querySelector('input[type="hidden"]');
    var options = cs.querySelectorAll('.cs-option');

    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        document.querySelectorAll('.custom-select.open').forEach(function (other) {
            if (other !== cs) other.classList.remove('open');
        });
        cs.classList.toggle('open');
    });

    options.forEach(function (opt) {
        opt.addEventListener('click', function () {
            hiddenInput.value = opt.getAttribute('data-value');
            trigger.textContent = opt.textContent.trim();
            trigger.classList.remove('placeholder');
            options.forEach(function (o) { o.classList.remove('selected'); });
            opt.classList.add('selected');
            cs.classList.remove('open');
        });
    });
});

// Klik di luar dropdown -> tutup semua dropdown yang lagi terbuka
document.addEventListener('click', function () {
    document.querySelectorAll('.custom-select.open').forEach(function (o) {
        o.classList.remove('open');
    });
});
</script>
</body>
</html>
