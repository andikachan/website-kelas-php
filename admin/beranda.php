<?php
require __DIR__ . '/includes/admin_init.php';

/* ---------- SIMPAN PENGATURAN BERANDA ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save_hero') {
    verifyCsrf();
    updateSetting('hero_title', clean($_POST['hero_title'] ?? ''));
    updateSetting('hero_subtitle', clean($_POST['hero_subtitle'] ?? ''));
    updateSetting('sambutan_ketua', clean($_POST['sambutan_ketua'] ?? ''));
    updateSetting('visi', clean($_POST['visi'] ?? ''));
    updateSetting('misi', clean($_POST['misi'] ?? ''));

    if (!empty($_FILES['hero_photo']['name'])) {
        $err = null;
        $newFile = handleImageUpload($_FILES['hero_photo'], 'logo', $err);
        if ($newFile) {
            $old = setting('hero_photo');
            updateSetting('hero_photo', $newFile);
            if ($old) deleteUploadedFile('logo', $old);
        } elseif ($err) {
            setFlash('error', $err);
            redirect('/admin/beranda.php');
        }
    }
    logActivity('Memperbarui pengaturan beranda');
    setFlash('success', 'Pengaturan beranda berhasil disimpan.');
    redirect('/admin/beranda.php');
}

/* ---------- SIMPAN STATISTIK ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save_statistik') {
    verifyCsrf();
    $labels = $_POST['stat_label'] ?? [];
    $nilais = $_POST['stat_nilai'] ?? [];
    $icons  = $_POST['stat_icon'] ?? [];
    $ids    = $_POST['stat_id'] ?? [];
    foreach ($labels as $i => $label) {
        $label = clean($label);
        $nilai = clean($nilais[$i] ?? '');
        $icon  = clean($icons[$i] ?? 'fa-star');
        $sid   = (int) ($ids[$i] ?? 0);
        if ($label === '') continue;
        if ($sid > 0) {
            db()->prepare('UPDATE statistik SET label=?, nilai=?, icon=?, urutan=? WHERE id=?')->execute([$label, $nilai, $icon, $i, $sid]);
        } else {
            db()->prepare('INSERT INTO statistik (label, nilai, icon, urutan) VALUES (?,?,?,?)')->execute([$label, $nilai, $icon, $i]);
        }
    }
    logActivity('Memperbarui statistik beranda');
    setFlash('success', 'Statistik berhasil disimpan.');
    redirect('/admin/beranda.php');
}
if (($_GET['action'] ?? '') === 'delete_statistik' && (int) ($_GET['id'] ?? 0) > 0) {
    verifyCsrf();
    db()->prepare('DELETE FROM statistik WHERE id=?')->execute([(int) $_GET['id']]);
    setFlash('success', 'Statistik dihapus.');
    redirect('/admin/beranda.php');
}

/* ---------- SIMPAN HIGHLIGHT SISWA ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'add_highlight') {
    verifyCsrf();
    $siswaId = (int) ($_POST['siswa_id'] ?? 0);
    $ket = clean($_POST['keterangan'] ?? '');
    if ($siswaId > 0) {
        $maxOrder = (int) db()->query('SELECT COALESCE(MAX(urutan),0) FROM highlight_siswa')->fetchColumn();
        db()->prepare('INSERT INTO highlight_siswa (siswa_id, keterangan, urutan) VALUES (?,?,?)')->execute([$siswaId, $ket, $maxOrder + 1]);
        setFlash('success', 'Highlight siswa ditambahkan.');
    }
    redirect('/admin/beranda.php');
}
if (($_GET['action'] ?? '') === 'delete_highlight' && (int) ($_GET['id'] ?? 0) > 0) {
    verifyCsrf();
    db()->prepare('DELETE FROM highlight_siswa WHERE id=?')->execute([(int) $_GET['id']]);
    setFlash('success', 'Highlight siswa dihapus.');
    redirect('/admin/beranda.php');
}

$statistikList = db()->query('SELECT * FROM statistik ORDER BY urutan ASC')->fetchAll();
$highlightList = db()->query(
    'SELECT h.*, s.nama FROM highlight_siswa h JOIN siswa s ON s.id = h.siswa_id ORDER BY h.urutan ASC'
)->fetchAll();
$siswaOptions = db()->query('SELECT id, nama FROM siswa WHERE is_active = 1 ORDER BY nama ASC')->fetchAll();

$pageTitle  = 'Pengaturan Beranda';
$activeMenu = 'beranda';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="admin-card mb-4">
  <h6 class="fw-bold mb-4">Hero, Sambutan &amp; Visi Misi</h6>
  <form method="post" enctype="multipart/form-data" class="form-elegant">
    <?= csrfField() ?>
    <input type="hidden" name="form_action" value="save_hero">
    <div class="row g-3">
      <div class="col-md-6">
        <label>Judul Hero</label>
        <input type="text" name="hero_title" class="form-control" value="<?= e(setting('hero_title')) ?>">
      </div>
      <div class="col-md-6">
        <label>Subjudul Hero</label>
        <input type="text" name="hero_subtitle" class="form-control" value="<?= e(setting('hero_subtitle')) ?>">
      </div>
      <div class="col-md-6">
        <label>Foto Hero / Kelas</label>
        <input type="file" name="hero_photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <?php if (setting('hero_photo')): ?><img src="<?= UPLOAD_URL ?>/logo/<?= e(setting('hero_photo')) ?>" class="thumb-sm mt-2" style="width:70px;height:70px;"><?php endif; ?>
      </div>
      <div class="col-12">
        <label>Sambutan Ketua Kelas</label>
        <textarea name="sambutan_ketua" class="form-control" rows="3"><?= e(setting('sambutan_ketua')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label>Visi</label>
        <textarea name="visi" class="form-control" rows="3"><?= e(setting('visi')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label>Misi</label>
        <textarea name="misi" class="form-control" rows="3"><?= e(setting('misi')) ?></textarea>
      </div>
      <div class="col-12"><button type="submit" class="btn-dark-elegant">Simpan</button></div>
    </div>
  </form>
</div>

<div class="admin-card mb-4">
  <h6 class="fw-bold mb-4">Statistik Beranda</h6>
  <form method="post" class="form-elegant">
    <?= csrfField() ?>
    <input type="hidden" name="form_action" value="save_statistik">
    <?php $rows = $statistikList ?: [['id'=>'','label'=>'','nilai'=>'','icon'=>'fa-star']]; ?>
    <div id="statistikRows">
      <?php foreach ($rows as $i => $s): ?>
      <div class="row g-2 mb-2 align-items-center">
        <input type="hidden" name="stat_id[]" value="<?= e($s['id'] ?? '') ?>">
        <div class="col-md-2"><input type="text" name="stat_icon[]" class="form-control form-control-sm" placeholder="fa-star" value="<?= e($s['icon'] ?? 'fa-star') ?>"></div>
        <div class="col-md-4"><input type="text" name="stat_label[]" class="form-control form-control-sm" placeholder="Label" value="<?= e($s['label'] ?? '') ?>"></div>
        <div class="col-md-3"><input type="text" name="stat_nilai[]" class="form-control form-control-sm" placeholder="Nilai" value="<?= e($s['nilai'] ?? '') ?>"></div>
        <?php if (!empty($s['id'])): ?>
        <div class="col-md-2">
          <a href="<?= BASE_URL ?>/admin/beranda.php?action=delete_statistik&id=<?= $s['id'] ?>&csrf_token=<?= urlencode(csrfToken()) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus statistik ini?')"><i class="fa-solid fa-trash"></i></a>
        </div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="small text-secondary">Kosongkan baris terakhir tetap ada untuk menambah baris baru saat disimpan (isi label & nilai untuk baris tambahan).</p>
    <button type="submit" class="btn-dark-elegant">Simpan Statistik</button>
  </form>
</div>

<div class="admin-card">
  <h6 class="fw-bold mb-4">Highlight Siswa di Beranda</h6>
  <form method="post" class="form-elegant row g-2 mb-4">
    <?= csrfField() ?>
    <input type="hidden" name="form_action" value="add_highlight">
    <div class="col-md-5">
      <select name="siswa_id" class="form-select form-select-sm" required>
        <option value="">-- Pilih Siswa --</option>
        <?php foreach ($siswaOptions as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['nama']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-5"><input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Keterangan (mis: Juara Olimpiade)"></div>
    <div class="col-md-2"><button type="submit" class="btn-dark-elegant btn-sm w-100">Tambah</button></div>
  </form>

  <?php if (empty($highlightList)): ?>
    <p class="text-secondary small mb-0">Belum ada siswa yang di-highlight.</p>
  <?php else: ?>
  <table class="table table-elegant table-sm">
    <thead><tr><th>Nama Siswa</th><th>Keterangan</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
      <?php foreach ($highlightList as $h): ?>
      <tr>
        <td><?= e($h['nama']) ?></td>
        <td><?= e($h['keterangan']) ?></td>
        <td class="text-end">
          <a href="<?= BASE_URL ?>/admin/beranda.php?action=delete_highlight&id=<?= $h['id'] ?>&csrf_token=<?= urlencode(csrfToken()) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus highlight ini?')"><i class="fa-solid fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
