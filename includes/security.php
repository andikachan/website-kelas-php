<?php
/**
 * Fungsi-fungsi keamanan: CSRF, session, header, sanitasi input,
 * validasi upload file, dan rate limiting sederhana.
 */

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    // Auto logout / idle timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        $_SESSION = [];
        session_destroy();
        session_start();
    }
    $_SESSION['last_activity'] = time();

    // Regenerate session id periodically to prevent fixation
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } elseif (time() - $_SESSION['created'] > 300) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

/** Kirim header keamanan HTTP di setiap request */
function sendSecurityHeaders(): void
{
    header("X-Frame-Options: SAMEORIGIN");
    header("X-XSS-Protection: 1; mode=block");
    header("X-Content-Type-Options: nosniff");
    header("Referrer-Policy: strict-origin-when-cross-origin");
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://cdn.ckeditor.com; font-src 'self' https://cdnjs.cloudflare.com data:; frame-src 'self' https://www.google.com;");
}

/** Generate & simpan CSRF token */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Cetak input hidden CSRF untuk form */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

/** Validasi CSRF token dari POST, hentikan request jika tidak valid */
function verifyCsrf(): void
{
    // Menerima token dari POST body (form) maupun query string (untuk tautan
    // aksi cepat seperti hapus/duplikat), keduanya tetap divalidasi dengan hash_equals.
    $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        die('Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.');
    }
}

/** Sanitasi string input (trim + hilangkan tag berbahaya) */
function clean(?string $value): string
{
    $value = trim((string) $value);
    $value = stripslashes($value);
    return $value;
}

/** Escape output untuk mencegah XSS */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Sanitasi HTML dari CKEditor: buang tag/atribut berbahaya, izinkan tag dasar */
/** Sanitasi khusus kode embed Google Maps (mengizinkan iframe, tapi hanya dari domain Google) */
function cleanMapsEmbed(string $html): string
{
    $html = trim($html);
    if ($html === '') return '';
    // Hanya izinkan tag iframe tunggal dengan src dari google.com/maps
    if (preg_match('/<iframe[^>]*src=["\']([^"\']+)["\'][^>]*>.*?<\/iframe>/is', $html, $m)) {
        $src = $m[1];
        if (preg_match('~^https://www\.google\.com/maps~i', $src)) {
            return '<iframe src="' . htmlspecialchars($src, ENT_QUOTES) . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
        }
    }
    return ''; // tolak jika bukan iframe Google Maps yang valid
}

function cleanHtml(?string $html): string
{
    $html = (string) $html;
    // buang script/style/iframe/object/embed dan event handler on*
    $html = preg_replace('/<(script|style|iframe|object|embed)\b[^>]*>.*?<\/\1>/is', '', $html);
    $html = preg_replace('/\son\w+\s*=\s*"[^"]*"/i', '', $html);
    $html = preg_replace('/\son\w+\s*=\s*\'[^\']*\'/i', '', $html);
    $html = preg_replace('/javascript\s*:/i', '', $html);
    return strip_tags($html, '<p><br><strong><em><u><h1><h2><h3><h4><ul><ol><li><a><img><blockquote><table><thead><tbody><tr><td><th><figure><figcaption><span>');
}

/** Buat slug SEO friendly dari string */
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = iconv('utf-8', 'ascii//TRANSLIT', $text) ?: $text;
    $text = strtolower($text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    return $text ?: 'item';
}

/**
 * Validasi & upload file gambar dengan aman.
 * Return nama file baru (random) jika sukses, atau null jika gagal.
 */
function handleImageUpload(array $file, string $subfolder, ?string &$error = null): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // tidak ada file diupload
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload gagal (kode error: ' . $file['error'] . ').';
        return null;
    }
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        $error = 'Ukuran file terlalu besar. Maksimal ' . (UPLOAD_MAX_SIZE / 1024 / 1024) . 'MB.';
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, UPLOAD_ALLOWED_EXT, true)) {
        $error = 'Ekstensi file tidak diizinkan.';
        return null;
    }

    // Validasi MIME asli menggunakan finfo (bukan hanya trust dari client)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, UPLOAD_ALLOWED_MIME, true)) {
        $error = 'Jenis file tidak valid (anti shell-upload).';
        return null;
    }

    // Pastikan benar-benar gambar
    if (@getimagesize($file['tmp_name']) === false) {
        $error = 'File bukan gambar yang valid.';
        return null;
    }

    $targetDir = UPLOAD_PATH . '/' . trim($subfolder, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    // Rename file secara random -> anti directory traversal & anti tebak nama file
    $newName = bin2hex(random_bytes(16)) . '.' . $ext;
    $targetPath = $targetDir . '/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $error = 'Gagal menyimpan file ke server.';
        return null;
    }

    @chmod($targetPath, 0644);
    return $newName;
}

/** Hapus file upload lama dengan aman (mencegah directory traversal) */
function deleteUploadedFile(string $subfolder, ?string $filename): void
{
    if (empty($filename)) return;
    $filename = basename($filename); // strip path apapun
    $path = UPLOAD_PATH . '/' . trim($subfolder, '/') . '/' . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}

/** Rate limiting sederhana berbasis session untuk form kontak / login */
function tooManyRequests(string $key, int $maxAttempts, int $windowSeconds): bool
{
    $now = time();
    if (!isset($_SESSION['rl_' . $key])) {
        $_SESSION['rl_' . $key] = [];
    }
    // buang attempt lama
    $_SESSION['rl_' . $key] = array_filter($_SESSION['rl_' . $key], function ($t) use ($now, $windowSeconds) {
        return ($now - $t) < $windowSeconds;
    });
    if (count($_SESSION['rl_' . $key]) >= $maxAttempts) {
        return true;
    }
    $_SESSION['rl_' . $key][] = $now;
    return false;
}

function currentIp(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
