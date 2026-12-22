<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';

$profile = load_json('profile');
$cases   = array_values(array_filter(load_json('projects'), static fn($p) => !empty($p['how'])));
$index   = array_search($_GET['id'] ?? '', array_column($cases, 'id'), true);
if ($index === false) {
    http_response_code(404);
}
$p    = $index === false ? null : $cases[$index];
$next = $p ? $cases[($index + 1) % count($cases)] : null;
$demo = $p ? safe_demo((string) ($p['demo'] ?? '')) : '';

if (!STATIC_BUILD) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
?>
<!DOCTYPE html>
<html lang="<?= e(ui('html_lang')) ?>" data-theme="dark">
<head>
    <?php head_tags(($p ? t($p['title']) : ui('not_found')) . ', ' . $profile['name'], $p ? t($p['summary']) : ui('not_found'), root()); ?>
</head>
<body>
<a href="#main" class="skip-link"><?= e(ui('skip')) ?></a>
<?php include __DIR__ . '/partials/nav.php'; ?>
<main id="main" class="case">
<?php if (!$p): ?>
    <div class="wrap case__head">
        <h1><?= e(ui('not_found')) ?></h1>
        <p><a class="btn btn--accent" href="<?= e(home_url()) ?>"><?= e(ui('back_home')) ?></a></p>
    </div>
<?php else: ?>
    <header class="wrap case__head">
        <h1><?= e(t($p['title'])) ?></h1>
        <div class="case__intro">
            <p class="lead"><?= e(t($p['summary'])) ?></p>
            <dl class="facts">
                <div><dt><?= e(ui('case_year')) ?></dt><dd><?= e($p['year']) ?></dd></div>
                <div><dt><?= e(ui('case_tech')) ?></dt><dd><?= e(implode(', ', $p['tags'])) ?></dd></div>
                <?php if (!empty($p['ai'])): ?><div><dt><?= e(ui('case_method')) ?></dt><dd><?= e(ui('ai_badge')) ?></dd></div><?php endif; ?>
            </dl>
        </div>
    </header>

    <figure class="wrap case__shot">
        <img src="<?= e(root() . $p['image']) ?>" alt="" <?= getimagesize(__DIR__ . '/' . $p['image'])[3] ?> style="view-transition-name:shot-<?= e($p['id']) ?>">
    </figure>

    <section class="wrap split">
        <h2><?= e(ui('case_how')) ?></h2>
        <div>
            <p class="case__desc"><?= e(t($p['description'])) ?></p>
            <ol class="steps">
                <?php foreach ($p['how'] as $s): ?>
                    <li><h3><?= e(t($s['title'])) ?></h3><p><?= e(t($s['text'])) ?></p></li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section class="wrap split">
        <h2><?= e(ui('case_code')) ?></h2>
        <figure class="code">
            <figcaption><?= e($p['code']['file']) ?></figcaption>
            <pre tabindex="0"><code><?= e(code_excerpt($p['code']['file'], $p['code']['from'], $p['code']['to'])) ?></code></pre>
        </figure>
    </section>

    <?php if ($demo): ?>
        <section class="wrap case__demo" id="demo">
            <div class="case__demo-head">
                <h2><?= e(ui('case_try')) ?></h2>
                <a class="btn btn--line" href="<?= e(root() . $demo) ?>"><?= e(ui('case_full')) ?><?= icon('arrow-up-right') ?></a>
            </div>
            <iframe src="<?= e(root() . $demo) ?>" title="<?= e(ui('demo') . ': ' . t($p['title'])) ?>" loading="lazy"></iframe>
        </section>
    <?php endif; ?>

    <a class="next" href="<?= e(project_url($next['id'])) ?>">
        <span class="wrap"><span><?= e(ui('case_next')) ?></span><strong><?= e(t($next['title'])) ?></strong></span>
    </a>
<?php endif; ?>
</main>
<?php page_foot($profile);
