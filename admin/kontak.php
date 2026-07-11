<?php
require __DIR__ . '/includes/admin_init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    updateSetting('alamat', clean($_POST['alamat'] ?? ''));
    updateSetting('no_hp', clean($_POST['no_hp'] ?? ''));
    updateSetting('email', clean($_POST['email'] ?? ''));
    updateSetting('instagram', clean($_POST['instagram'] ?? ''));
    updateSetting('tiktok', clean($_POST['tiktok'] ?? ''));
    // maps_embed sengaja tidak di-clean() polos karena berisi kode iframe;
    // dibersihkan dengan cleanHtml agar hanya tag iframe dasar yang tersimpan.
    updateSetting('maps_embed', cleanMapsEmbed($_POST['maps_embed'] ?? ''));
    logActivity('Memperbarui pengaturan kontak');
    setFlash('success', 'Pengaturan kontak berhasil disimpan.');
    redirect('/admin/kontak.php');
}

$pageTitle  = 'Pengaturan Kontak';
$activeMenu = 'kontak';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="admin-card" style="max-width:800px;">
  <form method="post" class="form-elegant">
    <?= csrfField() ?>
    <div class="row g-3">
      <div class="col-12">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="2"><?= e(setting('alamat')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label>Nomor HP</label>
        <input type="text" name="no_hp" class="form-control" value="<?= e(setting('no_hp')) ?>">
      </div>
      <div class="col-md-6">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= e(setting('email')) ?>">
      </div>
      <div class="col-md-6">
        <label>Instagram (URL)</label>
        <input type="text" name="instagram" class="form-control" value="<?= e(setting('instagram')) ?>">
      </div>
      <div class="col-md-6">
        <label>TikTok (URL)</label>
        <input type="text" name="tiktok" class="form-control" value="<?= e(setting('tiktok')) ?>">
      </div>
      <div class="col-12">
        <label>Kode Embed Google Maps (iframe)</label>
        <textarea name="maps_embed" class="form-control" rows="3" placeholder='<iframe src="..."></iframe>'><?= e(setting('maps_embed')) ?></textarea>
        <div class="form-text">Tempel kode "Embed a map" dari Google Maps &rarr; Share &rarr; Embed a map.</div>
      </div>
      <div class="col-12"><button type="submit" class="btn-dark-elegant">Simpan</button></div>
    </div>
  </form>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
