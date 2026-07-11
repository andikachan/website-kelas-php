<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="section-title-eyebrow">Profil</div>
    <h1 class="section-title">Tentang <?= e(setting('nama_kelas')) ?></h1>
    <p class="section-subtitle mb-5"><?= e(setting('profil_kelas')) ?></p>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="card-elegant p-4 h-100">
          <i class="fa-solid fa-eye fs-3 mb-3"></i>
          <h5 class="fw-bold">Visi</h5>
          <p class="text-secondary mb-0"><?= e(setting('visi')) ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-elegant p-4 h-100">
          <i class="fa-solid fa-bullseye fs-3 mb-3"></i>
          <h5 class="fw-bold">Misi</h5>
          <p class="text-secondary mb-0"><?= e(setting('misi')) ?></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-elegant p-4 h-100">
          <i class="fa-solid fa-quote-left fs-3 mb-3"></i>
          <h5 class="fw-bold">Motto</h5>
          <p class="text-secondary mb-0">"<?= e(setting('motto')) ?>"</p>
        </div>
      </div>
    </div>

    <div class="section-dark">
      <span class="hero-eyebrow" style="background:rgba(255,255,255,.08); color:#ccc;">Wali Kelas</span>
      <h4 style="color:#fff;" class="mb-0"><?= e(setting('guru_wali')) ?></h4>
    </div>
  </div>
</section>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>
