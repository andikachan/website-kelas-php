<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="section-title-eyebrow">Organisasi</div>
    <h1 class="section-title">Struktur Kelas</h1>
    <p class="section-subtitle mb-5">Susunan pengurus <?= e(setting('nama_kelas')) ?> tahun ajaran <?= e(setting('tahun_ajaran')) ?>.</p>

    <?php if (empty($strukturList)): ?>
      <div class="text-center py-5 text-secondary">Data struktur belum tersedia.</div>
    <?php else: ?>
    <div class="row g-4 justify-content-center">
      <?php foreach ($strukturList as $p): ?>
      <div class="col-6 col-md-4 col-lg-3 reveal">
        <div class="card-elegant person-card p-4">
          <img src="<?= $p['foto'] ? UPLOAD_URL . '/pengurus/' . e($p['foto']) : 'https://via.placeholder.com/300x300?text=' . urlencode($p['nama']) ?>" alt="Foto <?= e($p['nama']) ?>" class="person-photo" loading="lazy">
          <h6 class="fw-bold mb-1"><?= e($p['nama']) ?></h6>
          <p class="small text-uppercase fw-semibold mb-2" style="letter-spacing:.05em; color:var(--gray-600);"><?= e($p['jabatan']) ?></p>
          <?php if ($p['deskripsi']): ?><p class="small text-secondary mb-0"><?= e($p['deskripsi']) ?></p><?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>
