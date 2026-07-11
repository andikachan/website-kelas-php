<?php
/** Controller: Detail Siswa */

$slug = clean($_GET['slug'] ?? '');
$stmt = db()->prepare('SELECT * FROM siswa WHERE slug = ? AND is_active = 1 LIMIT 1');
$stmt->execute([$slug]);
$siswa = $stmt->fetch();

if (!$siswa) {
    http_response_code(404);
    require ROOT_PATH . '/routes/controllers/404.php';
    return;
}

$pageTitle       = $siswa['nama'] . ' - Siswa ' . setting('nama_kelas');
$pageDescription = 'Profil ' . $siswa['nama'] . ', siswa ' . setting('nama_kelas') . '. Hobi: ' . $siswa['hobi'] . '. Cita-cita: ' . $siswa['cita_cita'] . '.';
$breadcrumb      = ['Siswa' => BASE_URL . '/siswa', $siswa['nama'] => BASE_URL . '/siswa/' . $siswa['slug']];

view('siswa_detail', compact('siswa', 'pageTitle', 'pageDescription', 'breadcrumb'));
