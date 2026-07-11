<?php
require __DIR__ . '/includes/admin_init.php';

if (($admin['role'] ?? '') !== 'superadmin') {
    setFlash('error', 'Hanya superadmin yang dapat mengakses backup database.');
    redirect('/admin/index.php');
}

/**
 * Export seluruh isi database menjadi file .sql menggunakan PHP murni
 * (tidak membutuhkan akses shell/mysqldump, sehingga tetap berjalan di shared hosting).
 */
if (($_GET['do'] ?? '') === 'download') {
    verifyCsrf();
    logActivity('Mengunduh backup database');

    $pdo = db();
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="backup-' . DB_NAME . '-' . date('Ymd-His') . '.sql"');

    echo "-- Backup Database: " . DB_NAME . "\n-- Dibuat: " . date('Y-m-d H:i:s') . "\n\n";
    echo "SET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $table) {
        $createRow = $pdo->query("SHOW CREATE TABLE `$table`")->fetch();
        echo "DROP TABLE IF EXISTS `$table`;\n";
        echo $createRow['Create Table'] . ";\n\n";

        $rows = $pdo->query("SELECT * FROM `$table`");
        foreach ($rows as $row) {
            $values = array_map(function ($v) use ($pdo) {
                return $v === null ? 'NULL' : $pdo->quote((string) $v);
            }, $row);
            echo "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
        }
        echo "\n";
    }
    echo "SET FOREIGN_KEY_CHECKS=1;\n";
    exit;
}

$pageTitle  = 'Backup Database';
$activeMenu = 'backup';
require __DIR__ . '/views/partials/layout_top.php';
?>

<div class="admin-card" style="max-width:600px;">
  <h6 class="fw-bold mb-3">Backup Database</h6>
  <p class="text-secondary small">Unduh seluruh isi database sebagai file <code>.sql</code>. Simpan file ini di tempat yang aman sebagai cadangan.</p>
  <a href="<?= BASE_URL ?>/admin/backup.php?do=download&csrf_token=<?= urlencode(csrfToken()) ?>" class="btn-dark-elegant">
    <i class="fa-solid fa-download me-2"></i>Download Backup Sekarang
  </a>
</div>

<?php require __DIR__ . '/views/partials/layout_bottom.php'; ?>
