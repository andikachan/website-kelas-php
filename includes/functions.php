<?php
/**
 * Fungsi-fungsi umum: settings, auth, flash message, pagination, log aktivitas.
 */

/** Ambil semua setting sebagai array asosiatif (di-cache per request) */
function settings(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        $rows = db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        foreach ($rows as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $s = settings();
    return $s[$key] ?? $default;
}

function updateSetting(string $key, string $value): void
{
    $stmt = db()->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $stmt->execute([$key, $value]);
}

/** ---------- AUTH ---------- */

function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}

function requireAdminLogin(): void
{
    if (!isAdminLoggedIn()) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}

function currentAdmin(): ?array
{
    if (!isAdminLoggedIn()) return null;
    static $admin = null;
    if ($admin === null) {
        $stmt = db()->prepare('SELECT * FROM admin_users WHERE id = ?');
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch() ?: null;
    }
    return $admin;
}

/** ---------- FLASH MESSAGE ---------- */

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (empty($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/** ---------- PAGINATION ---------- */

function paginate(int $totalRows, int $perPage, int $currentPage): array
{
    $totalPages = max(1, (int) ceil($totalRows / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return [
        'total_rows'   => $totalRows,
        'total_pages'  => $totalPages,
        'current_page' => $currentPage,
        'per_page'     => $perPage,
        'offset'       => $offset,
    ];
}

/** ---------- LOGGING ---------- */

function appLog(string $message): void
{
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
    @file_put_contents(LOG_PATH . '/app.log', $line, FILE_APPEND | LOCK_EX);
}

function logActivity(string $action): void
{
    $admin = currentAdmin();
    $stmt = db()->prepare(
        'INSERT INTO activity_log (admin_id, username, action, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $admin['id'] ?? null,
        $admin['username'] ?? 'system',
        $action,
        currentIp(),
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);
}

/** ---------- MISC ---------- */

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function formatTanggalIndo(?string $date): string
{
    if (empty($date) || $date === '0000-00-00') return '-';
    $bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $ts = strtotime($date);
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Render partial view dengan data (extract sebagai variabel lokal) */
function view(string $viewPath, array $data = []): void
{
    extract($data);
    require ROOT_PATH . '/views/' . $viewPath . '.php';
}

function adminView(string $viewPath, array $data = []): void
{
    extract($data);
    require ROOT_PATH . '/admin/views/' . $viewPath . '.php';
}
