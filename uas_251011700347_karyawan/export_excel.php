<?php
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/ReportController.php';
AuthController::requireLogin();

$status = $_GET['status'] ?? 'Semua';

$report = new ReportController();
$report->exportExcel($status);
