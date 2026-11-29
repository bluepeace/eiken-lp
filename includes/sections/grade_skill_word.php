<?php
/**
 * 級別・単語セクション
 * @var string $grade
 * @var array $grade_data
 * @var array $skill  grade_content['word']
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../../config.php';
}
require_once __DIR__ . '/../grade-data.php';
require_once __DIR__ . '/../vocabulary-data.php';
$name_short = $grade_data['name_short'] ?? '';
$skill = $grade_content['word'] ?? null;
if (!$skill) {
    return;
}
$images = $skill['images'] ?? [];
$grade_dir = __DIR__ . '/../../assets/images/grade/' . $grade . '/';
$has_own = false;
foreach ($images as $img) {
    $key = (string) ($img['key'] ?? '');
    foreach (['.webp', '.jpg', '.png'] as $ext) {
        if ($key !== '' && is_file($grade_dir . $key . $ext)) {
            $has_own = true;
            break 2;
        }
    }
}
if ($has_own) {
    $images = array_values(array_filter($images, static function ($img) use ($grade_dir): bool {
        $key = (string) ($img['key'] ?? '');
        foreach (['.webp', '.jpg', '.png'] as $ext) {
            if ($key !== '' && is_file($grade_dir . $key . $ext)) {
                return true;
            }
        }
        return false;
    }));
}
$word_cols = min(4, max(2, count($images) ?: 2));
?>
<section id="grade-skill-word" class="grade-skill-section border-t border-slate-100 bg-slate-50/50 px-4 py-16 sm:py-20" aria-labelledby="grade-word-heading">
  <div class="lp-container">
    <div class="mx-auto max-w-3xl text-center">
      <p class="section-badge section-badge--center" aria-hidden="true">WORD</p>
      <h2 id="grade-word-heading" class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl"><?php echo htmlspecialchars($name_short); ?>の単語対策</h2>
      <p class="mt-3 text-slate-600"><?php echo br_after_period($skill['lead'] ?? ''); ?></p>
      <?php if (!empty($skill['vocab_note'])): ?>
      <p class="mt-2 text-sm text-slate-500"><?php echo htmlspecialchars($skill['vocab_note']); ?></p>
      <?php endif; ?>
    </div>

    <?php if (!empty($skill['points'])): ?>
    <ul class="grade-skill-points mx-auto mt-8 max-w-2xl">
      <?php foreach ($skill['points'] as $point): ?>
      <li class="grade-skill-points__item">
        <span class="grade-skill-points__check" aria-hidden="true"><?php echo lp_icon('check', 'w-5 h-5'); ?></span>
        <span><?php echo htmlspecialchars($point); ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <div class="grade-capture-grid grade-capture-grid--<?php echo (int) $word_cols; ?> mt-10 sm:mt-12">
      <?php foreach ($images as $img):
          $key = (string) ($img['key'] ?? '');
          $caption = (string) ($img['caption'] ?? '');
          $src = grade_screen_url($grade, $key);
          $zoomLabel = $caption !== '' ? $caption . 'を拡大表示' : '画面キャプチャを拡大表示';
          ?>
      <figure class="grade-capture-card">
        <button
          type="button"
          class="grade-capture-card__zoom"
          data-grade-lightbox="<?php echo htmlspecialchars($src); ?>"
          data-grade-lightbox-caption="<?php echo htmlspecialchars($caption); ?>"
          data-grade-lightbox-alt="<?php echo htmlspecialchars($caption !== '' ? $caption : '単語対策の画面'); ?>"
          aria-label="<?php echo htmlspecialchars($zoomLabel); ?>"
        >
          <span class="grade-capture-card__frame">
            <img src="<?php echo htmlspecialchars($src); ?>" alt="" class="grade-capture-card__img" loading="lazy" decoding="async" width="640" height="480">
          </span>
          <span class="grade-capture-card__zoom-hint" aria-hidden="true">拡大</span>
        </button>
        <?php if ($caption !== ''): ?>
        <figcaption class="grade-capture-card__caption"><?php echo htmlspecialchars($caption); ?></figcaption>
        <?php endif; ?>
      </figure>
      <?php endforeach; ?>
    </div>

    <?php $word_href = vocabulary_page_path((string) $grade); ?>
    <?php if ($word_href !== null): ?>
    <p class="mt-10 text-center">
      <a class="inline-flex items-center justify-center rounded-full bg-[#50c2cb] px-8 py-3.5 text-base font-semibold text-white shadow-lg shadow-[#50c2cb]/25 transition hover:bg-[#46adb5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#50c2cb]/60 focus-visible:ring-offset-2" href="<?php echo htmlspecialchars($word_href); ?>"><?php echo htmlspecialchars($name_short); ?>の単語対策を詳しく見る</a>
    </p>
    <?php endif; ?>
    <?php if ((string) $grade === 'jun2kyu-plus'): ?>
    <p class="mt-4 text-center text-sm leading-relaxed text-slate-600">出る語の一覧は、<a class="font-semibold text-[#007f89] underline-offset-2 hover:underline" href="/blog/eiken-jun2kyu-plus-tango-goi/">準2級プラスの単語一覧</a>にまとめています。</p>
    <?php endif; ?>
  </div>
</section>
