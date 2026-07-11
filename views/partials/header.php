<?php
/**
 * Variabel yang diharapkan tersedia (dari controller):
 * $pageTitle, $pageDescription, $canonicalUrl, $ogImage, $breadcrumb (array label=>url)
 */
$pageTitle       = $pageTitle       ?? setting('meta_title');
$pageDescription = $pageDescription ?? setting('meta_description');
$canonicalUrl    = $canonicalUrl    ?? (BASE_URL . $_SERVER['REQUEST_URI']);
$ogImage         = $ogImage         ?? (setting('og_image') ? UPLOAD_URL . '/logo/' . setting('og_image') : '');
$breadcrumb      = $breadcrumb      ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<meta name="keywords" content="<?= e(setting('meta_keyword')) ?>">
<link rel="canonical" href="<?= e($canonicalUrl) ?>">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDescription) ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<?php if ($ogImage): ?><meta property="og:image" content="<?= e($ogImage) ?>"><?php endif; ?>

<!-- Twitter Card -->
<meta name="twitter:card" content="<?= e(setting('twitter_card', 'summary_large_image')) ?>">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDescription) ?>">

<?php if (setting('favicon')): ?>
<link rel="icon" href="<?= UPLOAD_URL ?>/logo/<?= e(setting('favicon')) ?>">
<?php endif; ?>

<!-- Schema.org -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": <?= json_encode(setting('nama_kelas'), JSON_UNESCAPED_UNICODE) ?>,
  "url": <?= json_encode(BASE_URL, JSON_UNESCAPED_UNICODE) ?>
}
</script>

<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

<?php if (setting('google_analytics')): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(setting('google_analytics')) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= e(setting('google_analytics')) ?>');
</script>
<?php endif; ?>
<?php if (setting('gsc_verification')): ?>
<meta name="google-site-verification" content="<?= e(setting('gsc_verification')) ?>">
<?php endif; ?>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/">
      <?php if (setting('logo')): ?>
        <img src="<?= UPLOAD_URL ?>/logo/<?= e(setting('logo')) ?>" alt="Logo <?= e(setting('nama_kelas')) ?>" height="36">
      <?php else: ?>
        <i class="fa-solid fa-graduation-cap fs-4 text-brand"></i>
      <?php endif; ?>
      <span class="fw-bold"><?= e(setting('nama_kelas')) ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/siswa">Siswa</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/struktur">Struktur</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/album">Album</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/tentang">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/kontak">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<?php if (!empty($breadcrumb)): ?>
<div class="bg-light border-bottom">
  <div class="container py-2">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Beranda</a></li>
        <?php $i = 0; $n = count($breadcrumb); foreach ($breadcrumb as $label => $url): $i++; ?>
          <?php if ($i === $n): ?>
            <li class="breadcrumb-item active" aria-current="page"><?= e($label) ?></li>
          <?php else: ?>
            <li class="breadcrumb-item"><a href="<?= e($url) ?>"><?= e($label) ?></a></li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ol>
    </nav>
  </div>
</div>
<?php endif; ?>

<main>
