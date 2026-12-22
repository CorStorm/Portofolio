<?php
declare(strict_types=1);
require_once __DIR__ . '/layout.php';

/** Shared header for the demo pages (demos/<name>/index.php); same design system as the main page. */
function demo_head(string $title, string $subtitle): void
{
    $profile = load_json('profile');
    ?>
<!DOCTYPE html>
<html lang="<?= e(ui('html_lang')) ?>" data-theme="dark">
<head>
    <?php head_tags($title . ', ' . $profile['name'], $subtitle, '../../'); ?>
    <script>if (self !== top) document.documentElement.classList.add('embed'); // shown inside a project page</script>
    <link href="../../assets/css/demo.css" rel="stylesheet">
</head>
<body>
<a href="#main" class="skip-link"><?= e(ui('skip')) ?></a>
<header class="nav is-stuck">
    <div class="wrap nav__in">
        <a class="back" href="../../"><?= icon('arrow-left') ?><?= e($profile['name']) ?></a>
        <div class="nav__tools">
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
<script>addEventListener('storage', function (e) { if (e.key === 'theme' && e.newValue) document.documentElement.dataset.theme = e.newValue; }); // follow the page around an embedded demo</script>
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
