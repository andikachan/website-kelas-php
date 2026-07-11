<?php
/** Controller: Detail Album (dengan lightbox) */

$slug = clean($_GET['slug'] ?? '');
$stmt = db()->prepare('SELECT * FROM album WHERE slug = ? AND is_active = 1 LIMIT 1');
$stmt->execute([$slug]);
$album = $stmt->fetch();

if (!$album) {
    http_response_code(404);
    require ROOT_PATH . '/routes/controllers/404.php';
    return;
}

$photoStmt = db()->prepare('SELECT * FROM album_photos WHERE album_id = ? ORDER BY urutan ASC, id ASC');
$photoStmt->execute([$album['id']]);
$photos = $photoStmt->fetchAll();

$pageTitle       = $album['judul'] . ' - Album ' . setting('nama_kelas');
$pageDescription = $album['deskripsi'] ?: ('Dokumentasi ' . $album['judul'] . ' - ' . setting('nama_kelas'));
$breadcrumb      = ['Album' => BASE_URL . '/album', $album['judul'] => BASE_URL . '/album/' . $album['slug']];

view('album_detail', compact('album', 'photos', 'pageTitle', 'pageDescription', 'breadcrumb'));
