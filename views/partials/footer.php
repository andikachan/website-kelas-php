</main>

<footer class="bg-dark text-light pt-5 pb-4 mt-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <h5 class="fw-bold mb-3"><?= e(setting('nama_kelas')) ?></h5>
        <p class="text-secondary small mb-0"><?= e(setting('footer_text')) ?></p>
      </div>
      <div class="col-lg-4">
        <h6 class="fw-bold mb-3">Tautan</h6>
        <ul class="list-unstyled small footer-links">
          <li><a href="<?= BASE_URL ?>/siswa">Data Siswa</a></li>
          <li><a href="<?= BASE_URL ?>/struktur">Struktur Kelas</a></li>
          <li><a href="<?= BASE_URL ?>/album">Album Foto</a></li>
          <li><a href="<?= BASE_URL ?>/tentang">Tentang Kami</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h6 class="fw-bold mb-3">Kontak</h6>
        <ul class="list-unstyled small text-secondary">
          <li class="mb-2"><i class="fa-solid fa-location-dot me-2"></i><?= e(setting('alamat')) ?></li>
          <li class="mb-2"><i class="fa-solid fa-phone me-2"></i><?= e(setting('no_hp')) ?></li>
          <li class="mb-2"><i class="fa-solid fa-envelope me-2"></i><?= e(setting('email')) ?></li>
        </ul>
        <div class="d-flex gap-3 mt-3">
          <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" class="text-light" target="_blank" rel="noopener"><i class="fa-brands fa-instagram fs-5"></i></a><?php endif; ?>
          <?php if (setting('tiktok')): ?><a href="<?= e(setting('tiktok')) ?>" class="text-light" target="_blank" rel="noopener"><i class="fa-brands fa-tiktok fs-5"></i></a><?php endif; ?>
        </div>
      </div>
    </div>
    <hr class="border-secondary my-4">
    <p class="text-center text-secondary small mb-0"><?= e(setting('copyright')) ?></p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
