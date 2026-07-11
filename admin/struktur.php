<?php
require __DIR__ . '/includes/admin_init.php';

$action = $_GET['action'] ?? 'list';
$id     = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    verifyCsrf();
    $editId    = (int) ($_POST['id'] ?? 0);
    $nama      = clean($_POST['nama'] ?? '');
    $jabatan   = clean($_POST['jabatan'] ?? '');
    $deskripsi = clean($_POST['deskripsi'] ?? '');
    $urutan    = (int) ($_POST['urutan'] ?? 0);

    $errors = [];
    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if ($jabatan === '') $errors[] = 'Jabatan wajib diisi.';

    $uploadError = null;
    $fotoName = null;
    if (!empty($_FILES['foto']['name'])) {
        $fotoName = handleImageUpload($_FILES['foto'], 'pengurus', $uploadError);
        if ($uploadError) $errors[] = $uploadError;
    }

    if (empty($errors)) {
        if ($editId > 0) {
            $old = db()->prepare('SELECT foto FROM struktur WHERE id = ?');
            $old->execute([$editId]);
            $oldFoto = $old->fetchColumn();

            $sql = 'UPDATE struktur SET nama=?, jabatan=?, deskripsi=?, urutan=?' . ($fotoName ? ', foto=?' : '') . ' WHERE id=?';
            $params = [$nama, $jabatan, $deskripsi, $urutan];
            if ($fotoName) $params[] = $fotoName;
            $params[] = $editId;
            db()->prepare($sql)->execute($params);
            if ($fotoName && $oldFoto) deleteUploadedFile('pengurus', $oldFoto);
            logActivity("Mengubah struktur: $nama ($jabatan)");
            setFlash('success', 'Data struktur berhasil diperbarui.');
        } else {
            $stmt = db()->prepare('INSERT INTO struktur (nama, jabatan, foto, deskripsi, urutan) VALUES (?,?,?,?,?)');
            $stmt->execute([$nama, $jabatan, $fotoName, $deskripsi, $urutan]);
            logActivity("Menambahkan struktur: $nama ($jabatan)");
            setFlash('success', 'Data struktur berhasil ditambahkan.');
        }
        redirect('/admin/struktur.php');
    } else {
        setFlash('error', implode(' ', $errors));
    }
}

if ($action === 'delete' && $id > 0) {
    verifyCsrf();
    $stmt = db()->prepare('SELECT nama, foto FROM struktur WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        db()->prepare('DELETE FROM struktur WHERE id = ?')->execute([$id]);
        deleteUploadedFile('pengurus', $row['foto']);
        logActivity("Menghapus struktur: {$row['nama']}");
        setFlash('success', 'Data struktur berhasil dihapus.');
    }
    redirect('/admin/struktur.php');
}

$editData = null;
if ($action === 'form' && $id > 0) {
    $stmt = db()->prepare('SELECT * FROM struktur WHERE id = ?');
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
}

$strukturList = db()->query('SELECT * FROM struktur ORDER BY urutan ASC, id ASC')->fetchAll();

$pageTitle  = 'Struktur Kelas';
$activeMenu = 'struktur';
require __DIR__ . '/views/partials/layout_top.php';
?>

<?php if ($action === 'form'): ?>
  <div class="admin-card" style="max-width:700px;">
    <h6 class="fw-bold mb-4"><?= $editData ? 'Edit Pengurus' : 'Tambah Pengurus' ?></h6>
    <form method="post" enctype="multipart/form-data" class="form-elegant" action="<?= BASE_URL ?>/admin/struktur.php">
      <?= csrfField() ?>
      <input type="hidden" name="form_action" value="save">
      <?php if ($editData): ?><input type="hidden" name="id" value="<?= (int) $editData['id'] ?>"><?php endif; ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" required value="<?= e($editData['nama'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Jabatan</label>
          <input type="text" name="jabatan" class="form-control" required placeholder="Ketua / Wakil / Sekretaris / Bendahara / Koordinator" value="<?= e($editData['jabatan'] ?? '') ?>">
        </div>
        <div class="col-12">
          <label>Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="3"><?= e($editData['deskripsi'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
          <label>Foto</label>
          <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
          <?php if (!empty($editData['foto'])): ?><img src="<?= UPLOAD_URL ?>/pengurus/<?= e($editData['foto']) ?>" class="thumb-sm mt-2" style="width:70px;height:70px;"><?php endif; ?>
        </div>
        <div class="col-md-6">
          <label>Urutan Tampil</label>
          <input type="number" name="urutan" class="form-control" value="<?= e($editData['urutan'] ?? 0) ?>">
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn-dark-elegant">Simpan</button>
          <a href="<?= BASE_URL ?>/admin/struktur.php" class="btn-outline-elegant">Batal</a>
        </div>
      </div>
    </form>
  </div>
<?php else: ?>
  <div class="d-flex justify-content-end mb-3">
    <a href="<?= BASE_URL ?>/admin/struktur.php?action=form" class="btn-dark-elegant btn-sm"><i class="fa-solid fa-plus me-1"></i>Tambah Pengurus</a>
  </div>
  <div class="admin-card">
    <div class="table-responsive">
      <table class="table table-elegant align-middle">
        <thead><tr><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Urutan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($strukturList)): ?><tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data.</td></tr><?php endif; ?>
          <?php foreach ($strukturList as $p): ?>
          <tr>
            <td><img src="<?= $p['foto'] ? UPLOAD_URL . '/pengurus/' . e($p['foto']) : 'https://via.placeholder.com/60' ?>" class="thumb-sm"></td>
            <td><?= e($p['nama']) ?></td>
            <td><?= e($p['jabatan']) ?></td>
            <td><?= (int) $p['urutan'] ?></td>
            <td class="text-end">
              <a href="<?= BASE_URL ?>/admin/struktur.php?action=form&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-pen"></i></a>
              <form method="post" action="<?= BASE_URL ?>/admin/struktur.php?action=delete&id=<?= $p['id'] ?>" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                <?= csrfField() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
