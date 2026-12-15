<?php
/**
 * 料金表の行。級ページでは、その級にない技能を出さない。
 * 級の指定が無いページ（トップ、料金、メディア）は全技能。
 * 文法は5級〜2級のみ。ライティングとスピーキングは3級以上。
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}

const PLAN_FREE_DAILY_SETS = '1日1セット';
const PLAN_FREE_DAILY_CORRECTIONS = '1日1回';

/**
 * @return list<string>
 */
function plan_grade_skills(string $grade): array
{
    $byGrade = [
        '1kyu' => ['word', 'reading', 'listening', 'writing', 'speaking'],
        'jun1kyu' => ['word', 'reading', 'listening', 'writing', 'speaking'],
        '2kyu' => ['word', 'grammar', 'reading', 'listening', 'writing', 'speaking'],
        'jun2kyu-plus' => ['word', 'grammar', 'reading', 'listening', 'writing', 'speaking'],
        'jun2kyu' => ['word', 'grammar', 'reading', 'listening', 'writing', 'speaking'],
        '3kyu' => ['word', 'grammar', 'reading', 'listening', 'writing', 'speaking'],
        '4kyu' => ['word', 'grammar', 'reading', 'listening'],
        '5kyu' => ['word', 'grammar', 'reading', 'listening'],
    ];
    if ($grade === '' || !isset($byGrade[$grade])) {
        return ['word', 'grammar', 'reading', 'listening', 'writing', 'speaking'];
    }
    return $byGrade[$grade];
}

/**
 * @return list<array{label: string, free: string, premium: string, same: bool}>
 */
function plan_compare_rows(string $grade): array
{
    $skills = plan_grade_skills($grade);
    $rows = [];
    $add = static function (string $label, string $free, string $premium) use (&$rows): void {
        $rows[] = [
            'label' => $label,
            'free' => $free,
            'premium' => $premium,
            'same' => $free === $premium,
        ];
    };
    if (in_array('word', $skills, true)) {
        $add('単語', '使い放題', '使い放題');
    }
    if (in_array('grammar', $skills, true)) {
        $add($grade === '' ? '文法（5級〜2級）' : '文法', '使い放題', '使い放題');
    }
    if (in_array('reading', $skills, true)) {
        $add('リーディング', PLAN_FREE_DAILY_SETS, '使い放題');
    }
    if (in_array('listening', $skills, true)) {
        $add('リスニング', PLAN_FREE_DAILY_SETS, '使い放題');
    }
    if (in_array('speaking', $skills, true)) {
        $add('スピーキング', PLAN_FREE_DAILY_SETS, '使い放題');
    }
    if (in_array('writing', $skills, true)) {
        $add('ライティング', PLAN_FREE_DAILY_CORRECTIONS . 'まで添削', '回数を気にせず添削');
    }
    return $rows;
}

/**
 * @return list<array{title: string, text: string}>
 */
function plan_benefit_cards(string $grade): array
{
    $skills = plan_grade_skills($grade);
    $cards = [];
    if (in_array('speaking', $skills, true)) {
        $cards[] = [
            'title' => '面接を、本番まで繰り返す',
            'text' => 'AI採点で、くり返し練習できます。',
        ];
    }
    if (in_array('writing', $skills, true)) {
        $cards[] = [
            'title' => '添削して、書き直す',
            'text' => 'AI添削を、回数を気にせず受けられます。',
        ];
    }
    if (in_array('reading', $skills, true) || in_array('listening', $skills, true)) {
        $cards[] = [
            'title' => '試験前に、まとめて解く',
            'text' => 'リーディングもリスニングも、好きなだけ進められます。',
        ];
    }
    return $cards;
}

function plan_free_column_note(): string
{
    $day = (int) FREE_TRIAL_DAYS + 1;
    return '無料の列は、登録から' . $day . '日目以降です。それまでは、回数が止まる技能も回数の制限がありません。';
}
