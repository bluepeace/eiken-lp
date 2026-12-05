<?php
/**
 * app.aiken.life の公開API（認証なし）を読む共通処理
 * 使っているもの: question-counts.php（問題数）／exam-schedule.php（英検の日程）
 */

/** GET して本文を返す。HTTP 200 以外・通信失敗は null。タイムアウト3秒 */
function aiken_api_fetch(string $url): ?string
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 3,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return (is_string($body) && $code === 200) ? $body : null;
    }
    if (filter_var(ini_get('allow_url_fopen'), FILTER_VALIDATE_BOOLEAN)) {
        $ctx = stream_context_create(['http' => ['timeout' => 3, 'header' => "Accept: application/json\r\n"]]);
        $body = @file_get_contents($url, false, $ctx);
        return is_string($body) ? $body : null;
    }
    return null;
}

/**
 * キャッシュ付きで JSON を取る。
 * - $isFresh(int $mtime): bool が true ならキャッシュをそのまま使う
 * - 取りに行って失敗したら前回の値を使い、1時間は取りに行かない
 * - $valid(array $data): bool を満たすものだけ保存する
 * @return array<string, mixed>|null 一度も取れていなければ null
 */
function aiken_api_cached(string $url, string $name, callable $isFresh, callable $valid): ?array
{
    $dir = __DIR__ . '/../cache';
    $cacheFile = $dir . '/' . $name . '.json';
    $failFile = $dir . '/' . $name . '.fail';

    $cached = null;
    if (is_file($cacheFile)) {
        $data = json_decode((string) @file_get_contents($cacheFile), true);
        if (is_array($data) && $valid($data)) {
            $cached = $data;
            if ($isFresh((int) filemtime($cacheFile))) {
                return $cached;
            }
        }
    }
    if (is_file($failFile) && time() - (int) filemtime($failFile) < 3600) {
        return $cached;
    }

    $json = aiken_api_fetch($url);
    $data = is_string($json) ? json_decode($json, true) : null;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    if (is_array($data) && $valid($data)) {
        @file_put_contents($cacheFile, $json, LOCK_EX);
        @unlink($failFile);
        return $data;
    }
    @touch($failFile);
    return $cached;
}
