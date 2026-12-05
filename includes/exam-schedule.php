<?php
/**
 * 英検の試験日程と「本番まであと◯日」
 *
 * 日程が過ぎると、自動で次の試験に切り替わる（日本時間で判定）。
 * 日程は app.aiken.life の公開API から取る（lp_exam_dates_api()）。新しい年度は app の管理画面で足せばよく、LP の修正は要らない。
 * 登録済みの最後の試験が過ぎると、カウントダウンは表示されなくなる。
 *
 * 出典: 日本英語検定協会の公表日程「試験日程（個人でお申し込みの方）」
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}

/**
 * @return array<int, array{
 *   name: string, short: string, kind: string, dates: string[], date_labels?: string[],
 *   grades: string[], apply_until?: string
 * }>
 * dates: 本会場の試験日（Y-m-d）。複数ある場合は早い順（二次の A日程・B日程など）。
 * kind: first（一次）/ second（二次）。
 * grades: 対象の級スラッグ。二次試験は 4級・5級にない。
 * apply_until: 個人申込の締切（Y-m-d）。この日までは締切も表示する。
 * apply_from: 個人申込の受付開始日（Y-m-d）。この日より前は「申込期間 ◯〜◯」と出す。
 * round: 「第3回」など。締切が近いときの一文に使う（無ければ name を使う）。
 */
function lp_exam_events(): array
{
    static $events = null;
    if ($events === null) {
        $events = lp_exam_events_from_api(lp_exam_dates_api()) ?? lp_exam_events_fallback();
    }
    return $events;
}

const LP_EXAM_GRADES_ALL = ['1kyu', 'jun1kyu', '2kyu', 'jun2kyu-plus', 'jun2kyu', '3kyu', '4kyu', '5kyu'];
/** 二次試験（面接）のある級。4級・5級にはない */
const LP_EXAM_GRADES_INTERVIEW = ['1kyu', 'jun1kyu', '2kyu', 'jun2kyu-plus', 'jun2kyu', '3kyu'];

/**
 * app.aiken.life の英検日程（管理画面 /admin/settings の「英検の日程」で編集）
 * GET https://app.aiken.life/api/public/exam-dates
 *   exams[{label, exam_year, round, primary_date, secondary_date,
 *          application{start_date, end_date, end_date_convenience}}]（一次試験日の早い順、過去回も含む）
 *   primary_date は一次（本会場）、secondary_date は二次（本会場A日程）、secondary_date_b は二次（本会場B日程。無い回もある）、
 *   end_date はネット申込クレカ払いの締切。
 * 取りに行くのは月が変わったとき1回（cache/exam_dates.json）。すぐ取り直すならそのファイルを消す。
 * 失敗したら前回の値、一度も取れていなければ null（lp_exam_events_fallback() を使う）。
 * @return array<string, mixed>|null
 */
function lp_exam_dates_api(): ?array
{
    require_once __DIR__ . '/app-api.php';
    return aiken_api_cached(
        'https://app.aiken.life/api/public/exam-dates',
        'exam_dates',
        static fn (int $mtime): bool => lp_exam_ym($mtime) === lp_exam_ym(time()),
        static fn (array $d): bool => is_array($d['exams'] ?? null) && $d['exams'] !== []
    );
}

function lp_exam_ym(int $ts): string
{
    return (new DateTimeImmutable('@' . $ts))->setTimezone(new DateTimeZone('Asia/Tokyo'))->format('Ym');
}

/**
 * API の exams を、一次・二次の順の events に直す。使える回が無ければ null。
 * @param array<string, mixed>|null $data
 */
function lp_exam_events_from_api(?array $data): ?array
{
    $ymd = '/^\d{4}-\d{2}-\d{2}$/';
    $events = [];
    foreach ((array) ($data['exams'] ?? []) as $e) {
        $primary = (string) ($e['primary_date'] ?? '');
        if (!preg_match($ymd, $primary)) {
            continue;
        }
        $round = isset($e['round']) ? '第' . (int) $e['round'] . '回' : '';
        $name = isset($e['exam_year'], $e['round'])
            ? (int) $e['exam_year'] . '年度 ' . $round
            : (string) ($e['label'] ?? '');
        $first = [
            'name' => $name . ' 一次試験',
            'round' => $round !== '' ? $round : $name,
            'short' => '一次試験',
            'kind' => 'first',
            'dates' => [$primary],
            'grades' => LP_EXAM_GRADES_ALL,
        ];
        $apply = (string) ($e['application']['end_date'] ?? '');
        if (preg_match($ymd, $apply)) {
            $first['apply_until'] = $apply;
            $from = (string) ($e['application']['start_date'] ?? '');
            if (preg_match($ymd, $from)) {
                $first['apply_from'] = $from;
            }
        }
        $events[] = $first;

        $secondary = (string) ($e['secondary_date'] ?? '');
        if (preg_match($ymd, $secondary)) {
            $dates = [$secondary];
            $labels = ['A日程'];
            // B日程（secondary_date_b）は API にあれば並べる。無い回は A日程だけ
            $secondaryB = (string) ($e['secondary_date_b'] ?? '');
            if (preg_match($ymd, $secondaryB) && $secondaryB > $secondary) {
                $dates[] = $secondaryB;
                $labels[] = 'B日程';
            }
            $events[] = [
                'name' => $name . ' 二次試験',
                'round' => $round !== '' ? $round : $name,
                'short' => '二次試験',
                'kind' => 'second',
                'dates' => $dates,
                'date_labels' => $labels,
                'grades' => LP_EXAM_GRADES_INTERVIEW,
            ];
        }
    }
    return $events !== [] ? $events : null;
}

