<?php require ROOT_PATH . '/views/partials/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="section-title-eyebrow">Hubungi Kami</div>
    <h1 class="section-title">Kontak</h1>
    <p class="section-subtitle mb-5">Ada pertanyaan atau ingin bekerja sama? Kirim pesan lewat form di bawah ini.</p>

    <div class="row g-5">
      <div class="col-lg-5">
        <ul class="list-unstyled">
          <li class="d-flex gap-3 mb-4">
            <i class="fa-solid fa-location-dot fs-5"></i>
            <div>
              <div class="fw-semibold">Alamat</div>
              <div class="text-secondary small"><?= e(setting('alamat')) ?></div>
            </div>
          </li>
          <li class="d-flex gap-3 mb-4">
            <i class="fa-solid fa-phone fs-5"></i>
            <div>
              <div class="fw-semibold">Telepon</div>
              <div class="text-secondary small"><?= e(setting('no_hp')) ?></div>
            </div>
          </li>
          <li class="d-flex gap-3 mb-4">
            <i class="fa-solid fa-envelope fs-5"></i>
            <div>
              <div class="fw-semibold">Email</div>
              <div class="text-secondary small"><?= e(setting('email')) ?></div>
            </div>
          </li>
        </ul>
        <?php if (setting('maps_embed')): ?>
        <div class="rounded-elegant overflow-hidden shadow-elegant" style="aspect-ratio:4/3;">
          <?= setting('maps_embed') /* diisi admin, iframe embed peta */ ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="col-lg-7">
        <?php if ($success): ?>
          <div class="alert alert-success rounded-elegant"><i class="fa-solid fa-circle-check me-2"></i>Pesan Anda berhasil terkirim. Terima kasih!</div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger rounded-elegant">
            <ul class="mb-0">
              <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/kontak" class="form-elegant">
          <?= csrfField() ?>
          <!-- Honeypot anti-spam (disembunyikan dari user) -->
          <input type="text" name="website" value="" style="position:absolute; left:-9999px;" tabindex="-1" autocomplete="off">

          <div class="row g-3">
            <div class="col-md-6">
              <label for="nama">Nama Lengkap</label>
              <input type="text" id="nama" name="nama" class="form-control" required maxlength="150" value="<?= e($_POST['nama'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" class="form-control" required maxlength="150" value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="col-12">
              <label for="subjek">Subjek</label>
              <input type="text" id="subjek" name="subjek" class="form-control" maxlength="200" value="<?= e($_POST['subjek'] ?? '') ?>">
            </div>
            <div class="col-12">
              <label for="pesan">Pesan</label>
              <textarea id="pesan" name="pesan" rows="5" class="form-control" required maxlength="3000"><?= e($_POST['pesan'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn-dark-elegant">Kirim Pesan</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require ROOT_PATH . '/views/partials/footer.php'; ?>
