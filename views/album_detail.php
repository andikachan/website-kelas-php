<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="mb-4">
      <span class="section-title-eyebrow"><?= formatTanggalIndo($album['tanggal']) ?><?= $album['kategori'] ? ' · ' . e($album['kategori']) : '' ?></span>
      <h1 class="section-title mb-2"><?= e($album['judul']) ?></h1>
      <?php if ($album['deskripsi']): ?><p class="section-subtitle"><?= e($album['deskripsi']) ?></p><?php endif; ?>
    </div>

    <?php if (empty($photos)): ?>
      <div class="text-center py-5 text-secondary">Belum ada foto di album ini.</div>
    <?php else: ?>
    <div class="row g-3">
      <?php foreach ($photos as $i => $p): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <a href="<?= UPLOAD_URL ?>/album/<?= e($p['file']) ?>" data-lightbox class="d-block rounded-elegant overflow-hidden shadow-elegant" style="aspect-ratio:1/1;">
          <img class="lazy w-100 h-100" data-src="<?= UPLOAD_URL ?>/album/<?= e($p['file']) ?>" alt="<?= e($album['judul']) ?> foto <?= $i + 1 ?>" style="object-fit:cover;">
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>/album" class="btn-outline-elegant d-inline-block mt-5"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Album</a>
  </div>
</section>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>
