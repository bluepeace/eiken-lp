<?php
/**
 * JSON-LD（構造化データ） - SEO用
 * 必要に応じて index.php などで include
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}
$appSameAs = [rtrim(APP_URL, '/')];
if (defined('APP_STORE_URL') && APP_STORE_URL !== '') {
    $appSameAs[] = APP_STORE_URL;
}
if (defined('PLAY_STORE_URL') && PLAY_STORE_URL !== '') {
    $appSameAs[] = PLAY_STORE_URL;
}
$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => SITE_NAME . '（英検対策アプリ）',
    'alternateName' => [SITE_READING, '英検対策アプリ', '英検対策アプリ AiKen'],
    'description' => SITE_DESCRIPTION,
    'url' => rtrim(SITE_URL, '/') . '/',
    'sameAs' => $appSameAs,
    'inLanguage' => 'ja',
    'applicationCategory' => 'EducationalApplication',
    'operatingSystem' => 'Web, iOS, Android',
    'offers' => [
        [
            '@type' => 'Offer',
            'price' => '0',
            'priceCurrency' => 'JPY',
            'description' => 'Freeプラン。単語と、5級から2級の文法は回数制限なく利用できます。',
        ],
        [
            '@type' => 'Offer',
            'price' => (string) monthly_price_current(),
            'priceCurrency' => 'JPY',
            'description' => 'プレミアムプラン（月額・税込）。リーディング・リスニング・ライティング・スピーキングも制限なく使えます。',
        ],
    ],
];
?>
<script type="application/ld+json"><?php echo json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<?php
if (!empty($faq_schema_items) && is_array($faq_schema_items)) {
    $faqMainEntity = [];
    foreach ($faq_schema_items as $faqItem) {
        if (empty($faqItem['q']) || empty($faqItem['a'])) {
            continue;
        }
        $faqMainEntity[] = [
            '@type' => 'Question',
            'name' => $faqItem['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faqItem['a'],
            ],
        ];
    }
    if ($faqMainEntity) {
        $faqPageName = 'よくあるご質問｜' . SITE_NAME . '（英検対策アプリ）';
        if (($page ?? '') === 'speaking' && !empty($grade_data['name'])) {
            $faqPageName = $grade_data['name'] . 'のスピーキング対策｜よくある質問｜' . SITE_NAME;
        } elseif (($page ?? '') === 'writing' && !empty($grade_data['name'])) {
            $faqPageName = $grade_data['name'] . 'のライティング対策｜よくある質問｜' . SITE_NAME;
        } elseif (($page ?? '') === 'reading' && !empty($grade_data['name'])) {
            $faqPageName = $grade_data['name'] . 'のリーディング対策｜よくある質問｜' . SITE_NAME;
        } elseif (($page ?? '') === 'listening' && !empty($grade_data['name'])) {
            $faqPageName = $grade_data['name'] . 'のリスニング対策｜よくある質問｜' . SITE_NAME;
        } elseif (($page ?? '') === 'vocabulary' && !empty($grade_data['name'])) {
            $faqPageName = $grade_data['name'] . 'の単語対策｜よくある質問｜' . SITE_NAME;
        } elseif (($page ?? '') === 'grammar' && !empty($grade_data['name'])) {
            $faqPageName = $grade_data['name'] . 'の文法｜よくある質問｜' . SITE_NAME;
        } elseif (($page ?? '') === 'grade' && !empty($grade_data['name'])) {
            $faqPageName = $grade_data['name'] . 'のよくある質問｜' . SITE_NAME . '（英検対策アプリ）';
        }
        $faqLd = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'inLanguage' => 'ja',
            'name' => $faqPageName,
            'url' => $canonical ?? rtrim(SITE_URL, '/') . '/',
            'mainEntity' => $faqMainEntity,
        ];
        echo '<script type="application/ld+json">' . json_encode($faqLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
?>
