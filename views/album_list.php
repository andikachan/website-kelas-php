<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="section-title-eyebrow">Dokumentasi</div>
    <h1 class="section-title">Album Foto</h1>
    <p class="section-subtitle mb-4">Kumpulan momen dan kegiatan <?= e(setting('nama_kelas')) ?>.</p>

    <?php if (!empty($kategoriList)): ?>
    <div class="d-flex flex-wrap gap-2 mb-5">
      <a href="?" class="btn btn-sm <?= $kategori === '' ? 'btn-dark-elegant' : 'btn-outline-elegant' ?>">Semua</a>
      <?php foreach ($kategoriList as $k): ?>
        <a href="?kategori=<?= urlencode($k) ?>" class="btn btn-sm <?= $kategori === $k ? 'btn-dark-elegant' : 'btn-outline-elegant' ?>"><?= e($k) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (empty($albumList)): ?>
      <div class="text-center py-5 text-secondary">
        <i class="fa-solid fa-images fa-2x mb-3 d-block"></i>
        Belum ada album pada kategori ini.
      </div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($albumList as $a): ?>
      <div class="col-md-6 col-lg-4">
        <a href="<?= BASE_URL ?>/album/<?= e($a['slug']) ?>" class="card-elegant d-block text-decoration-none">
          <div class="card-img-wrap">
            <img class="lazy" data-src="<?= $a['thumbnail'] ? UPLOAD_URL . '/album/' . e($a['thumbnail']) : 'https://via.placeholder.com/500x400?text=' . urlencode($a['judul']) ?>" alt="<?= e($a['judul']) ?>">
          </div>
          <div class="p-3">
            <h6 class="fw-bold mb-1 text-dark"><?= e($a['judul']) ?></h6>
            <p class="small text-secondary mb-0"><?= formatTanggalIndo($a['tanggal']) ?><?= $a['kategori'] ? ' · ' . e($a['kategori']) : '' ?></p>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <?php if ($pg['total_pages'] > 1): ?>
    <nav class="mt-5" aria-label="Navigasi halaman">
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $pg['total_pages']; $i++): ?>
          <li class="page-item <?= $i === $pg['current_page'] ? 'active' : '' ?>">
            <a class="page-link" href="?kategori=<?= urlencode($kategori) ?>&page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>