/** API が一度も取れていないときの日程（手で更新しなくてよい。API が正） */
function lp_exam_events_fallback(): array
{
    $all = LP_EXAM_GRADES_ALL;
    $interview = LP_EXAM_GRADES_INTERVIEW;

    return [
        [
            'name' => '2026年度 第3回 一次試験',
            'round' => '第3回',
            'short' => '一次試験',
            'kind' => 'first',
            'dates' => ['2027-01-24'],
            'grades' => $all,
            'apply_until' => '2026-12-14',
        ],
        [
            'name' => '2026年度 第3回 二次試験',
            'round' => '第3回',
            'short' => '二次試験',
            'kind' => 'second',
            'dates' => ['2027-02-28', '2027-03-07'],
            'date_labels' => ['A日程', 'B日程'],
            'grades' => $interview,
        ],
        // API が使えないときだけの予備。新しい日程は app の管理画面で足す
    ];
}

function lp_exam_today(): DateTimeImmutable
{
    return new DateTimeImmutable('today', new DateTimeZone('Asia/Tokyo'));
}

function lp_exam_day(string $ymd): DateTimeImmutable
{
    return new DateTimeImmutable($ymd, new DateTimeZone('Asia/Tokyo'));
}

/** 2027-01-24 → 1月24日（日）。年が今年と違えば年も付ける */
function lp_exam_date_label(string $ymd, bool $with_year = false): string
{
    $d = lp_exam_day($ymd);
    $w = ['日', '月', '火', '水', '木', '金', '土'][(int) $d->format('w')];
    return ($with_year ? $d->format('Y') . '年' : '') . $d->format('n月j日') . '（' . $w . '）';
}

/**
 * 次の試験（今日以降に試験日が残っている最初のもの）
 * @param string $grade 級スラッグ。空なら全級共通で判定（トップなど）
 * @param DateTimeImmutable|null $today 確認用。省略時は日本時間の今日
 * @param string $kind first / second で絞る。空ならどちらでも
 * @return array{event: array, date: string, days: int, apply_until: string, apply_from: string}|null
 *   apply_from は受付開始前のときだけ入る（受付中・不明なら空）
 */
function lp_next_exam(string $grade = '', ?DateTimeImmutable $today = null, string $kind = ''): ?array
{
    $today = $today ?? lp_exam_today();
    foreach (lp_exam_events() as $event) {
        if ($grade !== '' && !in_array($grade, $event['grades'], true)) {
            continue;
        }
        if ($kind !== '' && ($event['kind'] ?? '') !== $kind) {
            continue;
        }
        foreach ($event['dates'] as $ymd) {
            $day = lp_exam_day($ymd);
            if ($day < $today) {
                continue;
            }
            $apply = (string) ($event['apply_until'] ?? '');
            $from = (string) ($event['apply_from'] ?? '');
            $applyOpen = $apply !== '' && lp_exam_day($apply) >= $today;
            return [
                'event' => $event,
                'date' => $ymd,
                'days' => (int) $today->diff($day)->days,
                'apply_until' => $applyOpen ? $apply : '',
                'apply_from' => ($applyOpen && $from !== '' && lp_exam_day($from) > $today) ? $from : '',
            ];
        }
    }
    return null;
}

/** 申込締切の何日前から、締切を目立たせるか */
const LP_EXAM_APPLY_URGENT_DAYS = 21;

/**
 * 締切が近いときの一文の材料。締切が無い・過ぎた・まだ先なら null。
 * @param array{event: array, apply_until: string} $next lp_next_exam() の戻り値
 * @return array{round: string, label: string, days: int}|null
 */
function lp_exam_apply_urgency(array $next, ?DateTimeImmutable $today = null): ?array
{
    $apply = (string) ($next['apply_until'] ?? '');
    if ($apply === '' || (string) ($next['apply_from'] ?? '') !== '') {
        return null;
    }
    $today = $today ?? lp_exam_today();
    $days = (int) $today->diff(lp_exam_day($apply))->days;
    if (lp_exam_day($apply) < $today || $days > LP_EXAM_APPLY_URGENT_DAYS) {
        return null;
    }
    $event = $next['event'];
    return [
        'round' => (string) ($event['round'] ?? $event['name']),
        'label' => lp_exam_date_label($apply),
        'days' => $days,
    ];
}

/** 一次試験まで2週間以上あるときの「約◯週間」。それ以外は null */
function lp_exam_weeks_left(array $next): ?int
{
    if (($next['event']['kind'] ?? '') !== 'first' || (int) $next['days'] < 14) {
        return null;
    }
    return intdiv((int) $next['days'], 7);
}

/** 申込の表示。受付前は「申込期間 3月19日（金）〜5月6日（木）」、受付中は「申込締切 5月6日（木）」。締切が無ければ空 */
function lp_exam_apply_text(array $next): string
{
    $apply = (string) ($next['apply_until'] ?? '');
    if ($apply === '') {
        return '';
    }
    $from = (string) ($next['apply_from'] ?? '');
    return $from !== ''
        ? '申込期間 ' . lp_exam_date_label($from) . '〜' . lp_exam_date_label($apply)
        : '申込締切 ' . lp_exam_date_label($apply);
}

/** 試験日の表示（二次は「A日程 2月28日（日）／B日程 3月7日（日）」） */
function lp_exam_dates_text(array $event): string
{
    $parts = [];
    foreach ($event['dates'] as $i => $ymd) {
        $label = (string) ($event['date_labels'][$i] ?? '');
        $parts[] = ($label !== '' ? $label . ' ' : '') . lp_exam_date_label($ymd);
    }
    return implode('／', $parts);
}
