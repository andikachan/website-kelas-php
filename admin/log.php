<?php
require __DIR__ . '/includes/admin_init.php';

$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 25;
$total   = (int) db()->query('SELECT COUNT(*) FROM activity_log')->fetchColumn();
$pg      = paginate($total, $perPage, $page);

$stmt = db()->prepare("SELECT * FROM activity_log ORDER BY id DESC LIMIT {$pg['per_page']} OFFSET {$pg['offset']}");
$stmt->execute();
$logs = $stmt->fetchAll();

$pageTitle  = 'Log Aktivitas';
$activeMenu = 'log';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="admin-card">
  <div class="table-responsive">
    <table class="table table-elegant table-sm align-middle">
      <thead><tr><th>Waktu</th><th>User</th><th>Aktivitas</th><th>IP</th></tr></thead>
      <tbody>
        <?php if (empty($logs)): ?><tr><td colspan="4" class="text-center text-secondary py-4">Belum ada log aktivitas.</td></tr><?php endif; ?>
        <?php foreach ($logs as $log): ?>
        <tr>
          <td class="small"><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
          <td><?= e($log['username'] ?: '-') ?></td>
          <td><?= e($log['action']) ?></td>
          <td class="small text-secondary"><?= e($log['ip_address']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if ($pg['total_pages'] > 1): ?>
  <nav>
    <ul class="pagination pagination-sm mb-0">
      <?php for ($i = 1; $i <= $pg['total_pages']; $i++): ?>
        <li class="page-item <?= $i === $pg['current_page'] ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
      <?php endfor; ?>
    </ul>
  </nav>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
