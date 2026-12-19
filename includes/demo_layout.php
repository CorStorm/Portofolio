<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

/** Shared header for the demo pages (demos/<name>/index.php); same design system as the main page. */
function demo_head(string $title, string $subtitle): void
{
    $profile = load_json('profile');
    ?>
<!DOCTYPE html>
<html lang="<?= e(ui('html_lang')) ?>" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e($profile['name']) ?></title>
    <meta name="description" content="<?= e($subtitle) ?>">
    <meta name="theme-color" content="#090d0e">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='24' fill='%23101417'/%3E%3Cpath d='M64 33a24 24 0 1 0 0 34' fill='none' stroke='%23ffc700' stroke-width='11' stroke-linecap='round'/%3E%3C/svg%3E">
    <script>
        (function () { try { document.documentElement.dataset.theme = localStorage.getItem('theme') || 'dark'; } catch (e) {} })();
    </script>
    <link rel="preload" href="../../assets/fonts/bricolage-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link href="../../assets/css/site.css" rel="stylesheet">
    <link href="../../assets/css/demo.css" rel="stylesheet">
</head>
<body>
<a href="#main" class="skip-link"><?= e(ui('skip')) ?></a>
<header class="nav is-stuck">
    <div class="wrap nav__in">
        <a class="back" href="../../"><?= icon('arrow-left') ?><?= e($profile['name']) ?></a>
        <div class="nav__tools">
            <span class="tag tag--ai"><?= e(ui('ai_badge')) ?></span>
            <button type="button" class="icon-btn" id="themeToggle" aria-label="<?= e(ui('theme')) ?>"><span class="when-light"><?= icon('moon') ?></span><span class="when-dark"><?= icon('sun') ?></span></button>
        </div>
    </div>
</header>
<main id="main" class="demo">
    <div class="wrap">
        <header class="demo__head">
            <h1><?= e($title) ?></h1>
            <p><?= e($subtitle) ?></p>
        </header>
        <div class="demo__body">
<?php
}

function demo_foot(string $script): void
{
    ?>
        </div>
        <p class="note"><?= e(ui('ai_note')) ?></p>
    </div>
</main>
<?= icon_sprite() ?>
<script>
    document.getElementById('themeToggle').addEventListener('click', function () {
        var n = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = n;
        try { localStorage.setItem('theme', n); } catch (e) {}
    });
</script>
<script src="<?= e($script) ?>"></script>
</body>
</html>
<?php
}

/** In a static build the demo has no PHP API: embed its data so the JS can run fully in the browser. */
function demo_static_data(array $data): void
{
    if (STATIC_BUILD) {
        echo '<script>window.DEMO = {static: true, data: ' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '};</script>' . "\n";
    }
}
