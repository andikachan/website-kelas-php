<?php
require __DIR__ . '/includes/admin_init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    updateSetting('meta_title', clean($_POST['meta_title'] ?? ''));
    updateSetting('meta_description', clean($_POST['meta_description'] ?? ''));
    updateSetting('meta_keyword', clean($_POST['meta_keyword'] ?? ''));
    updateSetting('twitter_card', clean($_POST['twitter_card'] ?? 'summary_large_image'));
    updateSetting('google_analytics', clean($_POST['google_analytics'] ?? ''));
    updateSetting('gsc_verification', clean($_POST['gsc_verification'] ?? ''));
    updateSetting('facebook_pixel', clean($_POST['facebook_pixel'] ?? ''));

    if (!empty($_FILES['og_image']['name'])) {
        $err = null;
        $newFile = handleImageUpload($_FILES['og_image'], 'logo', $err);
        if ($newFile) {
            $old = setting('og_image');
            updateSetting('og_image', $newFile);
            if ($old) deleteUploadedFile('logo', $old);
        } elseif ($err) {
            setFlash('error', $err);
            redirect('/admin/seo.php');
        }
    }

    logActivity('Memperbarui pengaturan SEO');
    setFlash('success', 'Pengaturan SEO berhasil disimpan.');
    redirect('/admin/seo.php');
}

$pageTitle  = 'Pengaturan SEO';
$activeMenu = 'seo';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="admin-card" style="max-width:800px;">
  <form method="post" enctype="multipart/form-data" class="form-elegant">
    <?= csrfField() ?>
    <div class="row g-3">
      <div class="col-12">
        <label>Meta Title</label>
        <input type="text" name="meta_title" class="form-control" value="<?= e(setting('meta_title')) ?>">
      </div>
      <div class="col-12">
        <label>Meta Description</label>
        <textarea name="meta_description" class="form-control" rows="2"><?= e(setting('meta_description')) ?></textarea>
      </div>
      <div class="col-12">
        <label>Meta Keyword (pisahkan dengan koma)</label>
        <input type="text" name="meta_keyword" class="form-control" value="<?= e(setting('meta_keyword')) ?>">
      </div>
      <div class="col-md-6">
        <label>Open Graph Image</label>
        <input type="file" name="og_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <?php if (setting('og_image')): ?><img src="<?= UPLOAD_URL ?>/logo/<?= e(setting('og_image')) ?>" class="thumb-sm mt-2"><?php endif; ?>
      </div>
      <div class="col-md-6">
        <label>Twitter Card Type</label>
        <select name="twitter_card" class="form-select">
          <option value="summary" <?= setting('twitter_card') === 'summary' ? 'selected' : '' ?>>summary</option>
          <option value="summary_large_image" <?= setting('twitter_card') === 'summary_large_image' ? 'selected' : '' ?>>summary_large_image</option>
        </select>
      </div>
      <div class="col-md-4">
        <label>Google Analytics ID</label>
        <input type="text" name="google_analytics" class="form-control" placeholder="G-XXXXXXX" value="<?= e(setting('google_analytics')) ?>">
      </div>
      <div class="col-md-4">
        <label>Google Search Console Verification</label>
        <input type="text" name="gsc_verification" class="form-control" value="<?= e(setting('gsc_verification')) ?>">
      </div>
      <div class="col-md-4">
        <label>Facebook Pixel ID</label>
        <input type="text" name="facebook_pixel" class="form-control" value="<?= e(setting('facebook_pixel')) ?>">
      </div>
      <div class="col-12"><button type="submit" class="btn-dark-elegant">Simpan</button></div>
    </div>
  </form>
  <hr>
  <p class="small text-secondary mb-0">
    <i class="fa-solid fa-circle-info me-1"></i>
    Sitemap otomatis tersedia di <code><?= BASE_URL ?>/sitemap.xml</code> dan robots.txt di <code><?= BASE_URL ?>/robots.txt</code>.
  </p>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
