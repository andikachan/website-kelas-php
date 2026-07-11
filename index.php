<?php
/**
 * =====================================================
 * FRONT CONTROLLER
 * Semua request publik (non-admin) masuk lewat file ini,
 * lalu diarahkan oleh routes/routes.php
 * =====================================================
 */

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/security.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

startSecureSession();
sendSecurityHeaders();
bootstrapAdmin();

require __DIR__ . '/routes/routes.php';
