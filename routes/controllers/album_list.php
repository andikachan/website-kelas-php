<?php
/** Controller: Daftar Album (filter kategori + pagination) */

$kategori = clean($_GET['kategori'] ?? '');
$page     = max(1, (int) ($_GET['page'] ?? 1));
$perPage  = 9;

$where  = 'WHERE is_active = 1';
$params = [];
if ($kategori !== '') {
    $where .= ' AND kategori = ?';
    $params[] = $kategori;
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM album $where");
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();
$pg = paginate($totalRows, $perPage, $page);

$stmt = db()->prepare("SELECT * FROM album $where ORDER BY tanggal DESC, id DESC LIMIT {$pg['per_page']} OFFSET {$pg['offset']}");
$stmt->execute($params);
$albumList = $stmt->fetchAll();

$kategoriList = db()->query('SELECT DISTINCT kategori FROM album WHERE kategori IS NOT NULL AND kategori != "" ORDER BY kategori ASC')->fetchAll(PDO::FETCH_COLUMN);

$pageTitle       = 'Album Foto - ' . setting('nama_kelas');
$pageDescription = 'Galeri dokumentasi kegiatan ' . setting('nama_kelas') . '.';
$breadcrumb      = ['Album' => BASE_URL . '/album'];

view('album_list', compact('albumList', 'kategoriList', 'kategori', 'pg', 'pageTitle', 'pageDescription', 'breadcrumb'));
