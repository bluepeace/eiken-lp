<?php
/**
 * 級別 Instagram（単語テスト）のアカウント。
 * アカウントがある級だけ返す。
 */

/**
 * @return array<string, array{grade: string, grade_label: string, buddy: string, buddy_name: string, handle: string, url: string}>
 */
function instagram_accounts(): array
{
    return [
        'jun2kyu' => [
            'grade' => 'jun2kyu',
            'grade_label' => '準2級',
            'buddy' => 'mame',
            'buddy_name' => 'マメ',
            'handle' => 'aiken.mame',
            'url' => 'https://www.instagram.com/aiken.mame/',
        ],
        'jun2kyu-plus' => [
            'grade' => 'jun2kyu-plus',
            'grade_label' => '準2級プラス',
            'buddy' => 'choco',
            'buddy_name' => 'チョコ',
            'handle' => 'aiken.choco',
            'url' => 'https://www.instagram.com/aiken.choco/',
        ],
        '2kyu' => [
            'grade' => '2kyu',
            'grade_label' => '2級',
            'buddy' => 'koro',
            'buddy_name' => 'コロ',
            'handle' => 'aiken.koro',
            'url' => 'https://www.instagram.com/aiken.koro/',
        ],
    ];
}

/**
 * @return array{grade: string, grade_label: string, buddy: string, buddy_name: string, handle: string, url: string}|null
 */
function instagram_account_for_grade(string $grade): ?array
{
    $accounts = instagram_accounts();
    return $accounts[$grade] ?? null;
}
