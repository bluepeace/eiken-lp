<?php
/**
 * XML サイトマップ（https://aiken.life/sitemap.xml で配信）
 * URL 一覧は includes/sitemap-entries.php。
 * lastmod はデプロイ時に scripts/build-sitemap-lastmod.php が作る includes/sitemap-lastmod.json から出す。
 * そのファイルが無い URL（手元、ブログ）は lastmod を出さない。毎回今日の日付を出すと、どのページが変わったかが伝わらない。
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/sitemap-entries.php';

header('Content-Type: application/xml; charset=UTF-8');

$esc = static function (string $s): string {
    return htmlspecialchars($s, ENT_XML1 | ENT_COMPAT, 'UTF-8');
};

$lastmods = [];
$lastmod_file = __DIR__ . '/includes/sitemap-lastmod.json';
if (is_file($lastmod_file)) {
    $decoded = json_decode((string) file_get_contents($lastmod_file), true);
    if (is_array($decoded)) {
        $lastmods = $decoded;
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach (sitemap_entries() as $e) {
    echo "  <url>\n";
    echo '    <loc>' . $esc($e['loc']) . "</loc>\n";
    $lastmod = $lastmods[$e['loc']] ?? null;
    if (is_string($lastmod) && $lastmod !== '') {
        echo '    <lastmod>' . $esc($lastmod) . "</lastmod>\n";
    }
    echo '    <changefreq>' . $esc($e['changefreq']) . "</changefreq>\n";
    echo '    <priority>' . $esc($e['priority']) . "</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>';
