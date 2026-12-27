<?php
/**
 * ブログ記事向けの「一次試験まであと◯日」埋め込み。
 * 日程は LP と同じ exam-schedule.php（日程API）。本文に試験日を焼き込まない。
 * 検索には出さない。
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/exam-schedule.php';

header('Content-Type: text/html; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: public, max-age=300');

$lp_exam = lp_next_exam('', null, 'first');
$weeks = $lp_exam !== null ? lp_exam_weeks_left($lp_exam) : null;
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>一次試験までの日数</title>
  <style>
    html, body { margin: 0; padding: 0; background: transparent; }
    body { font-family: "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Noto Sans JP", Meiryo, sans-serif; }
    .box {
      box-sizing: border-box;
      border: 1px solid rgba(251, 191, 36, 0.7);
      background: rgba(255, 251, 235, 0.95);
      border-radius: 12px;
      padding: 12px 16px;
      color: #1e293b;
      font-size: 14px;
      line-height: 1.6;
    }
    .days { font-size: 1.5rem; font-weight: 700; color: #d97706; margin: 0 2px; }
    .meta { margin: 2px 0 0; font-size: 12px; color: #475569; }
    p { margin: 0; }
  </style>
</head>
<body>
  <div class="box">
    <?php if ($lp_exam === null): ?>
    <p>次の一次試験の日程は、級の対策ページで確認できます。</p>
    <?php elseif ((int) $lp_exam['days'] === 0): ?>
    <p><strong>今日は<?php echo htmlspecialchars($lp_exam['event']['short']); ?>です</strong></p>
    <p class="meta"><?php echo htmlspecialchars($lp_exam['event']['name'] . '　' . lp_exam_dates_text($lp_exam['event'])); ?></p>
    <?php else: ?>
    <p><strong><?php echo htmlspecialchars($lp_exam['event']['short']); ?>まであと<span class="days"><?php echo (int) $lp_exam['days']; ?></span>日</strong></p>
    <?php if ($weeks !== null): ?>
    <p>今日から始めると、一次試験まで約<?php echo (int) $weeks; ?>週間です。</p>
    <?php endif; ?>
    <p class="meta"><?php echo htmlspecialchars($lp_exam['event']['name'] . '　' . lp_exam_dates_text($lp_exam['event'])); ?></p>
    <?php endif; ?>
  </div>
</body>
</html>
