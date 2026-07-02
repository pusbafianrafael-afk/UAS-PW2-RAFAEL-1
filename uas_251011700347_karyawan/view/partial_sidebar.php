<?php
// Partial sidebar - diinclude di setiap halaman setelah login
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="brand">
        <div class="logo-img-wrap">
            <img src="assets/img/logo.jpg" alt="Logo" class="logo-img">
        </div>
        <div>
            <h3>MANAJEMEN KARYAWAN</h3>
            <span><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?></span>
        </div>
    </div>
    <nav>
        <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span class="icon">&#9635;</span> Dashboard
        </a>
        <a href="karyawan.php" class="<?= $currentPage === 'karyawan.php' ? 'active' : '' ?>">
            <span class="icon">&#128100;</span> Data Karyawan
        </a>
        <a href="laporan.php" class="<?= $currentPage === 'laporan.php' ? 'active' : '' ?>">
            <span class="icon">&#128196;</span> Laporan
        </a>
        <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
            <span class="icon">&#8630;</span> Logout
        </a>
    </nav>
</div>
