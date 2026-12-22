<?php
/**
 * AiKen LP - TOP
 * aiken.life 用ランディングページ（SEO特化）
 */
$page = 'top';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/faq-data.php';
$canonical = rtrim(SITE_URL, '/') . '/';
$faq_schema_items = faq_top_items();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sections/hero.php';
include __DIR__ . '/includes/sections/trust_badges.php';
include __DIR__ . '/includes/sections/intro.php';
include __DIR__ . '/includes/sections/choose_app.php';
include __DIR__ . '/includes/sections/problems.php';
include __DIR__ . '/includes/sections/features.php';
include __DIR__ . '/includes/sections/voice.php';
include __DIR__ . '/includes/sections/app_skills.php';
include __DIR__ . '/includes/sections/grade_links.php';
include __DIR__ . '/includes/sections/plan.php';
include __DIR__ . '/includes/sections/target.php';
include __DIR__ . '/includes/sections/buddies.php';
include __DIR__ . '/includes/sections/benefits.php';
include __DIR__ . '/includes/sections/howto.php';
include __DIR__ . '/includes/sections/faq.php';
include __DIR__ . '/includes/sections/blog_carousel.php';
include __DIR__ . '/includes/sections/top_youtube.php';
include __DIR__ . '/includes/sections/instagram.php';
include __DIR__ . '/includes/sections/news.php';
include __DIR__ . '/includes/sections/cta.php';
include __DIR__ . '/includes/footer.php';
