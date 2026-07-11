<?php
/**
 * Halaman Login Admin.
 * Fitur keamanan: CSRF, captcha matematika sederhana (tanpa API eksternal),
 * rate limiting per-IP, dan lockout akun setelah percobaan gagal berulang.
 */

require dirname(__DIR__) . '/config/config.php';
require dirname(__DIR__) . '/includes/security.php';
require dirname(__DIR__) . '/includes/db.php';
require dirname(__DIR__) . '/includes/functions.php';

startSecureSession();
sendSecurityHeaders();
bootstrapAdmin();

if (isAdminLoggedIn()) {
    header('Location: ' . BASE_URL . '/admin/index.php');
    exit;
}

$error = '';

// Generate captcha matematika baru
function generateCaptcha(): void
{
    $a = random_int(1, 10);
    $b = random_int(1, 10);
    $_SESSION['captcha_answer'] = $a + $b;
    $_SESSION['captcha_question'] = "$a + $b";
}
if (empty($_SESSION['captcha_question'])) {
    generateCaptcha();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $username = clean($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $captcha  = clean($_POST['captcha'] ?? '');

    if (tooManyRequests('login_attempt', LOGIN_MAX_ATTEMPTS, LOGIN_LOCKOUT_MINUTES * 60)) {
        $error = 'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . LOGIN_LOCKOUT_MINUTES . ' menit.';
    } elseif ((int) $captcha !== (int) ($_SESSION['captcha_answer'] ?? -1)) {
        $error = 'Jawaban captcha salah.';
    } else {
        $stmt = db()->prepare('SELECT * FROM admin_users WHERE username = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && !empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
            $error = 'Akun terkunci sementara karena terlalu banyak percobaan gagal. Coba lagi nanti.';
        } elseif ($user && password_verify($password, $user['password'])) {
            // Sukses login
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $user['id'];
            $upd = db()->prepare('UPDATE admin_users SET failed_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id = ?');
            $upd->execute([$user['id']]);

            $log = db()->prepare('INSERT INTO activity_log (admin_id, username, action, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)');
            $log->execute([$user['id'], $user['username'], 'Login berhasil', currentIp(), substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)]);

            header('Location: ' . BASE_URL . '/admin/index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
            if ($user) {
                $attempts = (int) $user['failed_attempts'] + 1;
                $lockedUntil = null;
                if ($attempts >= LOGIN_MAX_ATTEMPTS) {
                    $lockedUntil = date('Y-m-d H:i:s', time() + LOGIN_LOCKOUT_MINUTES * 60);
                    $error = 'Akun dikunci selama ' . LOGIN_LOCKOUT_MINUTES . ' menit karena terlalu banyak percobaan gagal.';
                }
                $upd = db()->prepare('UPDATE admin_users SET failed_attempts = ?, locked_until = ? WHERE id = ?');
                $upd->execute([$attempts, $lockedUntil, $user['id']]);
            }
        }
        generateCaptcha();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin - <?= e(setting('nama_kelas')) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&display=swap">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/admin.css">
</head>
<body class="admin-login-body">
  <div class="login-card">
    <div class="text-center mb-4">
      <i class="fa-solid fa-graduation-cap fs-1 mb-2"></i>
      <h4 class="fw-bold mb-0">Dashboard Admin</h4>
      <p class="text-secondary small"><?= e(setting('nama_kelas')) ?></p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger small"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-elegant">
      <?= csrfField() ?>
      <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Captcha: berapa hasil dari <?= e($_SESSION['captcha_question']) ?> ?</label>
        <input type="number" name="captcha" class="form-control" required>
      </div>
      <button type="submit" class="btn-dark-elegant w-100">Masuk</button>
    </form>
  </div>
</body>
</html>
