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
 * 一度も取れていなければ null。呼び出し側は null のとき問題数を出さないこと。
 */
require_once __DIR__ . '/app-api.php';

/** @return array<string, mixed>|null */
function aiken_question_counts(): ?array
{
    static $memo = false;
    if ($memo === false) {
        $memo = aiken_api_cached(
            'https://app.aiken.life/api/public/question-counts',
            'question_counts',
            static fn (int $mtime): bool => time() - $mtime < 86400,
            static fn (array $d): bool => is_array($d['totals'] ?? null)
                && is_array($d['skills'] ?? null)
                && is_array($d['levels'] ?? null)
        );
    }
    return $memo;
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
