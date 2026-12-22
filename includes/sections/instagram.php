<?php
/**
 * Instagram の単語テスト案内。
 * トップは3アカウント、級LPは該当アカウントがあるときだけ表示する。
 *
 * @var string $page
 * @var string $grade
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../../config.php';
}
require_once __DIR__ . '/../instagram-data.php';

$instagram_page = $page ?? '';
$instagram_accounts = [];
$instagram_heading = '';
$instagram_lead = '';
$instagram_heading_id = 'instagram-heading';

if ($instagram_page === 'top') {
    $instagram_accounts = array_values(instagram_accounts());
    $instagram_heading = 'Instagramでも<span class="heading-accent">単語テストを毎日2本</span>';
    $instagram_lead = '朝7時と夜19時に、5問の単語テストを投稿しています。すきま時間にどうぞ。';
} elseif ($instagram_page === 'grade') {
    $account = instagram_account_for_grade((string) ($grade ?? ''));
    if ($account !== null) {
        $instagram_accounts = [$account];
        $instagram_heading = 'Instagramでも' . $account['grade_label'] . 'の<span class="heading-accent">単語テストを毎日2本</span>';
        $instagram_lead = '朝7時と夜19時に、5問ずつ投稿しています。すきま時間にどうぞ。';
        $instagram_heading_id = 'grade-instagram-heading';
    }
}

if ($instagram_accounts === []) {
    return;
}

$instagram_is_single = count($instagram_accounts) === 1;
?>
<section class="instagram-section border-t border-slate-100 bg-slate-50/50 px-4 py-16 sm:py-20" aria-labelledby="<?php echo htmlspecialchars($instagram_heading_id); ?>">
  <div class="lp-container">
    <div class="mx-auto max-w-3xl text-center">
      <p class="section-badge section-badge--center" aria-hidden="true">INSTAGRAM</p>
      <h2 id="<?php echo htmlspecialchars($instagram_heading_id); ?>" class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl"><?php echo $instagram_heading; ?></h2>
      <p class="mt-3 text-slate-600"><?php echo br_after_period($instagram_lead); ?></p>
    </div>

    <ul class="instagram-cards<?php echo $instagram_is_single ? ' instagram-cards--single' : ''; ?>">
      <?php foreach ($instagram_accounts as $account):
          $handle = '@' . $account['handle'];
          $img_src = lp_versioned_asset('/assets/images/buddies/' . $account['buddy'] . '.png');
          $card_label = $account['grade_label'] . 'の単語テスト ' . $handle;
          ?>
      <li>
        <a
          class="instagram-card<?php echo $instagram_is_single ? ' instagram-card--single' : ''; ?>"
          href="<?php echo htmlspecialchars($account['url']); ?>"
          target="_blank"
          rel="noopener noreferrer"
          aria-label="<?php echo htmlspecialchars($card_label); ?>"
        >
          <span class="instagram-card__media">
            <img
              class="instagram-card__img"
              src="<?php echo htmlspecialchars($img_src); ?>"
              alt=""
              width="320"
              height="320"
              loading="lazy"
              decoding="async"
            >
          </span>
          <span class="instagram-card__body">
            <span class="instagram-card__grade"><?php echo htmlspecialchars($account['grade_label']); ?></span>
            <span class="instagram-card__buddy"><?php echo htmlspecialchars($account['buddy_name']); ?></span>
            <span class="instagram-card__handle"><?php echo htmlspecialchars($handle); ?></span>
            <?php if ($instagram_is_single): ?>
            <span class="instagram-card__cta"><?php echo htmlspecialchars($handle); ?> をフォローする</span>
            <?php endif; ?>
          </span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
