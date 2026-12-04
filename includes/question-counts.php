<?php
/**
 * アプリの問題数（app.aiken.life の公開API）
 *
 * API: GET https://app.aiken.life/api/public/question-counts
 *   元データは app 側で毎日 0:00（日本時間）に集計。CDN キャッシュ1時間。
 *   返す形: updated_at / totals{all,words,questions} / skills[{key,label,unit,count}] /
 *           levels[{level:"1級", totals{...}, skills{vocabulary,...}}]
 *
 * サーバー側で取得し cache/question_counts.json に1日保存する。
 * 取れなかったときは前回の値を使い、1時間は取りに行かない（API が止まっても LP は壊れない）。
 * 一度も取れていなければ null。呼び出し側は null のとき従来の固定文言を出すこと。
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}

const QUESTION_COUNTS_URL = 'https://app.aiken.life/api/public/question-counts';
const QUESTION_COUNTS_TTL = 86400;
const QUESTION_COUNTS_RETRY = 3600;

/** @return array<string, mixed>|null */
function aiken_question_counts(): ?array
{
    static $memo = false;
    if ($memo !== false) {
        return $memo;
    }

    $cacheFile = __DIR__ . '/../cache/question_counts.json';
    $failFile = __DIR__ . '/../cache/question_counts.fail';
    $cached = null;
    if (is_file($cacheFile)) {
        $data = json_decode((string) @file_get_contents($cacheFile), true);
        if (question_counts_valid($data)) {
            $cached = $data;
            if (time() - (int) filemtime($cacheFile) < QUESTION_COUNTS_TTL) {
                return $memo = $cached;
            }
        }
    }

    // 直近1時間以内に失敗していれば取りに行かない（キャッシュが無い環境で毎回待たないため）
    if (is_file($failFile) && time() - (int) filemtime($failFile) < QUESTION_COUNTS_RETRY) {
        return $memo = $cached;
    }

    $json = question_counts_fetch(QUESTION_COUNTS_URL);
    $data = is_string($json) ? json_decode($json, true) : null;
    if (question_counts_valid($data)) {
        if (!is_dir(dirname($cacheFile))) {
            @mkdir(dirname($cacheFile), 0755, true);
        }
        @file_put_contents($cacheFile, $json, LOCK_EX);
        @unlink($failFile);
        return $memo = $data;
    }

    if (!is_dir(dirname($failFile))) {
        @mkdir(dirname($failFile), 0755, true);
    }
    @touch($failFile);
    return $memo = $cached;
}

/** @param mixed $data */
function question_counts_valid($data): bool
{
    return is_array($data)
        && is_array($data['totals'] ?? null)
        && is_array($data['skills'] ?? null)
        && is_array($data['levels'] ?? null);
}

function question_counts_fetch(string $url): ?string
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
 * 級ごとの数。$levelName は「2級」「準2級プラス」など（$GRADES の name_short）。
 * @return array{totals: array<string, int>, skills: array<string, int>}|null
 */
function aiken_question_counts_for_level(string $levelName): ?array
{
    $qc = aiken_question_counts();
    foreach ((array) ($qc['levels'] ?? []) as $lv) {
        if (($lv['level'] ?? '') === $levelName) {
            return $lv;
        }
    }
    return null;
}
