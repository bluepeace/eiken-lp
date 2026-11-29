<?php
/**
 * 実際の単語テスト
 * @var string $grade
 * @var array $grade_data
 * @var array $vocabulary
 * @var string $vocabulary_try_href
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../../config.php';
}
require_once __DIR__ . '/../vocabulary-data.php';

$name_short = (string) ($grade_data['name_short'] ?? '');
$shots = is_array($vocabulary['shots'] ?? null) ? $vocabulary['shots'] : [];
$has_image = false;
foreach ($shots as $shot) {
    if (!is_array($shot)) {
        continue;
    }
    if (vocabulary_shot_url((string) $grade, (string) ($shot['image'] ?? '')) !== '') {
        $has_image = true;
        break;
    }
}
$intro = $has_image
    ? $name_short . 'のアプリ内の問題です。過去問の転載ではありません。登録なしで、この級の10問をそのまま解けます。'
    : '画面のキャプチャは準備中です。下は、このページ用の見本です。登録なしで、この級の10問をそのまま解けます。';
?>
<section id="vocabulary-example" class="border-t border-slate-100 bg-white px-4 py-16 sm:py-20" aria-labelledby="vocabulary-example-heading">
  <div class="lp-container">
    <div class="mx-auto max-w-3xl text-center">
      <p class="section-badge section-badge--center" aria-hidden="true">EXAMPLE</p>
      <h2 id="vocabulary-example-heading" class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">実際の単語テストを体験しよう</h2>
      <p class="mt-3 text-slate-600"><?php echo br_after_period(htmlspecialchars($intro, ENT_QUOTES, 'UTF-8')); ?></p>
    </div>

    <?php foreach ($shots as $i => $shot):
        if (!is_array($shot)) {
            continue;
        }
        $image = (string) ($shot['image'] ?? '');
        $src = vocabulary_shot_url((string) $grade, $image);
        $phone_key = (string) ($shot['phone'] ?? '');
        $phone_src = $phone_key !== '' ? vocabulary_shot_url((string) $grade, $phone_key) : '';
        $kicker = (string) ($shot['kicker'] ?? '');
        $alt = (string) ($shot['alt'] ?? $kicker);
        $phone_alt = (string) ($shot['phone_alt'] ?? $alt);
        $caption = (string) ($shot['caption'] ?? '');
        $question = (string) ($shot['question'] ?? '');
        $note = (string) ($shot['note'] ?? '');
        $margin = $i === 0 ? 'mt-10 sm:mt-12' : 'mt-12 sm:mt-16';
        $frames = [];
        if ($src !== '') {
            $frames[] = [
                'src' => $src,
                'alt' => $alt,
                'label' => $phone_src !== '' ? 'パソコン' : '',
                'phone' => false,
                'width' => 1024,
                'height' => 638,
            ];
        }
        if ($phone_src !== '') {
            $frames[] = [
                'src' => $phone_src,
                'alt' => $phone_alt,
                'label' => 'スマートフォン',
                'phone' => true,
                'width' => 473,
                'height' => 1024,
            ];
        }
        ?>
    <div class="speaking-example <?php echo $margin; ?>">
      <?php if ($frames !== []): ?>
      <div class="speaking-example__media<?php echo count($frames) > 1 ? ' speaking-example__media--pair' : ''; ?>">
        <?php foreach ($frames as $frame): ?>
        <figure class="speaking-example__shot<?php echo $frame['phone'] ? ' speaking-example__shot--phone' : ''; ?>">
          <?php if ($frame['label'] !== ''): ?>
          <p class="speaking-example__device"><?php echo htmlspecialchars($frame['label'], ENT_QUOTES, 'UTF-8'); ?></p>
          <?php endif; ?>
          <button
            type="button"
            class="grade-capture-card__zoom"
            data-grade-lightbox="<?php echo htmlspecialchars($frame['src'], ENT_QUOTES, 'UTF-8'); ?>"
            data-grade-lightbox-caption="<?php echo htmlspecialchars($frame['label'] !== '' ? $frame['label'] . 'の' . $kicker : $kicker, ENT_QUOTES, 'UTF-8'); ?>"
            data-grade-lightbox-alt="<?php echo htmlspecialchars($frame['alt'], ENT_QUOTES, 'UTF-8'); ?>"
            aria-label="<?php echo htmlspecialchars(($frame['label'] !== '' ? $frame['label'] . 'の' : '') . $kicker . 'の画面を拡大表示', ENT_QUOTES, 'UTF-8'); ?>"
          >
            <span class="grade-capture-card__frame">
              <img src="<?php echo htmlspecialchars($frame['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($frame['alt'], ENT_QUOTES, 'UTF-8'); ?>" class="speaking-example__img" width="<?php echo (int) $frame['width']; ?>" height="<?php echo (int) $frame['height']; ?>" loading="lazy" decoding="async">
            </span>
            <span class="grade-capture-card__zoom-hint" aria-hidden="true">拡大</span>
          </button>
        </figure>
        <?php endforeach; ?>
        <?php if ($caption !== ''): ?>
        <p class="speaking-example__caption"><?php echo br_after_period(htmlspecialchars($caption, ENT_QUOTES, 'UTF-8')); ?></p>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <div class="speaking-example__body writing-stack">
        <?php if ($kicker !== ''): ?>
        <p class="speaking-example__kicker"><?php echo htmlspecialchars($kicker); ?></p>
        <?php endif; ?>
        <?php if ($frames === [] && $caption !== ''): ?>
        <p class="speaking-example__caption"><?php echo br_after_period(htmlspecialchars($caption, ENT_QUOTES, 'UTF-8')); ?></p>
        <?php endif; ?>
        <?php if ($question !== ''): ?>
        <p class="writing-question"><span>WORD</span><?php echo htmlspecialchars($question); ?></p>
        <?php endif; ?>
        <?php if ($note !== ''): ?>
        <article class="speaking-fb speaking-fb--high">
          <p class="speaking-fb__score">この画面</p>
          <p class="speaking-fb__text"><?php echo br_after_period(htmlspecialchars($note, ENT_QUOTES, 'UTF-8')); ?></p>
        </article>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="speaking-after">
      <p><?php echo br_after_period('登録なしで3セットまで解けます。履歴と、間違えた語の優先出題は、ログイン後です。'); ?></p>
      <a class="speaking-after__button" href="<?php echo htmlspecialchars(lp_app_link($vocabulary_try_href, 'example_try'), ENT_QUOTES, 'UTF-8'); ?>">登録なしで単語テストを試す</a>
    </div>
  </div>
</section>
