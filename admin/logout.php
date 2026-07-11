<?php
require __DIR__ . '/includes/admin_init.php';

logActivity('Logout');
$_SESSION = [];
session_destroy();
header('Location: ' . BASE_URL . '/admin/login.php');
exit;
