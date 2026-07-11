<?php
require __DIR__ . '/includes/admin_init.php';

$action = $_GET['action'] ?? 'list';
$id     = (int) ($_GET['id'] ?? 0);

/* ---------- PROSES SIMPAN (create/update) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    verifyCsrf();

    $editId       = (int) ($_POST['id'] ?? 0);
    $nis          = clean($_POST['nis'] ?? '');
    $nama         = clean($_POST['nama'] ?? '');
    $jenisKelamin = clean($_POST['jenis_kelamin'] ?? '');
    $tempatLahir  = clean($_POST['tempat_lahir'] ?? '');
    $tanggalLahir = clean($_POST['tanggal_lahir'] ?? '') ?: null;
    $alamat       = clean($_POST['alamat'] ?? '');
    $noHp         = clean($_POST['no_hp'] ?? '');
    $hobi         = clean($_POST['hobi'] ?? '');
    $citaCita     = clean($_POST['cita_cita'] ?? '');
    $motto        = clean($_POST['motto'] ?? '');
    $instagram    = clean($_POST['instagram'] ?? '');
    $tiktok       = clean($_POST['tiktok'] ?? '');
    $isActive     = isset($_POST['is_active']) ? 1 : 0;

    $errors = [];
    if ($nis === '') $errors[] = 'NIS wajib diisi.';
    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if (!in_array($jenisKelamin, ['Laki-laki', 'Perempuan'], true)) $errors[] = 'Jenis kelamin tidak valid.';

    $uploadError = null;
    $fotoName = null;
    if (!empty($_FILES['foto']['name'])) {
        $fotoName = handleImageUpload($_FILES['foto'], 'siswa', $uploadError);
        if ($uploadError) $errors[] = $uploadError;
    }

    if (empty($errors)) {
        $slugBase = slugify($nama);
        $slug = $slugBase;
        $i = 1;
        while (true) {
            $check = db()->prepare('SELECT id FROM siswa WHERE slug = ? AND id != ?');
            $check->execute([$slug, $editId]);
            if (!$check->fetch()) break;
            $slug = $slugBase . '-' . (++$i);
        }

        if ($editId > 0) {
            // Update
            $old = db()->prepare('SELECT foto FROM siswa WHERE id = ?');
            $old->execute([$editId]);
            $oldFoto = $old->fetchColumn();

            $sql = 'UPDATE siswa SET nis=?, nama=?, slug=?, jenis_kelamin=?, tempat_lahir=?, tanggal_lahir=?, alamat=?, no_hp=?, hobi=?, cita_cita=?, motto=?, instagram=?, tiktok=?, is_active=?' . ($fotoName ? ', foto=?' : '') . ' WHERE id=?';
            $params = [$nis, $nama, $slug, $jenisKelamin, $tempatLahir, $tanggalLahir, $alamat, $noHp, $hobi, $citaCita, $motto, $instagram, $tiktok, $isActive];
            if ($fotoName) $params[] = $fotoName;
            $params[] = $editId;
            db()->prepare($sql)->execute($params);

            if ($fotoName && $oldFoto) deleteUploadedFile('siswa', $oldFoto);
            logActivity("Mengubah data siswa: $nama");
            setFlash('success', 'Data siswa berhasil diperbarui.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO siswa (nis, nama, slug, foto, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_hp, hobi, cita_cita, motto, instagram, tiktok, is_active)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            );
            $stmt->execute([$nis, $nama, $slug, $fotoName, $jenisKelamin, $tempatLahir, $tanggalLahir, $alamat, $noHp, $hobi, $citaCita, $motto, $instagram, $tiktok, $isActive]);
            logActivity("Menambahkan siswa baru: $nama");
            setFlash('success', 'Siswa baru berhasil ditambahkan.');
        }
        redirect('/admin/siswa.php');
    } else {
        setFlash('error', implode(' ', $errors));
    }
}

/* ---------- HAPUS ---------- */
if ($action === 'delete' && $id > 0) {
    verifyCsrf();
    $stmt = db()->prepare('SELECT nama, foto FROM siswa WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        db()->prepare('DELETE FROM siswa WHERE id = ?')->execute([$id]);
        deleteUploadedFile('siswa', $row['foto']);
        logActivity("Menghapus siswa: {$row['nama']}");
        setFlash('success', 'Siswa berhasil dihapus.');
    }
    redirect('/admin/siswa.php');
}

/* ---------- DATA UNTUK FORM EDIT ---------- */
$editData = null;
if ($action === 'form' && $id > 0) {
    $stmt = db()->prepare('SELECT * FROM siswa WHERE id = ?');
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
}

