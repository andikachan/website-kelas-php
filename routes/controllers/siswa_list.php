<?php
/** Controller: Daftar Siswa (search + pagination) */

$keyword = clean($_GET['q'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;

$where  = 'WHERE is_active = 1';
$params = [];
if ($keyword !== '') {
    $where .= ' AND (nama LIKE ? OR nis LIKE ?)';
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM siswa $where");
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();

$pg = paginate($totalRows, $perPage, $page);

$stmt = db()->prepare("SELECT * FROM siswa $where ORDER BY nama ASC LIMIT {$pg['per_page']} OFFSET {$pg['offset']}");
$stmt->execute($params);
$siswaList = $stmt->fetchAll();

$pageTitle       = 'Data Siswa - ' . setting('nama_kelas');
$pageDescription = 'Daftar siswa ' . setting('nama_kelas') . ' tahun ajaran ' . setting('tahun_ajaran') . '.';
$breadcrumb      = ['Siswa' => BASE_URL . '/siswa'];

view('siswa_list', compact('siswaList', 'keyword', 'pg', 'pageTitle', 'pageDescription', 'breadcrumb'));
