<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../../config.php';
}
require_once __DIR__ . '/../plan-data.php';

$plan_price_note = $plan_price_note ?? '料金は予告なく変更される場合があります。最新の表示価格は本ページおよびアプリ内の案内が優先されます。';
$plan_grade = lp_current_grade();
$plan_rows = plan_compare_rows($plan_grade);
$plan_cards = plan_benefit_cards($plan_grade);
$show_open_campaign = open_campaign_active();
$plan_button_class = 'inline-flex w-full max-w-md items-center justify-center gap-2 rounded-full bg-[#50c2cb] px-8 py-4 text-lg font-semibold text-white shadow-lg shadow-[#50c2cb]/25 transition hover:bg-[#46adb5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#50c2cb]/60 focus-visible:ring-offset-2';
?>
<div class="plan-offer">
  <div class="plan-offer__price<?php echo $show_open_campaign ? ' plan-offer__price--campaign' : ''; ?>">
    <?php if ($show_open_campaign): ?>
    <p class="plan-campaign__badge">OPEN記念価格</p>
    <p class="plan-offer__regular">定価 <?php echo htmlspecialchars(monthly_price_regular_label()); ?></p>
    <p class="plan-offer__amount"><?php echo htmlspecialchars(monthly_price_label(false)); ?><span>（税込）</span></p>
    <p class="plan-offer__day"><?php echo htmlspecialchars(monthly_price_per_day_label()); ?></p>
    <p class="plan-offer__pitch"><?php echo br_after_period(htmlspecialchars(open_campaign_pitch())); ?></p>
    <?php else: ?>
    <p class="plan-offer__amount"><?php echo htmlspecialchars(monthly_price_regular_label(false)); ?><span>（税込）</span></p>
    <?php endif; ?>
  </div>

  <div class="plan-compare-wrap">
    <table class="plan-compare">
      <caption class="plan-compare__caption"><?php echo htmlspecialchars(plan_free_column_note()); ?></caption>
      <thead>
        <tr>
          <th scope="col">技能</th>
          <th scope="col">無料</th>
          <th scope="col">プレミアム</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($plan_rows as $row): ?>
        <tr>
          <th scope="row"><?php echo htmlspecialchars($row['label']); ?></th>
          <td><?php echo htmlspecialchars($row['free']); ?></td>
          <td class="<?php echo $row['same'] ? '' : 'plan-compare__open'; ?>"><?php echo htmlspecialchars($row['premium']); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($plan_cards !== []): ?>
  <ul class="plan-benefits">
    <?php foreach ($plan_cards as $card): ?>
    <li class="plan-benefits__item">
      <p class="plan-benefits__title"><?php echo htmlspecialchars($card['title']); ?></p>
      <p class="plan-benefits__text"><?php echo htmlspecialchars($card['text']); ?></p>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>

  <div class="plan-offer__cta">
    <a class="<?php echo $plan_button_class; ?>" href="<?php echo htmlspecialchars(lp_signup_url('plan_premium'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo lp_start_cta_inner('h-5 w-5'); ?></a>
    <?php if ($show_open_campaign): ?>
    <p class="plan-offer__after"><?php echo br_after_period(htmlspecialchars('このボタンでは課金されません。' . open_campaign_end_label() . 'までに登録し、アプリ内でプレミアムにすると、解約するまで' . monthly_price_label(false) . 'が続きます。', ENT_QUOTES, 'UTF-8')); ?></p>
    <?php else: ?>
    <p class="plan-offer__after"><?php echo br_after_period('このボタンでは課金されません。プレミアムは、学習を始めてからアプリ内で申し込めます。'); ?></p>
    <?php endif; ?>
    <?php if (($page ?? '') === 'top'): ?>
    <?php /* 登録をためらう人向けの第2の入口（Muse #003）。pid=lp_top_trial */ ?>
    <a class="plan-offer__trial" href="<?php echo htmlspecialchars(lp_app_link(rtrim(APP_URL, '/') . '/try/writing/2kyu', 'trial'), ENT_QUOTES, 'UTF-8'); ?>">登録なしで1回だけ試す（2級の英作文・AI添削つき）</a>
    <?php endif; ?>
  </div>
</div>
<p class="mt-6 text-center text-xs leading-relaxed text-slate-500"><?php echo br_after_period($plan_price_note); ?></p>
