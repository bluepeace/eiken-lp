<?php
/**
 * LP共通設定（SEO・ドメイン・メタ情報）
 * aiken.life = LP / app.aiken.life = アプリ
 */
define('SITE_NAME', 'AiKen');
define('SITE_READING', 'アイケン');
define('SITE_DESCRIPTION', '英検対策アプリならAiKen（アイケン）。5級〜1級を本試験形式でまとめて対策。単語・リーディング・リスニング・ライティング・スピーキングに対応。文法は5級から2級まで、回数の上限なく。10,000問超、AI採点・添削。登録してすぐ始められます。');
define('SITE_URL', 'https://aiken.life');
define('APP_URL', 'https://app.aiken.life');

// www 付きホストは正規URLへ 301。パスとクエリ文字列はそのまま残す。
if (PHP_SAPI !== 'cli') {
    $aiken_request_host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $aiken_request_host = preg_replace('/:\d+$/', '', $aiken_request_host) ?? $aiken_request_host;
    if ($aiken_request_host === 'www.aiken.life') {
        $aiken_request_uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        if ($aiken_request_uri === '' || $aiken_request_uri[0] !== '/') {
            $aiken_request_uri = '/' . ltrim($aiken_request_uri, '/');
        }
        header('Location: ' . rtrim(SITE_URL, '/') . $aiken_request_uri, true, 301);
        exit;
    }
    unset($aiken_request_host, $aiken_request_uri);
}
/** iPhone / iPad（App Store）。LP のストア導線はここを正とする */
define('APP_STORE_URL', 'https://apps.apple.com/jp/app/aiken/id6814042355');
define('APP_STORE_ID', '6814042355');
/** Android（Google Play）。LP のストア導線はここを正とする */
define('PLAY_STORE_URL', 'https://play.google.com/store/apps/details?id=jp.eikenapp.app');
/**
 * App Store のキャンペーンリンク用プロバイダトークン（pt）。
 * App Store Connect → アプリ → アナリティクス →「キャンペーンリンクを生成」で表示される pt= の値。
 * 空のあいだは、ストアへのリンクに pt / ct を付けない（ct だけでは計測されない）。
 */
define('APP_STORE_PROVIDER_TOKEN', '129485458');
/** LP フッター著作権表示のリンク先 */
define('BLUEPIECE_LAB_URL', 'https://bluepiece.me/link');
define('BRAND_COLOR', '#50c2cb');
/** お問い合わせフォームの受信先・自動返信の From */
define('CONTACT_EMAIL', 'aiken.mame@gmail.com');
define('CONTACT_FROM_NAME', 'AiKen');
/** キーカラーより濃いテキスト用（キャッチコピーなど） */
define('BRAND_TEXT_COLOR', '#00a2af');
/** LP 本文・ナビの統一テキスト色 */
define('LP_TEXT_COLOR', '#232323');
/** 月額プランのOPEN記念価格（税込・円）。OPEN_CAMPAIGN_END まで新規に案内する */
define('MONTHLY_PRICE', 980);
/** 月額プランの定価（税込・円）。記念価格の翌日（日本時間）から新規はこの価格 */
define('MONTHLY_PRICE_REGULAR', 1480);
/** OPEN記念価格の適用終了日（Y-m-d・日本時間・当日まで有効）。翌日 0:00 から定価 */
define('OPEN_CAMPAIGN_END', '2026-12-31');
/** 無料体験日数（正式オープン以降） */
define('FREE_TRIAL_DAYS', 5);
/** クリスマスロゴの表示開始日（Y-m-d・日本時間・当日含む） */
define('XMAS_LOGO_START', '2026-12-20');
/** クリスマスロゴの表示終了日（Y-m-d・日本時間・当日含む） */
define('XMAS_LOGO_END', '2026-12-25');
/** 正月ロゴの表示開始日（Y-m-d・日本時間・当日含む） */
define('NEWYEAR_LOGO_START', '2027-01-01');
/** 正月ロゴの表示終了日（Y-m-d・日本時間・当日含む） */
define('NEWYEAR_LOGO_END', '2027-01-07');

