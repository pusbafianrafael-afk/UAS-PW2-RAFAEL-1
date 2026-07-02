<?php
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/KaryawanController.php';
AuthController::requireLogin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $controller = new KaryawanController();
    $controller->destroy($id);
    $_SESSION['flash_success'] = 'Data karyawan berhasil dihapus.';
}

header('Location: karyawan.php');
exit;
