<?php
/**
 * Bootstrap untuk semua halaman admin.
 * Wajib di-require paling atas oleh setiap file di /admin (kecuali login.php).
 */

require dirname(__DIR__, 2) . '/config/config.php';
require dirname(__DIR__, 2) . '/includes/security.php';
require dirname(__DIR__, 2) . '/includes/db.php';
require dirname(__DIR__, 2) . '/includes/functions.php';

startSecureSession();
sendSecurityHeaders();
bootstrapAdmin();

requireAdminLogin();

$admin = currentAdmin();
