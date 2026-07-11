<?php
require __DIR__ . '/includes/admin_init.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'update_profile') {
    verifyCsrf();
    $fullName = clean($_POST['full_name'] ?? '');
    $email    = clean($_POST['email'] ?? '');

    $uploadError = null;
    $photoName = null;
    if (!empty($_FILES['photo']['name'])) {
        $photoName = handleImageUpload($_FILES['photo'], 'admin', $uploadError);
        if ($uploadError) $errors[] = $uploadError;
    }

    if (empty($errors)) {
        $sql = 'UPDATE admin_users SET full_name=?, email=?' . ($photoName ? ', photo=?' : '') . ' WHERE id=?';
        $params = [$fullName, $email];
        if ($photoName) {
            $params[] = $photoName;
            if (!empty($admin['photo'])) deleteUploadedFile('admin', $admin['photo']);
        }
        $params[] = $admin['id'];
        db()->prepare($sql)->execute($params);
        logActivity('Memperbarui profil admin');
        setFlash('success', 'Profil berhasil diperbarui.');
        redirect('/admin/profile.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'change_password') {
    verifyCsrf();
    $current = (string) ($_POST['current_password'] ?? '');
    $new     = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if (!password_verify($current, $admin['password'])) {
        $errors[] = 'Password saat ini salah.';
    } elseif (strlen($new) < 6) {
        $errors[] = 'Password baru minimal 6 karakter.';
    } elseif ($new !== $confirm) {
        $errors[] = 'Konfirmasi password baru tidak cocok.';
    }

    if (empty($errors)) {
        db()->prepare('UPDATE admin_users SET password=? WHERE id=?')->execute([password_hash($new, PASSWORD_BCRYPT), $admin['id']]);
        logActivity('Mengganti password sendiri');
        setFlash('success', 'Password berhasil diganti. Silakan gunakan password baru saat login berikutnya.');
        redirect('/admin/profile.php');
    }
}

if (!empty($errors)) {
    setFlash('error', implode(' ', $errors));
}

$pageTitle  = 'Profil Admin';
$activeMenu = 'profile';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="admin-card">
      <h6 class="fw-bold mb-4">Informasi Profil</h6>
      <form method="post" enctype="multipart/form-data" class="form-elegant">
        <?= csrfField() ?>
        <input type="hidden" name="form_action" value="update_profile">
        <div class="row g-3">
          <div class="col-12">
            <label>Username</label>
            <input type="text" class="form-control" value="<?= e($admin['username']) ?>" disabled>
          </div>
          <div class="col-12">
            <label>Nama Lengkap</label>
            <input type="text" name="full_name" class="form-control" value="<?= e($admin['full_name']) ?>">
          </div>
          <div class="col-12">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= e($admin['email']) ?>">
          </div>
          <div class="col-12">
            <label>Foto Profil</label>
            <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <?php if (!empty($admin['photo'])): ?><img src="<?= UPLOAD_URL ?>/admin/<?= e($admin['photo']) ?>" class="thumb-sm mt-2" style="width:70px;height:70px;"><?php endif; ?>
          </div>
          <div class="col-12"><button type="submit" class="btn-dark-elegant">Simpan Profil</button></div>
        </div>
      </form>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="admin-card">
      <h6 class="fw-bold mb-4">Ganti Password</h6>
      <form method="post" class="form-elegant">
        <?= csrfField() ?>
        <input type="hidden" name="form_action" value="change_password">
        <div class="row g-3">
          <div class="col-12">
            <label>Password Saat Ini</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div class="col-12">
            <label>Password Baru</label>
            <input type="password" name="new_password" class="form-control" required minlength="6">
          </div>
          <div class="col-12">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" class="form-control" required minlength="6">
          </div>
          <div class="col-12"><button type="submit" class="btn-dark-elegant">Ganti Password</button></div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
