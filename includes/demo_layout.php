<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

/** Shared header for the demo pages (demos/<name>/index.php). */
function demo_head(string $title, string $subtitle): void
{
    $profile = load_json('profile');
    ?>
<!DOCTYPE html>
<html lang="<?= e(ui('html_lang')) ?>" data-bs-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e($profile['name']) ?></title>
    <script>
        (function () { try { var t = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', t);
            document.documentElement.classList.toggle('dark', t === 'dark'); } catch (e) {} })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script><?= tailwind_config() ?></script>
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="bg-orbs" aria-hidden="true"><span></span><span></span><span></span></div>
<header class="nav-glass py-3 mb-5">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="../../" class="text-decoration-none text-reset d-flex align-items-center gap-2 fw-bold">
            <i class="bi bi-arrow-left"></i> <?= e($profile['name']) ?>
        </a>
        <span class="badge-pill"><i class="bi bi-stars"></i> Demo · AI-assisted coding</span>
    </div>
</header>
<main class="container pb-5">
    <h1 class="display-6 fw-extrabold gradient-text mb-1"><?= e($title) ?></h1>
    <p class="opacity-75 mb-4"><?= e($subtitle) ?></p>
<?php
}

function demo_foot(string $script): void
{
    ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
