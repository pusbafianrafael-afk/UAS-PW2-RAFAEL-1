<?php
require_once __DIR__ . '/controller/AuthController.php';
AuthController::startSession();

// Jika sudah login, langsung ke dashboard
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errorMessage = '';
$successMessage = '';

if (isset($_SESSION['register_success'])) {
    $successMessage = $_SESSION['register_success'];
    unset($_SESSION['register_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $result = $auth->login($_POST['username'] ?? '', $_POST['password'] ?? '');

    if ($result['success']) {
        header('Location: dashboard.php');
        exit;
    } else {
        $errorMessage = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Manajemen Karyawan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <img src="assets/img/logo.jpg" alt="Logo" style="width:56px;height:56px;border-radius:12px;display:block;margin:0 auto 14px;object-fit:cover;">
            <h2>MANAJEMEN KARYAWAN</h2>
            <p class="subtitle">Silakan login untuk melanjutkan</p>

            <?php if ($errorMessage): ?>
                <div class="alert alert-error"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>
            <?php if ($successMessage): ?>
                <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn">Login</button>
            </form>

            <p class="link-center">Belum punya akun? <a href="register.php">Registrasi</a></p>
        </div>
    </div>
</body>
</html>
