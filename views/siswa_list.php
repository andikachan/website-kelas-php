<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="section-title-eyebrow">Data Kelas</div>
    <h1 class="section-title">Daftar Siswa</h1>
    <p class="section-subtitle mb-4">Total <?= (int) $pg['total_rows'] ?> siswa terdaftar di <?= e(setting('nama_kelas')) ?>.</p>

    <form method="get" action="<?= BASE_URL ?>/siswa" class="form-elegant mb-5" style="max-width:420px;">
      <div class="input-group">
        <span class="input-group-text bg-white border-end-0" style="border-radius: 14px 0 0 14px;"><i class="fa-solid fa-magnifying-glass text-secondary"></i></span>
        <input type="text" name="q" class="form-control border-start-0" value="<?= e($keyword) ?>" placeholder="Cari nama atau NIS..." style="border-radius: 0 14px 14px 0;">
      </div>
    </form>

    <?php if (empty($siswaList)): ?>
      <div class="text-center py-5 text-secondary">
        <i class="fa-solid fa-user-slash fa-2x mb-3 d-block"></i>
        Tidak ada siswa yang ditemukan.
      </div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach ($siswaList as $s): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <a href="<?= BASE_URL ?>/siswa/<?= e($s['slug']) ?>" class="card-elegant d-block text-decoration-none">
          <div class="card-img-wrap">
            <img class="lazy" data-src="<?= $s['foto'] ? UPLOAD_URL . '/siswa/' . e($s['foto']) : 'https://via.placeholder.com/400x300?text=' . urlencode($s['nama']) ?>" alt="Foto <?= e($s['nama']) ?>">
          </div>
          <div class="p-3">
            <h6 class="fw-bold mb-1 text-dark text-truncate"><?= e($s['nama']) ?></h6>
            <p class="small text-secondary mb-0">NIS: <?= e($s['nis']) ?></p>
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
            <a class="page-link" href="?q=<?= urlencode($keyword) ?>&page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>
