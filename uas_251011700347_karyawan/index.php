<?php
require_once __DIR__ . '/controller/AuthController.php';
AuthController::startSession();

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
