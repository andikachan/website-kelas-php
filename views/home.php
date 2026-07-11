<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<!-- ================= HERO ================= -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="hero-eyebrow"><i class="fa-regular fa-star me-1"></i> Tahun Ajaran <?= e(setting('tahun_ajaran')) ?></span>
        <h1><?= e(setting('hero_title')) ?></h1>
        <p class="lead"><?= e(setting('hero_subtitle')) ?></p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="<?= BASE_URL ?>/siswa" class="btn-dark-elegant">Lihat Data Siswa</a>
          <a href="<?= BASE_URL ?>/tentang" class="btn-outline-elegant">Tentang Kelas</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-photo-wrap" style="aspect-ratio:4/3;">
          <?php if (setting('hero_photo')): ?>
            <img src="<?= UPLOAD_URL ?>/logo/<?= e(setting('hero_photo')) ?>" alt="Foto Kelas <?= e(setting('nama_kelas')) ?>" loading="eager">
          <?php else: ?>
            <div class="d-flex align-items-center justify-content-center h-100 bg-light text-secondary">
              <i class="fa-solid fa-image fa-3x"></i>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= STATISTIK ================= -->
<section class="section pt-0">
  <div class="container">
    <div class="row g-3 g-md-4">
      <?php foreach ($statistik as $s): ?>
      <div class="col-6 col-md-3 reveal">
        <div class="stat-box">
          <i class="fa-solid <?= e($s['icon']) ?> fs-3 mb-2 d-block"></i>
          <div class="stat-number"><?= e($s['nilai']) ?></div>
          <div class="stat-label"><?= e($s['label']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= SAMBUTAN KETUA ================= -->
<section class="section pt-0">
  <div class="container">
    <div class="section-dark reveal">
      <span class="hero-eyebrow" style="background:rgba(255,255,255,.08); color:#ccc;">Sambutan Ketua Kelas</span>
      <p class="fs-5 fst-italic mb-0">"<?= e(setting('sambutan_ketua')) ?>"</p>
    </div>
  </div>
</section>

<!-- ================= HIGHLIGHT SISWA ================= -->
<?php if (!empty($highlightSiswa)): ?>
<section class="section">
  <div class="container">
    <div class="section-title-eyebrow">Siswa Unggulan</div>
    <h2 class="section-title">Highlight Siswa</h2>
    <p class="section-subtitle mb-5">Beberapa siswa dengan prestasi dan kontribusi menonjol di kelas.</p>
    <div class="row g-4">
      <?php foreach ($highlightSiswa as $s): ?>
      <div class="col-6 col-lg-3 reveal">
        <a href="<?= BASE_URL ?>/siswa/<?= e($s['slug']) ?>" class="card-elegant d-block text-decoration-none">
          <div class="card-img-wrap">
            <img src="<?= $s['foto'] ? UPLOAD_URL . '/siswa/' . e($s['foto']) : 'https://via.placeholder.com/400x300?text=Foto' ?>" alt="Foto <?= e($s['nama']) ?>" loading="lazy">
          </div>
          <div class="p-3">
            <h6 class="fw-bold mb-1 text-dark"><?= e($s['nama']) ?></h6>
            <p class="small text-secondary mb-0"><?= e($s['keterangan'] ?: 'Siswa Berprestasi') ?></p>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ================= HIGHLIGHT ALBUM ================= -->
<?php if (!empty($highlightAlbum)): ?>
<section class="section pt-0">
  <div class="container">
    <div class="section-title-eyebrow">Dokumentasi</div>
    <h2 class="section-title">Album Terbaru</h2>
    <p class="section-subtitle mb-5">Momen-momen kegiatan dan kebersamaan kelas.</p>
    <div class="row g-4">
      <?php foreach ($highlightAlbum as $a): ?>
      <div class="col-md-4 reveal">
        <a href="<?= BASE_URL ?>/album/<?= e($a['slug']) ?>" class="card-elegant d-block text-decoration-none">
          <div class="card-img-wrap">
            <img src="<?= $a['thumbnail'] ? UPLOAD_URL . '/album/' . e($a['thumbnail']) : 'https://via.placeholder.com/400x300?text=Album' ?>" alt="<?= e($a['judul']) ?>" loading="lazy">
          </div>
          <div class="p-3">
            <h6 class="fw-bold mb-1 text-dark"><?= e($a['judul']) ?></h6>
            <p class="small text-secondary mb-0"><?= formatTanggalIndo($a['tanggal']) ?></p>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ================= VISI MISI ================= -->
<section class="section pt-0">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6 reveal">
        <div class="card-elegant p-4 h-100">
          <i class="fa-solid fa-eye fs-3 mb-3"></i>
          <h5 class="fw-bold">Visi</h5>
          <p class="text-secondary mb-0"><?= e(setting('visi')) ?></p>
        </div>
      </div>
      <div class="col-md-6 reveal">
        <div class="card-elegant p-4 h-100">
          <i class="fa-solid fa-bullseye fs-3 mb-3"></i>
          <h5 class="fw-bold">Misi</h5>
          <p class="text-secondary mb-0"><?= e(setting('misi')) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="section pt-0">
  <div class="container">
    <div class="section-dark text-center reveal">
      <h2 class="mb-3" style="color:#fff;">Ingin Tahu Lebih Banyak Tentang Kami?</h2>
      <p class="mb-4">Jelajahi struktur organisasi, dokumentasi kegiatan, dan profil lengkap kelas kami.</p>
      <a href="<?= BASE_URL ?>/tentang" class="btn-dark-elegant" style="background:#fff; color:#111;">Selengkapnya</a>
    </div>
  </div>
</section>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>
