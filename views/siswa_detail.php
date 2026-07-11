<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": <?= json_encode($siswa['nama'], JSON_UNESCAPED_UNICODE) ?>,
  "url": <?= json_encode($canonicalUrl ?? (BASE_URL . '/siswa/' . $siswa['slug']), JSON_UNESCAPED_UNICODE) ?>
}
</script>

<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <div class="rounded-elegant shadow-elegant overflow-hidden">
          <img src="<?= $siswa['foto'] ? UPLOAD_URL . '/siswa/' . e($siswa['foto']) : 'https://via.placeholder.com/500x600?text=' . urlencode($siswa['nama']) ?>"
               alt="Foto <?= e($siswa['nama']) ?>" title="<?= e($siswa['nama']) ?>" class="w-100" style="object-fit:cover; aspect-ratio:3/4;">
        </div>
        <div class="d-flex gap-3 justify-content-center mt-3">
          <?php if ($siswa['instagram']): ?><a href="<?= e($siswa['instagram']) ?>" target="_blank" rel="noopener" class="text-dark"><i class="fa-brands fa-instagram fs-4"></i></a><?php endif; ?>
          <?php if ($siswa['tiktok']): ?><a href="<?= e($siswa['tiktok']) ?>" target="_blank" rel="noopener" class="text-dark"><i class="fa-brands fa-tiktok fs-4"></i></a><?php endif; ?>
        </div>
      </div>
      <div class="col-lg-8">
        <h1 class="mb-1"><?= e($siswa['nama']) ?></h1>
        <p class="text-secondary mb-4">NIS <?= e($siswa['nis']) ?> &middot; <?= e($siswa['jenis_kelamin']) ?></p>

        <?php if ($siswa['motto']): ?>
        <blockquote class="border-start border-3 ps-3 fst-italic text-secondary mb-4">"<?= e($siswa['motto']) ?>"</blockquote>
        <?php endif; ?>

        <div class="row g-4">
          <div class="col-md-6">
            <div class="card-elegant p-3">
              <div class="small text-secondary fw-semibold mb-1"><i class="fa-solid fa-location-dot me-1"></i> Tempat, Tanggal Lahir</div>
              <div><?= e($siswa['tempat_lahir']) ?>, <?= formatTanggalIndo($siswa['tanggal_lahir']) ?></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card-elegant p-3">
              <div class="small text-secondary fw-semibold mb-1"><i class="fa-solid fa-house me-1"></i> Alamat</div>
              <div><?= e($siswa['alamat']) ?></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card-elegant p-3">
              <div class="small text-secondary fw-semibold mb-1"><i class="fa-solid fa-phone me-1"></i> Nomor HP</div>
              <div><?= e($siswa['no_hp']) ?></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card-elegant p-3">
              <div class="small text-secondary fw-semibold mb-1"><i class="fa-solid fa-heart me-1"></i> Hobi</div>
              <div><?= e($siswa['hobi']) ?></div>
            </div>
          </div>
          <div class="col-12">
            <div class="card-elegant p-3">
              <div class="small text-secondary fw-semibold mb-1"><i class="fa-solid fa-star me-1"></i> Cita-cita</div>
              <div><?= e($siswa['cita_cita']) ?></div>
            </div>
          </div>
        </div>

        <a href="<?= BASE_URL ?>/siswa" class="btn-outline-elegant d-inline-block mt-4"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Daftar Siswa</a>
      </div>
    </div>
  </div>
</section>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>
