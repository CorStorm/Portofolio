<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$profile    = load_json('profile');
$skills     = load_json('skills');
$experience = load_json('experience');
$education  = load_json('education');
$projects   = load_json('projects');

if (!STATIC_BUILD) {
    $_SESSION['form_time'] = time();
}
$csrf       = csrf_token();
$lang       = lang();
$otherLang  = $lang === 'nl' ? 'en' : 'nl';
$hasCv      = is_file(__DIR__ . '/' . $profile['cv_file']);
$categories = array_values(array_unique(array_column($projects, 'category')));

$palette = [
    ['label' => ui('nav_about'), 'href' => '#about'],
    ['label' => ui('nav_skills'), 'href' => '#skills'],
    ['label' => ui('nav_experience'), 'href' => '#experience'],
    ['label' => ui('nav_projects'), 'href' => '#projects'],
    ['label' => ui('nav_contact'), 'href' => '#contact'],
    ['label' => ui('recruiter_cta'), 'href' => root() . 'demos/match/'],
];
foreach ($projects as $p) {
    if ($d = safe_demo((string) ($p['demo'] ?? ''))) {
        $palette[] = ['label' => ui('demo') . ': ' . t($p['title']), 'href' => root() . $d];
    }
}
if ($hasCv) { $palette[] = ['label' => ui('cv_download'), 'href' => root() . $profile['cv_file']]; }
if (!empty($profile['email'])) { $palette[] = ['label' => $profile['email'], 'href' => 'mailto:' . $profile['email']]; }
$palette[] = ['label' => strtoupper($otherLang), 'href' => lang_url($otherLang)];

$ld = [
    '@context' => 'https://schema.org', '@type' => 'Person', 'name' => $profile['name'],
    'jobTitle' => t($profile['role']), 'email' => $profile['email'] ?: null,
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Monster', 'addressCountry' => 'NL'],
    'sameAs' => array_values(array_filter([safe_url($profile['linkedin']), safe_url($profile['github'])])),
    'knowsAbout' => array_merge(...array_column($skills, 'items')),
    'alumniOf' => 'Grafisch Lyceum Rotterdam',
];

if (!STATIC_BUILD) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
?>
<!DOCTYPE html>
<html lang="<?= e(ui('html_lang')) ?>" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($profile['name']) ?> · <?= e(t($profile['role'])) ?> · <?= e(ui('title_suffix')) ?></title>
    <meta name="description" content="<?= e(t($profile['intro'])) ?>">
    <meta property="og:title" content="<?= e($profile['name']) ?> · <?= e(t($profile['role'])) ?>">
    <meta property="og:description" content="<?= e(t($profile['intro'])) ?>">
    <meta property="og:type" content="website">
    <script type="application/ld+json"><?= json_encode(array_filter($ld), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
    <meta name="theme-color" content="#090d0e">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='24' fill='%23101417'/%3E%3Cpath d='M64 33a24 24 0 1 0 0 34' fill='none' stroke='%23ffc700' stroke-width='11' stroke-linecap='round'/%3E%3C/svg%3E">

    <!-- Set theme before paint to avoid a flash -->
    <script>
        (function () {
            try {
                var s = localStorage.getItem('theme');
                document.documentElement.dataset.theme = s || 'dark';
            } catch (e) {}
        })();
    </script>
    <link rel="preload" href="<?= e(root()) ?>assets/fonts/bricolage-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link href="<?= e(root()) ?>assets/css/site.css" rel="stylesheet">
</head>
<body>
<a href="#main" class="skip-link"><?= e(ui('skip')) ?></a>

<div class="glow" aria-hidden="true"></div>
<div class="cursor" aria-hidden="true"></div>

<?php include __DIR__ . '/partials/nav.php'; ?>

<main id="main">
    <?php include __DIR__ . '/partials/hero.php'; ?>
    <?php include __DIR__ . '/partials/about.php'; ?>
    <?php include __DIR__ . '/partials/skills.php'; ?>
    <?php include __DIR__ . '/partials/experience.php'; ?>
    <?php include __DIR__ . '/partials/projects.php'; ?>
    <?php include __DIR__ . '/partials/recruiter.php'; ?>
    <?php include __DIR__ . '/partials/contact.php'; ?>
</main>

<footer class="footer">
    <div class="wrap footer__in">
        <span>© <?= date('Y') ?> <?= e($profile['name']) ?></span>
        <span><?= e(ui('footer_made')) ?></span>
    </div>
</footer>

<!-- Quick jump (Ctrl/Cmd + K) -->
<dialog id="palette" class="dialog dialog--palette" aria-label="<?= e(ui('palette_title')) ?>">
    <input type="text" id="paletteInput" class="palette__input" enterkeyhint="go" spellcheck="false" placeholder="<?= e(ui('palette_hint')) ?>" autocomplete="off" aria-label="<?= e(ui('palette_hint')) ?>">
    <ul id="paletteList" class="palette__list"></ul>
</dialog>

<!-- Project details, filled from the embedded project data (same shape as api/projects.php) -->
<dialog id="projectDialog" class="dialog" aria-labelledby="pmTitle">
    <div class="dialog__head">
        <div>
            <p class="dialog__meta" id="pmMeta"></p>
            <h2 id="pmTitle"></h2>
        </div>
        <button type="button" class="icon-btn" data-close aria-label="<?= e(ui('close')) ?>"><?= icon('x') ?></button>
    </div>
    <p id="pmDesc" class="dialog__text"></p>
    <ul id="pmTags" class="tags"></ul>
    <div id="pmLinks" class="dialog__links"></div>
</dialog>

<div id="toast" class="toast" role="status" aria-live="polite"></div>

<?= icon_sprite() ?>

<script>
    window.APP = {
        lang: <?= json_encode($lang) ?>,
        mode: <?= json_encode(STATIC_BUILD ? 'static' : 'php') ?>,
        // Static build: contact form sends via FormSubmit/Formspree (if contact_endpoint is set) or opens the mail client
        contact: <?= json_encode(['endpoint' => safe_url((string) ($profile['contact_endpoint'] ?? '')), 'email' => $profile['email']]) ?>,
        projects: <?= json_encode(array_map('project_public', $projects), JSON_UNESCAPED_UNICODE) ?>,
        palette: <?= json_encode($palette, JSON_UNESCAPED_UNICODE) ?>,
        i18n: {
            sending: <?= json_encode(ui('f_sending')) ?>,
            send: <?= json_encode(ui('f_send')) ?>,
            ok: <?= json_encode(ui('f_ok')) ?>,
            err: <?= json_encode(ui('f_err')) ?>,
            invalid: <?= json_encode(ui('f_invalid')) ?>,
            visit: <?= json_encode(ui('visit')) ?>,
            demo: <?= json_encode(ui('demo')) ?>,
            mailto: <?= json_encode(ui('f_mailto')) ?>,
            source: <?= json_encode(ui('source')) ?>,
            themeLight: <?= json_encode(ui('theme_light')) ?>,
            themeDark: <?= json_encode(ui('theme_dark')) ?>
        }
    };
</script>
<script src="<?= e(root()) ?>assets/js/app.js" defer></script>
</body>
</html>
