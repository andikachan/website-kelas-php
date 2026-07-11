<?php
/**
 * Variabel yang diharapkan: $activeMenu (string key menu aktif), $pageTitle
 */
$activeMenu = $activeMenu ?? '';
$menus = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'fa-gauge', 'url' => '/admin/index.php'],
    '__sep1'    => 'Konten Website',
    'beranda'   => ['label' => 'Beranda', 'icon' => 'fa-house', 'url' => '/admin/beranda.php'],
    'siswa'     => ['label' => 'Siswa', 'icon' => 'fa-user-graduate', 'url' => '/admin/siswa.php'],
    'struktur'  => ['label' => 'Struktur', 'icon' => 'fa-sitemap', 'url' => '/admin/struktur.php'],
    'album'     => ['label' => 'Album', 'icon' => 'fa-images', 'url' => '/admin/album.php'],
    'tentang'   => ['label' => 'Tentang', 'icon' => 'fa-circle-info', 'url' => '/admin/tentang.php'],
    'kontak'    => ['label' => 'Kontak', 'icon' => 'fa-address-card', 'url' => '/admin/kontak.php'],
    'pesan'     => ['label' => 'Pesan Masuk', 'icon' => 'fa-envelope', 'url' => '/admin/pesan.php'],
    '__sep2'    => 'Sistem',
    'pengaturan'=> ['label' => 'Pengaturan Website', 'icon' => 'fa-gear', 'url' => '/admin/pengaturan.php'],
    'seo'       => ['label' => 'SEO', 'icon' => 'fa-magnifying-glass-chart', 'url' => '/admin/seo.php'],
    'users'     => ['label' => 'User Admin', 'icon' => 'fa-user-shield', 'url' => '/admin/users.php'],
    'backup'    => ['label' => 'Backup Database', 'icon' => 'fa-database', 'url' => '/admin/backup.php'],
    'log'       => ['label' => 'Log Aktivitas', 'icon' => 'fa-clock-rotate-left', 'url' => '/admin/log.php'],
    'profile'   => ['label' => 'Profil Admin', 'icon' => 'fa-id-badge', 'url' => '/admin/profile.php'],
];
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Admin') ?> - <?= e(setting('nama_kelas')) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/admin.css">
</head>
<body class="admin-body">

<aside class="admin-sidebar" id="adminSidebar">
  <div class="brand d-flex align-items-center gap-2">
    <i class="fa-solid fa-graduation-cap fs-4" style="color:var(--gold);"></i>
    <span class="brand-name"><?= e(setting('nama_kelas')) ?></span>
  </div>
  <nav>
    <?php foreach ($menus as $key => $item): ?>
      <?php if (is_string($item)): ?>
        <div class="nav-section-label"><?= e($item) ?></div>
      <?php else: ?>
        <a href="<?= BASE_URL . $item['url'] ?>" class="nav-link <?= $activeMenu === $key ? 'active' : '' ?>">
          <i class="fa-solid <?= $item['icon'] ?>"></i> <?= e($item['label']) ?>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
    <a href="<?= BASE_URL ?>/admin/logout.php" class="nav-link text-danger mt-3">
      <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
  </nav>
</aside>

<div class="admin-content">
  <div class="admin-topbar">
    <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
      <i class="fa-solid fa-bars"></i>
    </button>
    <h5 class="mb-0 fw-bold d-none d-lg-block"><?= e($pageTitle ?? '') ?></h5>
    <div class="d-flex align-items-center gap-3">
      <a href="<?= BASE_URL ?>/" target="_blank" class="small text-secondary text-decoration-none"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Lihat Website</a>
      <a href="<?= BASE_URL ?>/admin/profile.php" class="fw-semibold small text-dark text-decoration-none">
        <i class="fa-solid fa-circle-user me-1"></i><?= e($admin['full_name'] ?: $admin['username']) ?>
      </a>
    </div>
  </div>
  <div class="admin-main">
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?> rounded-elegant"><?= e($flash['message']) ?></div>
    <?php endif; ?>
