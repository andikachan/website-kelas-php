<?php
require __DIR__ . '/includes/admin_init.php';

$action = $_GET['action'] ?? 'list';
$id     = (int) ($_GET['id'] ?? 0);

/* ---------- SIMPAN ALBUM (create/update info dasar) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    verifyCsrf();
    $editId    = (int) ($_POST['id'] ?? 0);
    $judul     = clean($_POST['judul'] ?? '');
    $kategori  = clean($_POST['kategori'] ?? '');
    $deskripsi = clean($_POST['deskripsi'] ?? '');
    $tanggal   = clean($_POST['tanggal'] ?? '') ?: date('Y-m-d');
    $isActive  = isset($_POST['is_active']) ? 1 : 0;

    $errors = [];
    if ($judul === '') $errors[] = 'Judul album wajib diisi.';

    $uploadError = null;
    $thumbName = null;
    if (!empty($_FILES['thumbnail']['name'])) {
        $thumbName = handleImageUpload($_FILES['thumbnail'], 'album', $uploadError);
        if ($uploadError) $errors[] = $uploadError;
    }

    if (empty($errors)) {
        $slugBase = slugify($judul);
        $slug = $slugBase;
        $i = 1;
        while (true) {
            $check = db()->prepare('SELECT id FROM album WHERE slug = ? AND id != ?');
            $check->execute([$slug, $editId]);
            if (!$check->fetch()) break;
            $slug = $slugBase . '-' . (++$i);
        }

        if ($editId > 0) {
            $old = db()->prepare('SELECT thumbnail FROM album WHERE id = ?');
            $old->execute([$editId]);
            $oldThumb = $old->fetchColumn();

            $sql = 'UPDATE album SET judul=?, slug=?, kategori=?, deskripsi=?, tanggal=?, is_active=?' . ($thumbName ? ', thumbnail=?' : '') . ' WHERE id=?';
            $params = [$judul, $slug, $kategori, $deskripsi, $tanggal, $isActive];
            if ($thumbName) $params[] = $thumbName;
            $params[] = $editId;
            db()->prepare($sql)->execute($params);
            if ($thumbName && $oldThumb) deleteUploadedFile('album', $oldThumb);
            $albumId = $editId;
            logActivity("Mengubah album: $judul");
        } else {
            $stmt = db()->prepare('INSERT INTO album (judul, slug, thumbnail, kategori, deskripsi, tanggal, is_active) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([$judul, $slug, $thumbName, $kategori, $deskripsi, $tanggal, $isActive]);
            $albumId = (int) db()->lastInsertId();
            logActivity("Menambahkan album baru: $judul");
        }

        // Upload multiple photos ke album_photos
        if (!empty($_FILES['photos']['name'][0])) {
            $count = count($_FILES['photos']['name']);
            $maxOrder = (int) db()->query("SELECT COALESCE(MAX(urutan),0) FROM album_photos WHERE album_id = $albumId")->fetchColumn();
            for ($i = 0; $i < $count; $i++) {
                if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                $file = [
                    'name' => $_FILES['photos']['name'][$i],
                    'type' => $_FILES['photos']['type'][$i],
                    'tmp_name' => $_FILES['photos']['tmp_name'][$i],
                    'error' => $_FILES['photos']['error'][$i],
                    'size' => $_FILES['photos']['size'][$i],
                ];
                $photoErr = null;
                $photoName = handleImageUpload($file, 'album', $photoErr);
                if ($photoName) {
                    $maxOrder++;
                    db()->prepare('INSERT INTO album_photos (album_id, file, urutan) VALUES (?,?,?)')->execute([$albumId, $photoName, $maxOrder]);
                }
            }
        }

        setFlash('success', 'Album berhasil disimpan.');
        redirect('/admin/album.php?action=form&id=' . $albumId);
    } else {
        setFlash('error', implode(' ', $errors));
    }
}

/* ---------- HAPUS ALBUM ---------- */
if ($action === 'delete' && $id > 0) {
    verifyCsrf();
    $stmt = db()->prepare('SELECT judul, thumbnail FROM album WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $photos = db()->prepare('SELECT file FROM album_photos WHERE album_id = ?');
        $photos->execute([$id]);
        foreach ($photos->fetchAll(PDO::FETCH_COLUMN) as $file) {
            deleteUploadedFile('album', $file);
        }
        db()->prepare('DELETE FROM album WHERE id = ?')->execute([$id]); // photos ikut terhapus via FK CASCADE
        deleteUploadedFile('album', $row['thumbnail']);
        logActivity("Menghapus album: {$row['judul']}");
        setFlash('success', 'Album berhasil dihapus.');
    }
    redirect('/admin/album.php');
}

/* ---------- HAPUS SATU FOTO DALAM ALBUM ---------- */
if ($action === 'delete_photo' && $id > 0) {
    verifyCsrf();
    $albumIdBack = (int) ($_GET['album_id'] ?? 0);
    $stmt = db()->prepare('SELECT file FROM album_photos WHERE id = ?');
    $stmt->execute([$id]);
    $file = $stmt->fetchColumn();
    if ($file) {
        db()->prepare('DELETE FROM album_photos WHERE id = ?')->execute([$id]);
        deleteUploadedFile('album', $file);
        logActivity('Menghapus foto dari album');
    }
    redirect('/admin/album.php?action=form&id=' . $albumIdBack);
}

