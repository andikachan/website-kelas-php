<?php
/** Controller: sitemap.xml otomatis */

header('Content-Type: application/xml; charset=utf-8');

$urls = [
    ['loc' => BASE_URL . '/', 'priority' => '1.0'],
    ['loc' => BASE_URL . '/siswa', 'priority' => '0.8'],
    ['loc' => BASE_URL . '/struktur', 'priority' => '0.6'],
    ['loc' => BASE_URL . '/album', 'priority' => '0.7'],
    ['loc' => BASE_URL . '/tentang', 'priority' => '0.6'],
    ['loc' => BASE_URL . '/kontak', 'priority' => '0.5'],
];

$siswaSlugs = db()->query('SELECT slug, updated_at FROM siswa WHERE is_active = 1')->fetchAll();
foreach ($siswaSlugs as $s) {
    $urls[] = ['loc' => BASE_URL . '/siswa/' . $s['slug'], 'priority' => '0.6', 'lastmod' => $s['updated_at']];
}

$albumSlugs = db()->query('SELECT slug, updated_at FROM album WHERE is_active = 1')->fetchAll();
foreach ($albumSlugs as $a) {
    $urls[] = ['loc' => BASE_URL . '/album/' . $a['slug'], 'priority' => '0.6', 'lastmod' => $a['updated_at']];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc']) . "</loc>\n";
    if (!empty($u['lastmod'])) {
        echo '    <lastmod>' . date('c', strtotime($u['lastmod'])) . "</lastmod>\n";
    }
    echo '    <priority>' . $u['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
