<?php
require __DIR__ . '/includes/admin_init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    updateSetting('nama_website', clean($_POST['nama_website'] ?? ''));
    updateSetting('nama_kelas', clean($_POST['nama_kelas'] ?? ''));
    updateSetting('tahun_ajaran', clean($_POST['tahun_ajaran'] ?? ''));
    updateSetting('footer_text', clean($_POST['footer_text'] ?? ''));
    updateSetting('copyright', clean($_POST['copyright'] ?? ''));

    foreach (['logo' => 'logo', 'favicon' => 'logo'] as $field => $folder) {
        if (!empty($_FILES[$field]['name'])) {
            $err = null;
            $newFile = handleImageUpload($_FILES[$field], $folder, $err);
            if ($newFile) {
                $old = setting($field);
                updateSetting($field, $newFile);
                if ($old) deleteUploadedFile($folder, $old);
            } elseif ($err) {
                setFlash('error', $err);
                redirect('/admin/pengaturan.php');
            }
        }
    }

    logActivity('Memperbarui pengaturan website');
    setFlash('success', 'Pengaturan website berhasil disimpan.');
    redirect('/admin/pengaturan.php');
}

$pageTitle  = 'Pengaturan Website';
$activeMenu = 'pengaturan';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="admin-card" style="max-width:800px;">
  <form method="post" enctype="multipart/form-data" class="form-elegant">
    <?= csrfField() ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label>Nama Website</label>
        <input type="text" name="nama_website" class="form-control" value="<?= e(setting('nama_website')) ?>">
      </div>
      <div class="col-md-6">
        <label>Nama Kelas</label>
        <input type="text" name="nama_kelas" class="form-control" value="<?= e(setting('nama_kelas')) ?>">
      </div>
      <div class="col-md-6">
        <label>Tahun Ajaran</label>
        <input type="text" name="tahun_ajaran" class="form-control" value="<?= e(setting('tahun_ajaran')) ?>">
      </div>
      <div class="col-md-3">
        <label>Logo</label>
        <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <?php if (setting('logo')): ?><img src="<?= UPLOAD_URL ?>/logo/<?= e(setting('logo')) ?>" class="thumb-sm mt-2"><?php endif; ?>
      </div>
      <div class="col-md-3">
        <label>Favicon</label>
        <input type="file" name="favicon" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <?php if (setting('favicon')): ?><img src="<?= UPLOAD_URL ?>/logo/<?= e(setting('favicon')) ?>" class="thumb-sm mt-2"><?php endif; ?>
      </div>
      <div class="col-12">
        <label>Teks Footer</label>
        <input type="text" name="footer_text" class="form-control" value="<?= e(setting('footer_text')) ?>">
      </div>
      <div class="col-12">
        <label>Copyright</label>
        <input type="text" name="copyright" class="form-control" value="<?= e(setting('copyright')) ?>">
      </div>
      <div class="col-12"><button type="submit" class="btn-dark-elegant">Simpan</button></div>
    </div>
  </form>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
