<?php
/**
 * Router sederhana (Front Controller Pattern).
 * Mencocokkan URL bersih (tanpa .php) ke controller yang sesuai.
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($scriptDir !== '' && strpos($uri, $scriptDir) === 0) {
    $uri = substr($uri, strlen($scriptDir));
}
$uri = '/' . trim($uri, '/');
$segments = $uri === '/' ? [] : explode('/', trim($uri, '/'));

$controllerDir = ROOT_PATH . '/routes/controllers';

try {
    switch ($segments[0] ?? '') {
        case '':
        case 'beranda':
            require $controllerDir . '/home.php';
            break;

        case 'siswa':
            if (isset($segments[1]) && $segments[1] !== '') {
                $_GET['slug'] = $segments[1];
                require $controllerDir . '/siswa_detail.php';
            } else {
                require $controllerDir . '/siswa_list.php';
            }
            break;

        case 'struktur':
            require $controllerDir . '/struktur.php';
            break;

        case 'album':
            if (isset($segments[1]) && $segments[1] !== '') {
                $_GET['slug'] = $segments[1];
                require $controllerDir . '/album_detail.php';
            } else {
                require $controllerDir . '/album_list.php';
            }
            break;

        case 'tentang':
            require $controllerDir . '/tentang.php';
            break;

        case 'kontak':
            require $controllerDir . '/kontak.php';
            break;

        case 'sitemap.xml':
            require $controllerDir . '/sitemap.php';
            break;

        default:
            http_response_code(404);
            require $controllerDir . '/404.php';
            break;
    }
} catch (Throwable $e) {
    appLog('ROUTER_ERROR: ' . $e->getMessage());
    http_response_code(500);
    echo APP_ENV === 'development'
        ? '<pre>' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>'
        : 'Terjadi kesalahan pada server.';
}
