<?php
/**
 * Koneksi database (PDO) + bootstrap default admin.
 */

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES    => false,
            ]);
        } catch (PDOException $e) {
            appLog('DB_CONNECTION_ERROR: ' . $e->getMessage());
            http_response_code(500);
            die('Koneksi database gagal. Silakan periksa config/config.php.');
        }
    }
    return $pdo;
}

/**
 * Membuat akun admin default (admin / admin123) sekali saja
 * jika tabel admin_users masih kosong. Hash dibuat langsung oleh
 * PHP yang berjalan di server ini, jadi selalu kompatibel.
 */
function bootstrapAdmin(): void
{
    $pdo = db();
    $count = (int) $pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
    if ($count === 0) {
        $hash = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare(
            'INSERT INTO admin_users (username, password, full_name, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute(['admin', $hash, 'Administrator', 'superadmin']);
    }
}
