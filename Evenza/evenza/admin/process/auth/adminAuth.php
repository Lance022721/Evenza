<?php
session_start();
require_once __DIR__ . '/../../../includes/helpers.php';

if (!isset($_SESSION['admin_id']) && !(isset($_SESSION['user_id']) && isset($_SESSION['role']) && (strtolower($_SESSION['role']) === 'admin'))) {
    header('Location: ' . getEvenzaBaseUrl() . '/admin/adminPages/adminLogin.php');
    exit;
}
