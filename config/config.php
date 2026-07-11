<?php
/**
 * =====================================================
 * KONFIGURASI WEBSITE
 * Edit bagian ini sesuai data hosting/cPanel Anda.
 * =====================================================
 */

// ---------- DATABASE ----------
define('DB_HOST', 'localhost');
define('DB_NAME', 'ganti_nama_database');
define('DB_USER', 'ganti_user_database');
define('DB_PASS', 'ganti_password_database');
define('DB_CHARSET', 'utf8mb4');

// ---------- APP ----------
// Isi tanpa trailing slash, contoh: https://kelaskita.sch.id
define('BASE_URL', 'https://domain-anda.com');
define('APP_ENV', 'production'); // production | development

// ---------- SECURITY ----------
// GANTI dengan string acak panjang (dipakai untuk CSRF token & session)
define('APP_SECRET', 'ganti-dengan-string-acak-yang-sangat-panjang-dan-unik');

define('SESSION_NAME', 'kelas_admin_sid');
define('SESSION_LIFETIME', 3600 * 2); // 2 jam
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 15);

// ---------- UPLOAD ----------
define('UPLOAD_MAX_SIZE', 3 * 1024 * 1024); // 3MB
define('UPLOAD_ALLOWED_EXT', ['jpg', 'jpeg', 'png', 'webp']);
define('UPLOAD_ALLOWED_MIME', ['image/jpeg', 'image/png', 'image/webp']);

// ---------- PATHS (jangan diubah kecuali paham struktur folder) ----------
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');
define('LOG_PATH', ROOT_PATH . '/storage/logs');

// ---------- ERROR REPORTING ----------
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('Asia/Jakarta');