/* ---------- DATA FORM ---------- */
$editData = null;
$albumPhotos = [];
if ($action === 'form' && $id > 0) {
    $stmt = db()->prepare('SELECT * FROM album WHERE id = ?');
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
    $photoStmt = db()->prepare('SELECT * FROM album_photos WHERE album_id = ? ORDER BY urutan ASC');
    $photoStmt->execute([$id]);
    $albumPhotos = $photoStmt->fetchAll();
}

/* ---------- LIST ---------- */
$albumList = db()->query('SELECT a.*, (SELECT COUNT(*) FROM album_photos p WHERE p.album_id = a.id) as jumlah_foto FROM album a ORDER BY a.id DESC')->fetchAll();

$pageTitle  = 'Album Foto';
$activeMenu = 'album';
require __DIR__ . '/views/partials/layout_top.php';
?>

<?php if ($action === 'form'): ?>
  <div class="admin-card mb-4" style="max-width:900px;">
    <h6 class="fw-bold mb-4"><?= $editData ? 'Edit Album' : 'Tambah Album Baru' ?></h6>
    <form method="post" enctype="multipart/form-data" class="form-elegant" action="<?= BASE_URL ?>/admin/album.php">
      <?= csrfField() ?>
      <input type="hidden" name="form_action" value="save">
      <?php if ($editData): ?><input type="hidden" name="id" value="<?= (int) $editData['id'] ?>"><?php endif; ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label>Judul Album</label>
          <input type="text" name="judul" class="form-control" required value="<?= e($editData['judul'] ?? '') ?>">
        </div>
        <div class="col-md-3">
          <label>Kategori</label>
          <input type="text" name="kategori" class="form-control" value="<?= e($editData['kategori'] ?? '') ?>">
        </div>
        <div class="col-md-3">
          <label>Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= e($editData['tanggal'] ?? date('Y-m-d')) ?>">
        </div>
        <div class="col-12">
          <label>Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="2"><?= e($editData['deskripsi'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
          <label>Thumbnail</label>
          <input type="file" name="thumbnail" class="form-control" accept=".jpg,.jpeg,.png,.webp">
          <?php if (!empty($editData['thumbnail'])): ?><img src="<?= UPLOAD_URL ?>/album/<?= e($editData['thumbnail']) ?>" class="thumb-sm mt-2" style="width:70px;height:70px;"><?php endif; ?>
        </div>
        <div class="col-md-6 d-flex align-items-end">
          <div class="form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" <?= (($editData['is_active'] ?? 1)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Tampilkan di Website</label>
          </div>
        </div>
        <div class="col-12">
          <label>Upload Banyak Foto (bisa pilih banyak sekaligus)</label>
          <input type="file" name="photos[]" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple>
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn-dark-elegant">Simpan</button>
          <a href="<?= BASE_URL ?>/admin/album.php" class="btn-outline-elegant">Kembali ke Daftar</a>
        </div>
      </div>
    </form>
  </div>

  <?php if ($editData && !empty($albumPhotos)): ?>
  <div class="admin-card">
    <h6 class="fw-bold mb-3">Foto dalam Album (<?= count($albumPhotos) ?>)</h6>
    <div class="row g-3">
      <?php foreach ($albumPhotos as $p): ?>
      <div class="col-6 col-md-3 col-lg-2">
        <div class="position-relative rounded-elegant overflow-hidden shadow-elegant" style="aspect-ratio:1/1;">
          <img src="<?= UPLOAD_URL ?>/album/<?= e($p['file']) ?>" class="w-100 h-100" style="object-fit:cover;">
          <form method="post" action="<?= BASE_URL ?>/admin/album.php?action=delete_photo&id=<?= $p['id'] ?>&album_id=<?= $editData['id'] ?>" onsubmit="return confirm('Hapus foto ini?');" class="position-absolute top-0 end-0 m-1">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-sm btn-danger" style="padding:.15rem .4rem;"><i class="fa-solid fa-xmark"></i></button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

<?php else: ?>
  <div class="d-flex justify-content-end mb-3">
    <a href="<?= BASE_URL ?>/admin/album.php?action=form" class="btn-dark-elegant btn-sm"><i class="fa-solid fa-plus me-1"></i>Tambah Album</a>
  </div>
  <div class="admin-card">
    <div class="table-responsive">
      <table class="table table-elegant align-middle">
        <thead><tr><th>Thumbnail</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Jumlah Foto</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($albumList)): ?><tr><td colspan="7" class="text-center text-secondary py-4">Belum ada album.</td></tr><?php endif; ?>
          <?php foreach ($albumList as $a): ?>
          <tr>
            <td><img src="<?= $a['thumbnail'] ? UPLOAD_URL . '/album/' . e($a['thumbnail']) : 'https://via.placeholder.com/60' ?>" class="thumb-sm"></td>
            <td><?= e($a['judul']) ?></td>
            <td><?= e($a['kategori'] ?: '-') ?></td>
            <td class="small"><?= formatTanggalIndo($a['tanggal']) ?></td>
            <td><?= (int) $a['jumlah_foto'] ?></td>
            <td><span class="badge bg-<?= $a['is_active'] ? 'success' : 'secondary' ?>"><?= $a['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
            <td class="text-end">
              <a href="<?= BASE_URL ?>/admin/album.php?action=form&id=<?= $a['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-pen"></i></a>
              <form method="post" action="<?= BASE_URL ?>/admin/album.php?action=delete&id=<?= $a['id'] ?>" class="d-inline" onsubmit="return confirm('Yakin hapus album ini beserta semua fotonya?');">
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
