<?php
/**
 * サイトマップの URL 一覧と、各 URL の lastmod を決める元ファイル。
 * sitemap.php と scripts/build-sitemap-lastmod.php の両方が使う。
 */
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/speaking-data.php';
require_once __DIR__ . '/writing-data.php';
require_once __DIR__ . '/reading-data.php';
require_once __DIR__ . '/listening-data.php';
require_once __DIR__ . '/vocabulary-data.php';
require_once __DIR__ . '/grammar-data.php';

/**
 * 多くのページで共通の部品。ここが変わっても各ページの lastmod は動かさない
 * （ヘッダーの修正で全ページの lastmod が変わると、どのページが変わったかが Google に伝わらない）。
 */
const SITEMAP_SHARED_SOURCES = [
    'config.php',
    'includes/grade-data.php',
    'includes/header.php',
    'includes/footer.php',
    'includes/grade-lightbox.php',
    'includes/faq-accordion.php',
    'includes/sections/plan.php',
    'includes/sections/cta.php',
    'includes/sections/howto.php',
    'includes/sections/lp_updates.php',
    'includes/sections/skill_deep.php',
    'includes/sections/skill_column.php',
];

/**
 * ページの入口ファイルと、そこから直接読む includes/ のファイル（共通部品を除く）。
 *
 * @param list<string> $extra 共通部品のうち、このページでは本文として数えるもの
 * @return list<string> リポジトリのルートからの相対パス
 */
function sitemap_sources(string $entry, array $extra = []): array
{
    $root = dirname(__DIR__);
    $sources = [$entry];
    $code = @file_get_contents($root . '/' . $entry);
    if (is_string($code) && preg_match_all("#__DIR__\\s*\\.\\s*'/(includes/[^']+\\.php)'#", $code, $m)) {
        foreach ($m[1] as $path) {
            if (!in_array($path, SITEMAP_SHARED_SOURCES, true)) {
                $sources[] = $path;
            }
        }
    }
    foreach ($extra as $path) {
        $sources[] = $path;
    }
    return array_values(array_unique($sources));
}

/**
 * @return list<array{loc: string, changefreq: string, priority: string, sources: list<string>}>
 */
function sitemap_entries(): array
{
    global $GRADES;
    $base = rtrim(SITE_URL, '/');
    $entries = [];

    $page = static function (string $path, string $entry, string $changefreq, string $priority) use ($base, &$entries): void {
        $entries[] = [
            'loc' => $base . $path,
            'changefreq' => $changefreq,
            'priority' => $priority,
            'sources' => sitemap_sources($entry),
        ];
    };

    $page('/', 'index.php', 'weekly', '1.0');
    $page('/llms.txt', 'llms.php', 'weekly', '0.3');
    $page('/about', 'about.php', 'monthly', '0.8');
    $page('/parents', 'parents.php', 'monthly', '0.8');
    $page('/school', 'school.php', 'monthly', '0.7');
    $page('/juku', 'juku.php', 'monthly', '0.7');
    $page('/guide', 'guide.php', 'monthly', '0.7');
    $page('/study', 'study.php', 'monthly', '0.7');
    $page('/eiken/', 'eiken.php', 'weekly', '0.9');
    $page('/faq', 'faq.php', 'monthly', '0.8');
    $page('/plan', 'plan.php', 'monthly', '0.8');
    $page('/cancel', 'cancel.php', 'yearly', '0.5');
    $page('/company', 'company.php', 'yearly', '0.5');
    $page('/media', 'media.php', 'monthly', '0.6');
    $page('/terms', 'terms.php', 'monthly', '0.5');
    $page('/privacy', 'privacy.php', 'monthly', '0.5');
    $page('/external-transmission', 'external-transmission.php', 'yearly', '0.4');
    $page('/contact', 'contact.php', 'yearly', '0.4');
    // ブログは WordPress 側で更新されるので、lastmod の元ファイルを持たない
    $entries[] = ['loc' => $base . '/blog/', 'changefreq' => 'weekly', 'priority' => '0.7', 'sources' => []];
    // /tokushoho は noindex のためサイトマップに含めない

    // 級LPのタイトルと説明文は config.php、本文は grade-data.php にある
    $grade_sources = sitemap_sources('grade.php', ['config.php', 'includes/grade-data.php']);
    foreach (array_keys($GRADES) as $level) {
        $entries[] = [
            'loc' => grade_url($level),
            'changefreq' => 'weekly',
            'priority' => '0.9',
            'sources' => $grade_sources,
        ];
    }

    $skills = [
        ['speaking.php', 'speaking_grade_slugs', 'speaking_page_path'],
        ['vocabulary.php', 'vocabulary_grade_slugs', 'vocabulary_page_path'],
        ['listening.php', 'listening_grade_slugs', 'listening_page_path'],
        ['grammar.php', 'grammar_grade_slugs', 'grammar_page_path'],
        ['reading.php', 'reading_grade_slugs', 'reading_page_path'],
        ['writing.php', 'writing_grade_slugs', 'writing_page_path'],
    ];
    foreach ($skills as [$entry, $slugs, $path_of]) {
        $sources = sitemap_sources($entry);
        foreach ($slugs() as $level) {
            $path = $path_of($level);
            if ($path === null) {
                continue;
            }
            $entries[] = [
                'loc' => $base . $path,
                'changefreq' => 'weekly',
                'priority' => '0.8',
                'sources' => $sources,
            ];
        }
    }

    return $entries;
}