require_once __DIR__ . '/includes/icons.php';
/** 英検コラム（WordPress）REST API（更新日順） */
define('BLOG_API_URL', 'https://aiken.life/blog/wp-json/wp/v2/posts');
/** 英検コラム RSS（REST 失敗時のフォールバック） */
define('BLOG_FEED_URL', 'https://aiken.life/blog/feed/');
/** TOPコラムカルーセルの表示件数（先頭はピックアップ、残りは最新記事） */
define('BLOG_CAROUSEL_LIMIT', 50);
/**
 * TOPの英検対策コラムで先頭に出す記事URL（指定した順）。
 * 指定以外は更新日の新しい順で埋める。古い記事もこのURLから拾います。
 */
$BLOG_CAROUSEL_PICKUP_URLS = [
    // 'https://aiken.life/blog/example-slug/',
];

// ページ別メタ（キー = ページ識別子）
$PAGE_META = [
    'top' => [
        'title' => '英検対策アプリ｜AiKen（アイケン）5級〜1級・本試験形式',
        'description' => SITE_DESCRIPTION,
        'og_type' => 'website',
    ],
    'about' => [
        'title' => '英検対策アプリ AiKen（アイケン）とは｜5級〜1級・本試験形式',
        'description' => '英検対策アプリAiKenとは？5級〜1級を本試験形式で学べる理由、AI採点、10,000問超の問題量までわかりやすく紹介。登録してすぐ始められます。',
        'og_type' => 'website',
    ],
    'faq' => [
        'title' => 'よくあるご質問｜おすすめの英検対策アプリAiKen',
        'description' => 'おすすめの英検対策アプリは？級対応・AI採点・始め方まで、保護者の疑問に答えます。5級〜1級対応のAiKenについて、よくあるご質問をまとめました。',
        'og_type' => 'website',
    ],
    'plan' => [
        'title' => '英検対策アプリの料金｜AiKen（アイケン）無料プランとプレミアム',
        'description' => '英検対策アプリAiKenの料金プラン。Freeプランは追加料金なしで、単語と5級から2級の文法を回数制限なく続けられます。プレミアムに加入すると、リーディング・リスニング・ライティング・スピーキングも制限なく使えます。',
        'og_type' => 'website',
    ],
    'tokushoho' => [
        'title' => '特定商取引法に基づく表記｜AiKen（アイケン）',
        'description' => 'AiKen（アイケン）のオンラインサービス（サブスクリプション）に関する特定商取引法に基づく表記です。',
        'og_type' => 'website',
        'robots' => 'noindex, follow',
        'omit_jsonld' => true,
    ],
    'terms' => [
        'title' => '利用規約｜AiKen（アイケン）',
        'description' => 'AiKen（アイケン）のご利用にあたっての利用規約です。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
    'privacy' => [
        'title' => 'プライバシーポリシー｜AiKen（アイケン）',
        'description' => 'AiKen（アイケン）における個人情報の取り扱いについて定めたプライバシーポリシーです。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
    'contact' => [
        'title' => 'お問い合わせ｜AiKen（アイケン）',
        'description' => '英検対策アプリAiKen（アイケン）へのお問い合わせフォームです。サービス内容・料金・不具合などについてご連絡ください。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
    'external' => [
        'title' => '外部送信に関する公表｜AiKen（アイケン）',
        'description' => 'AiKen（アイケン）公式サイトにおける、Google Tag Manager等への利用者情報の外部送信についての公表です。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
    'company' => [
        'title' => '会社・運営者情報｜AiKen（アイケン）',
        'description' => '英検対策アプリAiKen（アイケン）の運営者情報。Bluepiece Lab.／事業者名・お問い合わせ先のご案内です。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
    'media' => [
        'title' => 'メディア向けサービス紹介｜AiKen（アイケン）英検対策アプリ',
        'description' => '英検5級から1級まで対応した英検対策アプリAiKenのメディア向け紹介です。対応技能、AI採点・添削、プランの違い、Web・iOS・Androidの利用方法、レビュー依頼のご案内をまとめています。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
    'cancel' => [
        'title' => '退会・解約の手順｜AiKen（アイケン）',
        'description' => 'AiKen（アイケン）のプレミアムプラン解約・退会の手順。アプリ内の「サブスクリプションを管理」からの流れを案内します。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
    'parents' => [
        'title' => '保護者の方へ｜英検対策アプリAiKen（アイケン）',
        'description' => 'お子さまの英検対策、何を選ぶ？保護者向けに安心ポイントと続け方をまとめました。英検対策アプリAiKenはカード登録不要で、すぐ始められます。',
        'og_type' => 'website',
    ],
    'guide' => [
        'title' => 'はじめての使い方｜英検対策アプリAiKen（アイケン）',
        'description' => '英検対策アプリAiKenの始め方。会員登録から最初の10分の進め方、単語・文法・読解・リスニング・ライティングの使い方まで。カード登録不要で、今日から始められます。',
        'og_type' => 'website',
    ],
    'study' => [
        'title' => 'AiKenで英検合格の道｜学習の進め方｜英検対策アプリAiKen（アイケン）',
        'description' => '次の英検に向けたAiKenの学習の進め方。3か月前がベスト、2か月がギリギリ、1か月はお急ぎ。一次試験は単語を毎日10〜15分、リスニングとリーディングは20分、ライティングは1日1問で型をつくります。',
        'og_type' => 'website',
    ],
    'eiken' => [
        'title' => '英検対策ガイド｜日程・各級のレベル・試験内容・勉強法・おすすめ教材',
        'description' => '英検の日程・各級のレベル・試験内容・勉強法・おすすめ教材・過去問をまとめた英検対策コンテンツ。5級〜1級の対策記事とAiKenの級別ページへ導きます。',
        'og_type' => 'website',
    ],
    'school' => [
        'title' => '学校向け英検対策｜AiKen（アイケン）5級〜1級・先行導入校募集',
        'description' => '私立中学・高校向け。英検5級〜1級の単語・文法・4技能を、学校のスマートフォン・タブレット・PCで学べます。AIの添削と採点は、先生の指導を補完します。2027年度に向けた導入相談を受付中です。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
    'juku' => [
        'title' => '学習塾向け英検対策｜AiKen（アイケン）5級〜1級・塾での活用相談',
        'description' => '学習塾の英検対策に、AIを活用した学習アプリAiKen。英検5級〜1級・準2級プラスに対応し、単語・文法・リーディング・リスニング・ライティング・スピーキングをサポート。英検対策コースや家庭学習の教材としてご活用いただけます。',
        'og_type' => 'website',
        'omit_jsonld' => true,
    ],
];

/**
 * 級別ページ用データ（URLスラッグ => 表示名・説明）
 * 入り口: /1kyu/, /jun1kyu/, /2kyu/, /jun2kyu-plus/, /jun2kyu/, /3kyu/, /4kyu/, /5kyu/
 * ナビ表示順はこの配列順。
 */
$GRADES = [
    '1kyu' => [
        'name' => '英検1級',
        'name_short' => '1級',
        'description' => '英検1級対策アプリならAiKen。大学上級レベルの単語・リーディング・リスニング・ライティング・スピーキングを本試験形式で対策。10,000問超、AI採点・添削に対応。登録してすぐ始められます。',
    ],
    'jun1kyu' => [
        'name' => '英検準1級',
        'name_short' => '準1級',
        // 「英検準一級 アプリ」は順位9.8前後なのに CTR 0.9%（2026-11-28 集客レポート §10〜§11）。準一級の表記と「登録無料」を先頭近くに出す。
        // 比較記事 /blog/eiken-jun1kyu-app/ のタイトル（おすすめ7選）とは言い回しを分け、クリックを割らない。
        'title' => '英検準1級（準一級）対策アプリ｜単語・4技能・AI添削、登録無料｜AiKen',
        'description' => '英検準1級（準一級）の対策アプリAiKen。単語・リーディング・リスニング、要約と英作文のAI添削、面接まで本試験形式で対策できます。カード登録なしで始められ、単語テストは無料。10,000問超。',
    ],
    '2kyu' => [
        'name' => '英検2級',
        'name_short' => '2級',
        'title' => '英検2級対策アプリ｜要約・英作文のAI添削、単語・4技能、登録無料｜AiKen',
        'og_title' => '英検2級対策アプリ｜AiKen（アイケン）',
        'description' => '英検2級対策アプリならAiKen。高校卒業レベルの単語・リーディング・リスニング・ライティング・スピーキングを本試験形式で対策。文法は1テーマ5問で確認できます。10,000問超、AI採点・添削に対応。登録してすぐ始められます。',
    ],
    'jun2kyu-plus' => [
        'name' => '英検準2級プラス',
        'name_short' => '準2級プラス',
        'description' => '英検準2級プラス対策アプリならAiKen。高校上級レベルの単語・リーディング・リスニング・ライティング・スピーキングを本試験形式で対策。文法は1テーマ5問で確認できます。10,000問超、AI採点・添削に対応。登録してすぐ始められます。',
    ],
    'jun2kyu' => [
        'name' => '英検準2級',
        'name_short' => '準2級',
        // 「英検準二級アプリ」は CTR 12.5% だが順位13.9（2026-11-28 集客レポート §11）。準二級の表記を入れ、検索語との一致を強める。
        'title' => '英検準2級（準二級）対策アプリ｜単語・Eメール・面接をAIで、登録無料｜AiKen',
        'description' => '英検準2級（準二級）の対策アプリAiKen。単語・文法・リーディング・リスニング、EメールとライティングのAI添削、面接まで本試験形式で対策できます。単語と文法は無料、カード登録なしで始められます。',
    ],
    '3kyu' => [
        'name' => '英検3級',
        'name_short' => '3級',
        // 「英検3級 アプリ」は CTR 9% だが順位10.6（2026-11-28 集客レポート §11）。先頭の「英検3級対策アプリ」は残し、空いていた後半に内容を足す。
        'title' => '英検3級対策アプリ｜単語・Eメール・面接をAIで、登録無料｜AiKen',
        'description' => '英検3級の対策アプリAiKen。単語・文法・リーディング・リスニング、EメールとライティングのAI添削、面接まで本試験形式で対策できます。単語と文法は無料、カード登録なしで始められます。',
    ],
    '4kyu' => [
        'name' => '英検4級',
        'name_short' => '4級',
        'description' => '英検4級対策アプリならAiKen。中学中級レベルの単語・リーディング・リスニングを本試験形式で対策。文法は1テーマ5問で確認できます。10,000問超、AI採点・添削に対応。登録してすぐ始められます。',
    ],
    '5kyu' => [
        'name' => '英検5級',
        'name_short' => '5級',
        'description' => '英検5級対策アプリならAiKen。中学初級レベルの単語・リーディング・リスニングを本試験形式で対策。文法は1テーマ5問で確認できます。10,000問超、AI採点・添削に対応。登録してすぐ始められます。',
    ],
];

function get_page_meta(string $page = 'top'): array {
    global $PAGE_META;
    $meta = $PAGE_META[$page] ?? $PAGE_META['top'];
    return [
        'title' => $meta['title'] ?? SITE_NAME . ' | 英検対策アプリ',
        'description' => $meta['description'] ?? SITE_DESCRIPTION,
        'og_type' => $meta['og_type'] ?? 'website',
        'robots' => isset($meta['robots']) ? (string) $meta['robots'] : '',
        'omit_jsonld' => !empty($meta['omit_jsonld']),
    ];
}

function get_grade_meta(string $level): array {
    global $GRADES;
    $g = $GRADES[$level] ?? null;
    if (!$g) {
        return get_page_meta('top');
    }
    $title = $g['title'] ?? ($g['name'] . '対策アプリ｜' . SITE_NAME . '（' . SITE_READING . '）');
    $lead = in_array($level, OPEN_CAMPAIGN_META_SKIP_GRADES, true) ? '' : open_campaign_meta_lead();
    return [
        'title' => $title,
        'og_title' => $g['og_title'] ?? $title,
        'description' => $lead . $g['description'],
        'og_type' => 'website',
        'robots' => '',
        'omit_jsonld' => false,
    ];
}

/** ナビ・級一覧用。$GRADES の定義順を返す */
function grade_nav_items(): array {
    global $GRADES;
    $items = [];
    foreach ($GRADES as $slug => $g) {
        $items[] = [
            'slug' => $slug,
            'name' => $g['name'],
            'name_short' => $g['name_short'],
            'href' => '/' . $slug . '/',
        ];
    }
    return $items;
}

function get_grade(string $level): ?array {
    global $GRADES;
    return $GRADES[$level] ?? null;
}

function grade_url(string $level): string {
    return rtrim(SITE_URL, '/') . '/' . $level . '/';
}

function asset(string $path): string {
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}

/** 指定期間中か（日本時間・開始日と終了日を含む） */
function lp_logo_period_active(string $start, string $end, ?DateTimeImmutable $now = null): bool
{
    $tz = new DateTimeZone('Asia/Tokyo');
    $today = ($now ?? new DateTimeImmutable('now', $tz))->setTimezone($tz)->format('Y-m-d');
    return $today >= $start && $today <= $end;
}

/** クリスマスロゴ期間中か（日本時間・開始日と終了日を含む） */
function lp_xmas_logo_active(?DateTimeImmutable $now = null): bool
{
    return lp_logo_period_active(XMAS_LOGO_START, XMAS_LOGO_END, $now);
}

/** 正月ロゴ期間中か（日本時間・開始日と終了日を含む） */
function lp_newyear_logo_active(?DateTimeImmutable $now = null): bool
{
    return lp_logo_period_active(NEWYEAR_LOGO_START, NEWYEAR_LOGO_END, $now);
}

/** フッターで季節ロゴの色を残すか */
function lp_seasonal_logo_active(?DateTimeImmutable $now = null): bool
{
    return lp_newyear_logo_active($now) || lp_xmas_logo_active($now);
}

/** ヘッダー・フッター用ロゴ。期間中は正月版・クリスマス版、なければ通常ロゴ */
function lp_logo_path(): string
{
    $newyear = '/assets/images/logo-aiken-newyear.png';
    if (lp_newyear_logo_active() && is_file(__DIR__ . $newyear)) {
        return $newyear;
    }
    $xmas = '/assets/images/logo-aiken-xmas.png';
    if (lp_xmas_logo_active() && is_file(__DIR__ . $xmas)) {
        return $xmas;
    }
    return '/assets/images/logo-aiken.png';
}

/** 静的画像の更新日時を付け、Nginx / ブラウザの長期キャッシュを避ける */
function lp_versioned_asset(string $path): string
{
    $rel = ltrim((string) (parse_url($path, PHP_URL_PATH) ?: $path), '/');
    $full = __DIR__ . '/' . $rel;
    $ver = is_file($full) ? (int) filemtime($full) : 0;
    $webp = (string) preg_replace('/\.(png|jpe?g)$/i', '.webp', $full);
    if (is_file($webp)) {
        $ver = max($ver, (int) filemtime($webp));
    }
    if ($ver <= 0) {
        return $path;
    }
    $sep = strpos($path, '?') !== false ? '&' : '?';

    return $path . $sep . 'v=' . $ver;
}

/**
 * WebP があれば picture、なければ img。
 *
 * @param array{src: string, alt: string, width?: int, height?: int, class?: string, loading?: string, fetchpriority?: string, decoding?: string, webp?: string} $img
 */
function lp_picture(array $img): string
{
    $src = (string) ($img['src'] ?? '');
    $alt = (string) ($img['alt'] ?? '');
    $width = (int) ($img['width'] ?? 0);
    $height = (int) ($img['height'] ?? 0);
    $class = (string) ($img['class'] ?? '');
    $loading = (string) ($img['loading'] ?? 'lazy');
    $fetch = (string) ($img['fetchpriority'] ?? '');
    $decoding = (string) ($img['decoding'] ?? 'async');
    $webp = (string) ($img['webp'] ?? '');
    if ($webp === '') {
        $srcPath = (string) (parse_url($src, PHP_URL_PATH) ?: $src);
        $srcQuery = (string) (parse_url($src, PHP_URL_QUERY) ?: '');
        $webp = (string) preg_replace('/\.(png|jpe?g)$/i', '.webp', $srcPath);
        if ($srcQuery !== '') {
            $webp .= '?' . $srcQuery;
        }
    }

    $rel = ltrim((string) (parse_url($webp, PHP_URL_PATH) ?: $webp), '/');
    $hasWebp = $webp !== $src && is_file(__DIR__ . '/' . $rel);

    $attrs = 'src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '"'
        . ' alt="' . htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') . '"';
    if ($width > 0) {
        $attrs .= ' width="' . $width . '"';
    }
    if ($height > 0) {
        $attrs .= ' height="' . $height . '"';
    }
    if ($class !== '') {
        $attrs .= ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"';
    }
    if ($loading !== '') {
        $attrs .= ' loading="' . htmlspecialchars($loading, ENT_QUOTES, 'UTF-8') . '"';
    }
    if ($decoding !== '') {
        $attrs .= ' decoding="' . htmlspecialchars($decoding, ENT_QUOTES, 'UTF-8') . '"';
    }
    if ($fetch !== '') {
        $attrs .= ' fetchpriority="' . htmlspecialchars($fetch, ENT_QUOTES, 'UTF-8') . '"';
    }

    $imgTag = '<img ' . $attrs . '>';
    if (!$hasWebp) {
        return $imgTag;
    }

    return '<picture><source type="image/webp" srcset="' . htmlspecialchars($webp, ENT_QUOTES, 'UTF-8') . '">' . $imgTag . '</picture>';
}

/** 句点（。）の直後に改行を挿入（index用） */
function br_after_period(string $html): string {
    return str_replace('。', '。<br>', $html);
}

/** 表示中のページの級スラッグ（級別・技能別ページのみ。それ以外は空文字） */
function lp_current_grade(): string
{
    global $grade, $GRADES;
    return (is_string($grade ?? null) && isset($GRADES[$grade])) ? $grade : '';
}

/**
 * アプリへのリンクに流入元 ?pid= を付ける。
 * app.aiken.life 側（lib/signup-attribution.ts）が pid をクッキーに30日保持し、
 * 初回登録時に user_profiles.signup_param へ保存する（管理画面の「経由」列）。
 * pid の形式: lp_{ページ}_{級}_{位置}（例: lp_grade_2kyu_hero / lp_listening_3kyu_final / lp_top_hero）
 * 先頭の lp_ で、SNS など外部リンクの pid（instagram 等）と区別する。
 * LP に ?pid=instagram で着地した場合は、footer.php のスクリプトが先頭の lp を置き換え
 * instagram_grade_2kyu_hero のようにする（流入元は aiken.life のクッキーに30日保持）。
 * app 側の検証に合わせ、英数字・_・- のみ、64文字以内。
 * grade= は登録後の級の事前選択用（app 側が未対応のあいだは無視される）。
 */
function lp_app_link(string $url, string $position): string
{
    global $page;
    $level = lp_current_grade();
    $parts = array_filter(['lp', (string) ($page ?? ''), $level, $position], static fn ($v) => $v !== '');
    $pid = substr((string) preg_replace('/[^A-Za-z0-9_-]/', '', implode('_', $parts)), 0, 64);
    $query = ['pid' => $pid];
    if ($level !== '') {
        $query['grade'] = $level;
    }
    return $url . (strpos($url, '?') === false ? '?' : '&') . http_build_query($query);
}

/**
 * ストアへのリンクに付けるキャンペーン名。形式は lp_{ページ}_{級}_{位置}（例: lp_top_hero / lp_grade_3kyu / lp_speaking_2kyu_footer）。
 * App Store の ct は40文字まで。英数字・_・- のみ。
 */
function lp_store_campaign(string $position = ''): string
{
    global $page;
    $parts = array_filter(['lp', (string) ($page ?? ''), lp_current_grade(), $position], static fn ($v) => $v !== '');
    return substr((string) preg_replace('/[^A-Za-z0-9_-]/', '', implode('_', $parts)), 0, 40);
}

/**
 * App Store へのリンク（キャンペーン計測つき）。
 * App Store Connect の「キャンペーン」に、ct ごとのインプレッション・ダウンロードが出る。
 */
function lp_app_store_url(string $position = ''): string
{
    $url = defined('APP_STORE_URL') ? (string) APP_STORE_URL : '';
    $pt = defined('APP_STORE_PROVIDER_TOKEN') ? (string) APP_STORE_PROVIDER_TOKEN : '';
    if ($url === '' || $pt === '') {
        return $url;
    }
    $query = http_build_query(['pt' => $pt, 'ct' => lp_store_campaign($position), 'mt' => '8']);
    return $url . (strpos($url, '?') === false ? '?' : '&') . $query;
}

/**
 * Google Play へのリンク（キャンペーン計測つき）。
 * referrer の UTM が Play Console の「ユーザー獲得」のキャンペーン別に出る。
 */
function lp_play_store_url(string $position = ''): string
{
    $url = defined('PLAY_STORE_URL') ? (string) PLAY_STORE_URL : '';
    if ($url === '') {
        return $url;
    }
    $referrer = http_build_query([
        'utm_source' => 'aiken.life',
        'utm_medium' => 'lp',
        'utm_campaign' => lp_store_campaign($position),
    ]);
    return $url . (strpos($url, '?') === false ? '?' : '&') . 'referrer=' . rawurlencode($referrer);
}

/** 会員登録URL（流入元つき） */
function lp_signup_url(string $position): string
{
    return lp_app_link(rtrim(APP_URL, '/') . '/signup', $position);
}

/** 学習開始ボタンの中身（ラベルと右向きの山）。級のページでは「無料で〇級の対策を始める」 */
function lp_start_cta_inner(string $icon_class = 'h-5 w-5'): string
{
    global $GRADES;
    $level = lp_current_grade();
    if ($level === '') {
        return '<span>学習を開始する</span>' . lp_icon('chevron-right', $icon_class . ' shrink-0');
    }
    // 狭い画面で折り返すときは「〜の／対策を始める」の位置だけで改行させる
    $name = htmlspecialchars($GRADES[$level]['name_short'], ENT_QUOTES, 'UTF-8');
    return '<span class="text-center"><span class="inline-block">無料で' . $name . 'の</span><span class="inline-block">対策を始める</span></span>'
        . lp_icon('chevron-right', $icon_class . ' shrink-0');
}

function format_yen(int $amount): string {
    return number_format($amount) . '円';
}

/** 料金・ロゴなど、日付で切り替える表示の基準時刻（日本時間） */
function lp_tokyo_now(?DateTimeImmutable $now = null): DateTimeImmutable
{
    $tz = new DateTimeZone('Asia/Tokyo');
    return ($now ?? new DateTimeImmutable('now', $tz))->setTimezone($tz);
}

/** OPEN記念価格の終了日（日本時間） */
function open_campaign_end_day(): DateTimeImmutable
{
    return new DateTimeImmutable(OPEN_CAMPAIGN_END . ' 00:00:00', new DateTimeZone('Asia/Tokyo'));
}

/** @param bool $with_tax 末尾に（税込）を付ける */
function monthly_price_campaign_label(bool $with_tax = true): string {
    $label = '月額' . format_yen(MONTHLY_PRICE);
    return $with_tax ? $label . '（税込）' : $label;
}

/** @param bool $with_tax 末尾に（税込）を付ける */
function monthly_price_regular_label(bool $with_tax = true): string {
    $label = '月額' . format_yen(MONTHLY_PRICE_REGULAR);
    return $with_tax ? $label . '（税込）' : $label;
}

/** いま新規に案内する月額（税込・円）。記念価格の期間中は980、終了後は1480 */
function monthly_price_current(?DateTimeImmutable $now = null): int
{
    return open_campaign_active($now) ? MONTHLY_PRICE : MONTHLY_PRICE_REGULAR;
}

/** いま新規に案内する月額の表示。キャンペーン中は記念価格、終了後は定価 */
function monthly_price_label(bool $with_tax = true, ?DateTimeImmutable $now = null): string {
    $label = '月額' . format_yen(monthly_price_current($now));
    return $with_tax ? $label . '（税込）' : $label;
}

function open_campaign_active(?DateTimeImmutable $now = null): bool {
    return lp_tokyo_now($now)->format('Y-m-d') <= OPEN_CAMPAIGN_END;
}

/**
 * OPEN記念価格のうちに申し込んだ人は、解約しない限りその価格のまま続く。
 * 例: 2026年12月31日までに申し込むと、解約しない限りずっと月額980円のまま
 */
function open_campaign_keep_note(): string {
    return open_campaign_end_label() . 'までに申し込むと、解約しない限りずっと' . monthly_price_campaign_label(false) . 'のまま';
}

/** 今月中に入ると、解約するまで記念価格が続く、という一文 */
function open_campaign_pitch(): string {
    return open_campaign_end_label() . 'までにプレミアムに入ると、解約するまで' . monthly_price_campaign_label(false) . '。1月からの新規は' . monthly_price_regular_label(false) . 'です。';
}

/** 記念価格の終了後。期限内に入った人は980円のまま、という一文 */
function open_campaign_grandfather_note(): string {
    return open_campaign_end_label() . 'までにプレミアムに入り、解約していない場合は、' . monthly_price_campaign_label(false) . 'のままです。';
}

/**
 * 検索の説明文（meta description）の先頭に付ける一文。記念価格の期間中だけ返し、終わると空。
 * 説明文の後ろは検索結果で切れやすいので、先頭に短く置く。
 * 例: プレミアムは12/31までの入会で、解約するまで月額980円。
 */
function open_campaign_meta_lead(): string {
    if (!open_campaign_active()) {
        return '';
    }
    return 'プレミアムは' . open_campaign_end_day()->format('n/j') . 'までの入会で、解約するまで' . monthly_price_campaign_label(false) . '。';
}

/**
 * 11/28 にタイトルを変えて効果測定中の級LP。説明文も変えると CTR の比較が崩れるので、記念価格の一文を付けない。
 * 測定の判断（2026-12-20前後）が済んだら外してよい。
 */
const OPEN_CAMPAIGN_META_SKIP_GRADES = ['jun1kyu', 'jun2kyu', '3kyu'];

/** いま案内している月額を30日で割った、1日あたりの目安 */
function monthly_price_per_day_label(): string {
    $per = (int) round(monthly_price_current() / 30);
    return '1日あたり約' . $per . '円';
}

/** 例: 2026年12月31日 */
function open_campaign_end_label(): string {
    return open_campaign_end_day()->format('Y年n月j日');
}