/* ---------- DATA UNTUK LIST ---------- */
$keyword = clean($_GET['q'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where   = 'WHERE 1=1';
$params  = [];
if ($keyword !== '') {
    $where .= ' AND (nama LIKE ? OR nis LIKE ?)';
    $params[] = "%$keyword%"; $params[] = "%$keyword%";
}
$countStmt = db()->prepare("SELECT COUNT(*) FROM siswa $where");
$countStmt->execute($params);
$pg = paginate((int) $countStmt->fetchColumn(), $perPage, $page);

$stmt = db()->prepare("SELECT * FROM siswa $where ORDER BY id DESC LIMIT {$pg['per_page']} OFFSET {$pg['offset']}");
$stmt->execute($params);
$siswaList = $stmt->fetchAll();

$pageTitle  = 'Data Siswa';
$activeMenu = 'siswa';
require __DIR__ . '/views/partials/layout_top.php';
?>

<?php if ($action === 'form'): ?>
  <!-- ================= FORM TAMBAH/EDIT ================= -->
  <div class="admin-card" style="max-width:900px;">
    <h6 class="fw-bold mb-4"><?= $editData ? 'Edit Siswa' : 'Tambah Siswa Baru' ?></h6>
    <form method="post" enctype="multipart/form-data" class="form-elegant" action="<?= BASE_URL ?>/admin/siswa.php">
      <?= csrfField() ?>
      <input type="hidden" name="form_action" value="save">
      <?php if ($editData): ?><input type="hidden" name="id" value="<?= (int) $editData['id'] ?>"><?php endif; ?>

      <div class="row g-3">
        <div class="col-md-4">
          <label>NIS</label>
          <input type="text" name="nis" class="form-control" required value="<?= e($editData['nis'] ?? '') ?>">
        </div>
        <div class="col-md-5">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" required value="<?= e($editData['nama'] ?? '') ?>">
        </div>
        <div class="col-md-3">
          <label>Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-select" required>
            <option value="Laki-laki" <?= ($editData['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="Perempuan" <?= ($editData['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
          </select>
        </div>
        <div class="col-md-6">
          <label>Tempat Lahir</label>
          <input type="text" name="tempat_lahir" class="form-control" value="<?= e($editData['tempat_lahir'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir" class="form-control" value="<?= e($editData['tanggal_lahir'] ?? '') ?>">
        </div>
        <div class="col-12">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" rows="2"><?= e($editData['alamat'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
          <label>Nomor HP</label>
          <input type="text" name="no_hp" class="form-control" value="<?= e($editData['no_hp'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Hobi</label>
          <input type="text" name="hobi" class="form-control" value="<?= e($editData['hobi'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Cita-cita</label>
          <input type="text" name="cita_cita" class="form-control" value="<?= e($editData['cita_cita'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Motto</label>
          <input type="text" name="motto" class="form-control" value="<?= e($editData['motto'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Instagram (URL)</label>
          <input type="text" name="instagram" class="form-control" value="<?= e($editData['instagram'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>TikTok (URL)</label>
          <input type="text" name="tiktok" class="form-control" value="<?= e($editData['tiktok'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label>Foto <?= $editData ? '(kosongkan jika tidak ingin mengubah)' : '' ?></label>
          <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
          <?php if (!empty($editData['foto'])): ?>
            <img src="<?= UPLOAD_URL ?>/siswa/<?= e($editData['foto']) ?>" class="thumb-sm mt-2" style="width:70px;height:70px;">
          <?php endif; ?>
        </div>
        <div class="col-md-6 d-flex align-items-end">
          <div class="form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" <?= (($editData['is_active'] ?? 1)) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Tampilkan di Website</label>
          </div>
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn-dark-elegant">Simpan</button>
          <a href="<?= BASE_URL ?>/admin/siswa.php" class="btn-outline-elegant">Batal</a>
        </div>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- ================= LIST SISWA ================= -->
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="get" class="d-flex gap-2">
      <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama/NIS..." value="<?= e($keyword) ?>" style="width:220px;">
      <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
    <a href="<?= BASE_URL ?>/admin/siswa.php?action=form" class="btn-dark-elegant btn-sm"><i class="fa-solid fa-plus me-1"></i>Tambah Siswa</a>
  </div>

  <div class="admin-card">
    <div class="table-responsive">
      <table class="table table-elegant align-middle">
        <thead><tr><th>Foto</th><th>NIS</th><th>Nama</th><th>Jenis Kelamin</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
          <?php if (empty($siswaList)): ?>
            <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data siswa.</td></tr>
          <?php endif; ?>
          <?php foreach ($siswaList as $s): ?>
          <tr>
            <td><img src="<?= $s['foto'] ? UPLOAD_URL . '/siswa/' . e($s['foto']) : 'https://via.placeholder.com/60' ?>" class="thumb-sm"></td>
            <td><?= e($s['nis']) ?></td>
            <td><?= e($s['nama']) ?></td>
            <td><?= e($s['jenis_kelamin']) ?></td>
            <td><span class="badge bg-<?= $s['is_active'] ? 'success' : 'secondary' ?>"><?= $s['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
            <td class="text-end">
              <a href="<?= BASE_URL ?>/admin/siswa.php?action=form&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-pen"></i></a>
              <form method="post" action="<?= BASE_URL ?>/admin/siswa.php?action=delete&id=<?= $s['id'] ?>" class="d-inline" onsubmit="return confirm('Yakin hapus siswa ini?');">
                <?= csrfField() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ($pg['total_pages'] > 1): ?>
    <nav>
      <ul class="pagination pagination-sm mb-0">
        <?php for ($i = 1; $i <= $pg['total_pages']; $i++): ?>
          <li class="page-item <?= $i === $pg['current_page'] ? 'active' : '' ?>"><a class="page-link" href="?q=<?= urlencode($keyword) ?>&page=<?= $i ?>"><?= $i ?></a></li>
        <?php endfor; ?>
      </ul>
    </nav>
    <?php endif; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
