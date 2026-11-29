<?php
/**
 * サイトマップの lastmod を、各ページの元ファイルの最終コミット日から作る。
 * デプロイ（.github/workflows/deploy.yml）で実行し、includes/sitemap-lastmod.json に書く。
 * git の履歴が全部必要（actions/checkout は fetch-depth: 0）。
 *
 *   php scripts/build-sitemap-lastmod.php
 */
declare(strict_types=1);

$root = dirname(__DIR__);
require_once $root . '/includes/sitemap-entries.php';

$map = [];
foreach (sitemap_entries() as $entry) {
    if ($entry['sources'] === []) {
        continue;
    }
    $args = implode(' ', array_map('escapeshellarg', $entry['sources']));
    $date = trim((string) shell_exec('git -C ' . escapeshellarg($root) . ' log -1 --format=%cs -- ' . $args));
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $map[$entry['loc']] = $date;
    } else {
        fwrite(STDERR, "lastmod なし: {$entry['loc']}\n");
    }
}

ksort($map);
$out = $root . '/includes/sitemap-lastmod.json';
file_put_contents($out, json_encode($map, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");
echo count($map) . " URLs -> includes/sitemap-lastmod.json\n";
