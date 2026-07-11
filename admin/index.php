<?php
require __DIR__ . '/includes/admin_init.php';

$totalSiswa   = (int) db()->query('SELECT COUNT(*) FROM siswa')->fetchColumn();
$totalAlbum   = (int) db()->query('SELECT COUNT(*) FROM album')->fetchColumn();
$totalStruktur = (int) db()->query('SELECT COUNT(*) FROM struktur')->fetchColumn();
$totalPesanBaru = (int) db()->query('SELECT COUNT(*) FROM kontak_pesan WHERE is_read = 0')->fetchColumn();

$pesanTerbaru = db()->query('SELECT * FROM kontak_pesan ORDER BY created_at DESC LIMIT 5')->fetchAll();
$logTerbaru   = db()->query('SELECT * FROM activity_log ORDER BY created_at DESC LIMIT 8')->fetchAll();

$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="icon-wrap"><i class="fa-solid fa-user-graduate"></i></div>
      <div><div class="num"><?= $totalSiswa ?></div><div class="label">Total Siswa</div></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="icon-wrap"><i class="fa-solid fa-images"></i></div>
      <div><div class="num"><?= $totalAlbum ?></div><div class="label">Total Album</div></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="icon-wrap"><i class="fa-solid fa-sitemap"></i></div>
      <div><div class="num"><?= $totalStruktur ?></div><div class="label">Pengurus Kelas</div></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card d-flex align-items-center gap-3">
      <div class="icon-wrap"><i class="fa-solid fa-envelope"></i></div>
      <div><div class="num"><?= $totalPesanBaru ?></div><div class="label">Pesan Belum Dibaca</div></div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="admin-card">
      <h6 class="fw-bold mb-3">Pesan Masuk Terbaru</h6>
      <?php if (empty($pesanTerbaru)): ?>
        <p class="text-secondary small mb-0">Belum ada pesan masuk.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-elegant table-sm">
            <thead><tr><th>Nama</th><th>Subjek</th><th>Tanggal</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($pesanTerbaru as $p): ?>
              <tr class="<?= $p['is_read'] ? '' : 'fw-semibold' ?>">
                <td><?= e($p['nama']) ?></td>
                <td class="text-truncate" style="max-width:150px;"><?= e($p['subjek'] ?: '-') ?></td>
                <td class="small text-secondary"><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                <td><a href="<?= BASE_URL ?>/admin/pesan.php?id=<?= $p['id'] ?>" class="small">Lihat</a></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="admin-card">
      <h6 class="fw-bold mb-3">Log Aktivitas Terbaru</h6>
      <?php if (empty($logTerbaru)): ?>
        <p class="text-secondary small mb-0">Belum ada aktivitas.</p>
      <?php else: ?>
        <ul class="list-unstyled small mb-0">
          <?php foreach ($logTerbaru as $log): ?>
          <li class="d-flex justify-content-between border-bottom py-2">
            <span><strong><?= e($log['username']) ?></strong> — <?= e($log['action']) ?></span>
            <span class="text-secondary"><?= date('d/m H:i', strtotime($log['created_at'])) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
