<?php
require __DIR__ . '/includes/admin_init.php';

$id = (int) ($_GET['id'] ?? 0);

if (($_GET['do'] ?? '') === 'delete' && $id > 0) {
    verifyCsrf();
    db()->prepare('DELETE FROM kontak_pesan WHERE id=?')->execute([$id]);
    logActivity('Menghapus pesan masuk #' . $id);
    setFlash('success', 'Pesan berhasil dihapus.');
    redirect('/admin/pesan.php');
}

$detail = null;
if ($id > 0) {
    $stmt = db()->prepare('SELECT * FROM kontak_pesan WHERE id = ?');
    $stmt->execute([$id]);
    $detail = $stmt->fetch();
    if ($detail && !$detail['is_read']) {
        db()->prepare('UPDATE kontak_pesan SET is_read = 1 WHERE id = ?')->execute([$id]);
    }
}

$pesanList = db()->query('SELECT * FROM kontak_pesan ORDER BY created_at DESC')->fetchAll();

$pageTitle  = 'Pesan Masuk';
$activeMenu = 'pesan';
require __DIR__ . '/views/partials/layout_top.php';
?>

<?php if ($detail): ?>
  <div class="admin-card" style="max-width:700px;">
    <div class="d-flex justify-content-between align-items-start mb-3">
      <div>
        <h6 class="fw-bold mb-1"><?= e($detail['subjek'] ?: '(Tanpa Subjek)') ?></h6>
        <p class="small text-secondary mb-0">Dari <strong><?= e($detail['nama']) ?></strong> (<?= e($detail['email']) ?>) &middot; <?= date('d/m/Y H:i', strtotime($detail['created_at'])) ?></p>
      </div>
    </div>
    <p style="white-space: pre-wrap;"><?= e($detail['pesan']) ?></p>
    <div class="d-flex gap-2 mt-4">
      <a href="mailto:<?= e($detail['email']) ?>" class="btn-outline-elegant btn-sm">Balas via Email</a>
      <a href="<?= BASE_URL ?>/admin/pesan.php?do=delete&id=<?= $detail['id'] ?>&csrf_token=<?= urlencode(csrfToken()) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pesan ini?')">Hapus</a>
      <a href="<?= BASE_URL ?>/admin/pesan.php" class="btn btn-sm btn-light">Kembali</a>
    </div>
  </div>
<?php else: ?>
  <div class="admin-card">
    <div class="table-responsive">
      <table class="table table-elegant align-middle">
        <thead><tr><th></th><th>Nama</th><th>Email</th><th>Subjek</th><th>Tanggal</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($pesanList)): ?><tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pesan masuk.</td></tr><?php endif; ?>
          <?php foreach ($pesanList as $p): ?>
          <tr class="<?= $p['is_read'] ? '' : 'fw-semibold' ?>">
            <td><?= $p['is_read'] ? '' : '<span class="badge bg-dark">Baru</span>' ?></td>
            <td><?= e($p['nama']) ?></td>
            <td><?= e($p['email']) ?></td>
            <td class="text-truncate" style="max-width:200px;"><?= e($p['subjek'] ?: '-') ?></td>
            <td class="small"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
            <td class="text-end">
              <a href="<?= BASE_URL ?>/admin/pesan.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
              <a href="<?= BASE_URL ?>/admin/pesan.php?do=delete&id=<?= $p['id'] ?>&csrf_token=<?= urlencode(csrfToken()) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pesan ini?')"><i class="fa-solid fa-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
