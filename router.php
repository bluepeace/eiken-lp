<?php
/**
 * PHP 組み込みサーバー用ルーター
 * 使い方: php -S localhost:8000 router.php
 *
 * .htaccess の Rewrite に相当（級別 URL など）
 */
declare(strict_types=1);

$aiken_request_host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$aiken_request_host = preg_replace('/:\d+$/', '', $aiken_request_host) ?? $aiken_request_host;
if ($aiken_request_host === 'www.aiken.life') {
    $aiken_request_uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    if ($aiken_request_uri === '' || $aiken_request_uri[0] !== '/') {
        $aiken_request_uri = '/' . ltrim($aiken_request_uri, '/');
    }
    header('Location: https://aiken.life' . $aiken_request_uri, true, 301);
    exit;
}

$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$path = __DIR__ . $uri;

if ($uri !== '/' && $uri !== '' && is_file($path)) {
    return false;
}

if (preg_match('#^/sitemap\.xml$#', $uri)) {
    require __DIR__ . '/sitemap.php';
    return true;
}

if (preg_match('#^/llms\.txt$#', $uri)) {
    require __DIR__ . '/llms.php';
    return true;
}

if (preg_match('#^/(1kyu|jun1kyu|2kyu|jun2kyu-plus|jun2kyu|3kyu)/speaking/?$#', $uri, $m)) {
    $_GET['level'] = $m[1];
    require __DIR__ . '/speaking.php';
    return true;
}

if (preg_match('#^/(1kyu|jun1kyu|2kyu|jun2kyu-plus|jun2kyu|3kyu)/writing/?$#', $uri, $m)) {
    $_GET['level'] = $m[1];
    require __DIR__ . '/writing.php';
    return true;
}

if (preg_match('#^/(1kyu|jun1kyu|2kyu|jun2kyu-plus|jun2kyu|3kyu|4kyu|5kyu)/vocabulary/?$#', $uri, $m)) {
    $_GET['level'] = $m[1];
    require __DIR__ . '/vocabulary.php';
    return true;
}

if (preg_match('#^/(2kyu|jun2kyu-plus|jun2kyu|3kyu|4kyu|5kyu)/grammar/?$#', $uri, $m)) {
    $_GET['level'] = $m[1];
    require __DIR__ . '/grammar.php';
    return true;
}

if (preg_match('#^/(1kyu|jun1kyu|2kyu|jun2kyu-plus|jun2kyu|3kyu|4kyu|5kyu)/listening/?$#', $uri, $m)) {
    $_GET['level'] = $m[1];
    require __DIR__ . '/listening.php';
    return true;
}

if (preg_match('#^/(1kyu|jun1kyu|2kyu|jun2kyu-plus|jun2kyu|3kyu|4kyu|5kyu)/reading/?$#', $uri, $m)) {
    $_GET['level'] = $m[1];
    require __DIR__ . '/reading.php';
    return true;
}

if (preg_match('#^/(1kyu|jun1kyu|2kyu|jun2kyu-plus|jun2kyu|3kyu|4kyu|5kyu)/?$#', $uri, $m)) {
    $_GET['level'] = $m[1];
    require __DIR__ . '/grade.php';
    return true;
}

if (preg_match('#^/about/?$#', $uri)) {
    require __DIR__ . '/about.php';
    return true;
}

if (preg_match('#^/faq/?$#', $uri)) {
    require __DIR__ . '/faq.php';
    return true;
}

if (preg_match('#^/plan/?$#', $uri)) {
    require __DIR__ . '/plan.php';
    return true;
}

if (preg_match('#^/tokushoho/?$#', $uri)) {
    require __DIR__ . '/tokushoho.php';
    return true;
}

if (preg_match('#^/terms/?$#', $uri)) {
    require __DIR__ . '/terms.php';
    return true;
}

if (preg_match('#^/privacy/?$#', $uri)) {
    require __DIR__ . '/privacy.php';
    return true;
}

if (preg_match('#^/contact/?$#', $uri)) {
    require __DIR__ . '/contact.php';
    return true;
}

if (preg_match('#^/external-transmission/?$#', $uri)) {
    require __DIR__ . '/external-transmission.php';
    return true;
}

if (preg_match('#^/company/?$#', $uri)) {
    require __DIR__ . '/company.php';
    return true;
}

if (preg_match('#^/media/?$#', $uri)) {
    require __DIR__ . '/media.php';
    return true;
}

if (preg_match('#^/cancel/?$#', $uri)) {
    require __DIR__ . '/cancel.php';
    return true;
}

if (preg_match('#^/parents/?$#', $uri)) {
    require __DIR__ . '/parents.php';
    return true;
}

if (preg_match('#^/guide/?$#', $uri)) {
    require __DIR__ . '/guide.php';
    return true;
}

if (preg_match('#^/study/?$#', $uri)) {
    require __DIR__ . '/study.php';
    return true;
}

if (preg_match('#^/eiken/?$#', $uri)) {
    require __DIR__ . '/eiken.php';
    return true;
}

if (preg_match('#^/school/?$#', $uri)) {
    require __DIR__ . '/school.php';
    return true;
}

if (preg_match('#^/juku/?$#', $uri)) {
    require __DIR__ . '/juku.php';
    return true;
}

if (preg_match('#^/embed/exam-countdown/?$#', $uri)) {
    require __DIR__ . '/embed-exam-countdown.php';
    return true;
}

if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return true;
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo '404 Not Found';
