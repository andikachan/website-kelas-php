<?php
require __DIR__ . '/includes/admin_init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    updateSetting('profil_kelas', clean($_POST['profil_kelas'] ?? ''));
    updateSetting('visi', clean($_POST['visi'] ?? ''));
    updateSetting('misi', clean($_POST['misi'] ?? ''));
    updateSetting('motto', clean($_POST['motto'] ?? ''));
    updateSetting('guru_wali', clean($_POST['guru_wali'] ?? ''));
    logActivity('Memperbarui halaman Tentang');
    setFlash('success', 'Halaman Tentang berhasil diperbarui.');
    redirect('/admin/tentang.php');
}

$pageTitle  = 'Halaman Tentang';
$activeMenu = 'tentang';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="admin-card" style="max-width:800px;">
  <form method="post" class="form-elegant">
    <?= csrfField() ?>
    <div class="row g-3">
      <div class="col-12">
        <label>Profil Kelas</label>
        <textarea name="profil_kelas" class="form-control" rows="4"><?= e(setting('profil_kelas')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label>Visi</label>
        <textarea name="visi" class="form-control" rows="3"><?= e(setting('visi')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label>Misi</label>
        <textarea name="misi" class="form-control" rows="3"><?= e(setting('misi')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label>Motto</label>
        <input type="text" name="motto" class="form-control" value="<?= e(setting('motto')) ?>">
      </div>
      <div class="col-md-6">
        <label>Guru Wali Kelas</label>
        <input type="text" name="guru_wali" class="form-control" value="<?= e(setting('guru_wali')) ?>">
      </div>
      <div class="col-12"><button type="submit" class="btn-dark-elegant">Simpan</button></div>
    </div>
  </form>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
