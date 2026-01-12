<?php
require_once __DIR__ . '/config/config.php';

// ==============================
// CEK SESSION LOGIN
// ==============================
if (!isset($_SESSION['role'])) {
    header('Location: auth/login.php');
    exit;
}

// ==============================
// REDIRECT BERDASARKAN ROLE
// ==============================
if ($_SESSION['role'] === 'penjaga') {
    header('Location: admin/dashboard.php');
    exit;
}

if ($_SESSION['role'] === 'pengunjung') {
    header('Location: visitor/submit.php');
    exit;
}

// ==============================
// JIKA ROLE TIDAK VALID
// ==============================
session_destroy();
header('Location: auth/login.php');
exit;
