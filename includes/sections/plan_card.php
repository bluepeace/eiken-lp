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
  <?php
  // 先頭は無料で始められること。12月の記念価格は、その下に小さく（2026-12-09 集客施策 §2）。
  // 1級・準1級に文法はない。
  $plan_free_skills = in_array($plan_grade, ['1kyu', 'jun1kyu'], true) ? '単語' : '単語と文法';
  ?>
  <div class="plan-offer__price">
    <p class="plan-offer__free">登録は無料</p>
    <p class="plan-offer__free-sub"><?php echo br_after_period(htmlspecialchars($plan_free_skills . 'は、回数の制限なく使えます。登録から' . (int) FREE_TRIAL_DAYS . '日間は、ほかの技能も回数の制限がありません。', ENT_QUOTES, 'UTF-8')); ?></p>
    <div class="plan-offer__premium<?php echo $show_open_campaign ? '' : ' plan-offer__premium--regular'; ?>">
      <?php if ($show_open_campaign): ?>
      <p class="plan-offer__premium-price">プレミアム <?php echo htmlspecialchars(monthly_price_campaign_label()); ?><span>定価 <?php echo htmlspecialchars(monthly_price_regular_label(false)); ?></span></p>
      <p class="plan-offer__premium-note"><?php echo htmlspecialchars(open_campaign_pitch()); ?></p>
      <?php else: ?>
      <p class="plan-offer__premium-price">プレミアム <?php echo htmlspecialchars(monthly_price_label()); ?></p>
      <p class="plan-offer__premium-note"><?php echo htmlspecialchars(open_campaign_grandfather_note()); ?></p>
      <?php endif; ?>
    </div>
  </div>

  <?php if (($page ?? '') === 'plan'): ?>
  <section class="plan-free-summary" aria-labelledby="plan-free-heading">
    <h2 id="plan-free-heading" class="text-xl font-bold text-slate-900">無料で、どこまで使えますか？</h2>
    <p>AiKenは登録無料で、クレジットカードは不要です。<strong>単語と文法（5級〜2級）</strong>は、いつでも回数制限なく無料で使えます。</p>
    <p><strong>登録から<?php echo (int) FREE_TRIAL_DAYS; ?>日間</strong>は、リーディング・リスニング・スピーキング・ライティングも回数制限なく無料です。</p>
    <p><strong><?php echo (int) FREE_TRIAL_DAYS + 1; ?>日目以降</strong>は、リーディング・リスニング・スピーキングは各<?php echo PLAN_FREE_DAILY_SETS; ?>、ライティングのAI添削は<?php echo PLAN_FREE_DAILY_CORRECTIONS; ?>まで無料です。</p>
  </section>
  <?php endif; ?>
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
    <p class="plan-offer__after"><?php echo br_after_period(htmlspecialchars('このボタンでは課金されません。' . open_campaign_end_label() . 'までに登録し、アプリ内でプレミアムにすると、解約するまで' . monthly_price_campaign_label(false) . 'が続きます。', ENT_QUOTES, 'UTF-8')); ?></p>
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
