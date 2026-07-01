<?php
/**
 * Project: The Grand Royal Wedding — Ilham & Tarisa
 * File: auth_check.php
 * Description: Gatekeeper script untuk memvalidasi status session admin
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah session admin_logged_in bernilai true
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Jika tidak sah, tendang paksa balik ke form login
    header("Location: login.php");
    exit;
}
