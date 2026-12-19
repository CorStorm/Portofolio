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
<html lang="<?= e(ui('html_lang')) ?>" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($profile['name']) ?> · <?= e(t($profile['role'])) ?> · <?= e(ui('title_suffix')) ?></title>
    <meta name="description" content="<?= e(t($profile['intro'])) ?>">
    <meta property="og:title" content="<?= e($profile['name']) ?> · <?= e(t($profile['role'])) ?>">
    <meta property="og:description" content="<?= e(t($profile['intro'])) ?>">
    <meta property="og:type" content="website">
    <script type="application/ld+json"><?= json_encode(array_filter($ld), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
    <meta name="theme-color" content="#eef0ee" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0b1011" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='24' fill='%23101417'/%3E%3Cpath d='M64 33a24 24 0 1 0 0 34' fill='none' stroke='%23ffc700' stroke-width='11' stroke-linecap='round'/%3E%3C/svg%3E">

    <!-- Set theme before paint to avoid a flash -->
    <script>
        (function () {
            try {
                var s = localStorage.getItem('theme');
                document.documentElement.dataset.theme = s || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            } catch (e) {}
        })();
    </script>
    <link rel="preload" href="<?= e(root()) ?>assets/fonts/bricolage-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link href="<?= e(root()) ?>assets/css/site.css" rel="stylesheet">
</head>
<body>
<a href="#main" class="skip-link"><?= e(ui('skip')) ?></a>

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
    <input type="search" id="paletteInput" class="palette__input" placeholder="<?= e(ui('palette_hint')) ?>" autocomplete="off" aria-label="<?= e(ui('palette_hint')) ?>">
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

<!-- Icon sprite (Lucide-style strokes) -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"/></symbol>
    <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m4-5 5 5 5-5m-5 5V3"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a2 2 0 0 1-2.06 0L2 7"/></symbol>
    <symbol id="i-linkedin" viewBox="0 0 24 24"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></symbol>
    <symbol id="i-github" viewBox="0 0 24 24"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4M9 18c-4.51 2-5-2-7-2"/></symbol>
    <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.900 4.900l1.400 1.400m11.400 11.400 1.400 1.400M2 12h2m16 0h2M6.300 17.700l-1.400 1.400M19.100 4.900l-1.400 1.400"/></symbol>
    <symbol id="i-moon" viewBox="0 0 24 24"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 17h16"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.300-4.300"/></symbol>
</svg>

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
