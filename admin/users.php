<?php
require __DIR__ . '/includes/admin_init.php';

if (($admin['role'] ?? '') !== 'superadmin') {
    setFlash('error', 'Hanya superadmin yang dapat mengakses halaman ini.');
    redirect('/admin/index.php');
}

$action = $_GET['action'] ?? 'list';
$id     = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    verifyCsrf();
    $editId    = (int) ($_POST['id'] ?? 0);
    $username  = clean($_POST['username'] ?? '');
    $fullName  = clean($_POST['full_name'] ?? '');
    $email     = clean($_POST['email'] ?? '');
    $role      = in_array($_POST['role'] ?? '', ['admin', 'superadmin'], true) ? $_POST['role'] : 'admin';
    $password  = (string) ($_POST['password'] ?? '');
    $isActive  = isset($_POST['is_active']) ? 1 : 0;

    $errors = [];
    if ($username === '') $errors[] = 'Username wajib diisi.';
    if ($editId === 0 && $password === '') $errors[] = 'Password wajib diisi untuk user baru.';
    if ($password !== '' && strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';

    $dupCheck = db()->prepare('SELECT id FROM admin_users WHERE username = ? AND id != ?');
    $dupCheck->execute([$username, $editId]);
    if ($dupCheck->fetch()) $errors[] = 'Username sudah digunakan.';

    if (empty($errors)) {
        if ($editId > 0) {
            $sql = 'UPDATE admin_users SET username=?, full_name=?, email=?, role=?, is_active=?' . ($password !== '' ? ', password=?' : '') . ' WHERE id=?';
            $params = [$username, $fullName, $email, $role, $isActive];
            if ($password !== '') $params[] = password_hash($password, PASSWORD_BCRYPT);
            $params[] = $editId;
            db()->prepare($sql)->execute($params);
            logActivity("Mengubah user admin: $username");
            setFlash('success', 'User berhasil diperbarui.');
        } else {
            $stmt = db()->prepare('INSERT INTO admin_users (username, password, full_name, email, role, is_active) VALUES (?,?,?,?,?,?)');
            $stmt->execute([$username, password_hash($password, PASSWORD_BCRYPT), $fullName, $email, $role, $isActive]);
            logActivity("Menambahkan user admin baru: $username");
            setFlash('success', 'User baru berhasil ditambahkan.');
        }
        redirect('/admin/users.php');
    } else {
        setFlash('error', implode(' ', $errors));
    }
}

if ($action === 'delete' && $id > 0) {
    verifyCsrf();
    if ($id === (int) $admin['id']) {
        setFlash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
    } else {
        db()->prepare('DELETE FROM admin_users WHERE id = ?')->execute([$id]);
        logActivity('Menghapus user admin #' . $id);
        setFlash('success', 'User berhasil dihapus.');
    }
    redirect('/admin/users.php');
}

$editData = null;
if ($action === 'form' && $id > 0) {
    $stmt = db()->prepare('SELECT * FROM admin_users WHERE id = ?');
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
}

$userList = db()->query('SELECT * FROM admin_users ORDER BY id ASC')->fetchAll();

$pageTitle  = 'User Admin';
$activeMenu = 'users';
require __DIR__ . '/views/partials/layout_top.php';
?>

<?php if ($action === 'form'): ?>
  <div class="admin-card" style="max-width:600px;">
    <h6 class="fw-bold mb-4"><?= $editData ? 'Edit User' : 'Tambah User Admin' ?></h6>
    <form method="post" class="form-elegant">
      <?= csrfField() ?>
      <input type="hidden" name="form_action" value="save">
      <?php if ($editData): ?><input type="hidden" name="id" value="<?= (int) $editData['id'] ?>"><?php endif; ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required value="<?= e($editData['username'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Nama Lengkap</label>
          <input type="text" name="full_name" class="form-control" value="<?= e($editData['full_name'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="<?= e($editData['email'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Role</label>
          <select name="role" class="form-select">
            <option value="admin" <?= ($editData['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="superadmin" <?= ($editData['role'] ?? '') === 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
          </select>
        </div>
        <div class="col-md-6">
          <label>Password <?= $editData ? '(kosongkan jika tidak diubah)' : '' ?></label>
          <input type="password" name="password" class="form-control" minlength="6">
        </div>
        <div class="col-md-6 d-flex align-items-end">
          <div class="form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" <?= (($editData['is_active'] ?? 1)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Akun Aktif</label>
          </div>
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn-dark-elegant">Simpan</button>
          <a href="<?= BASE_URL ?>/admin/users.php" class="btn-outline-elegant">Batal</a>
        </div>
      </div>
    </form>
  </div>
<?php else: ?>
  <div class="d-flex justify-content-end mb-3">
    <a href="<?= BASE_URL ?>/admin/users.php?action=form" class="btn-dark-elegant btn-sm"><i class="fa-solid fa-plus me-1"></i>Tambah User</a>
  </div>
  <div class="admin-card">
    <div class="table-responsive">
      <table class="table table-elegant align-middle">
        <thead><tr><th>Username</th><th>Nama</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($userList as $u): ?>
          <tr>
            <td><?= e($u['username']) ?></td>
            <td><?= e($u['full_name']) ?></td>
            <td><span class="badge bg-<?= $u['role'] === 'superadmin' ? 'dark' : 'secondary' ?>"><?= e($u['role']) ?></span></td>
            <td><span class="badge bg-<?= $u['is_active'] ? 'success' : 'secondary' ?>"><?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
            <td class="small"><?= $u['last_login'] ? date('d/m/Y H:i', strtotime($u['last_login'])) : '-' ?></td>
            <td class="text-end">
              <a href="<?= BASE_URL ?>/admin/users.php?action=form&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-pen"></i></a>
              <?php if ($u['id'] !== (int) $admin['id']): ?>
              <form method="post" action="<?= BASE_URL ?>/admin/users.php?action=delete&id=<?= $u['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus user ini?');">
                <?= csrfField() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
