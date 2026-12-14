<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$profile    = load_json('profile');
$skills     = load_json('skills');
$experience = load_json('experience');
$education  = load_json('education');
$projects   = load_json('projects');

// Stat "skills" = automatic count of all listed technologies
$skillCount = array_sum(array_map(static fn($g) => count($g['items']), $skills));
foreach ($profile['stats'] as &$stat) {
    if ($stat['value'] === 'skills') {
        $stat['value'] = $skillCount;
    }
}
unset($stat);

if (!STATIC_BUILD) {
    $_SESSION['form_time'] = time();
}
$csrf     = csrf_token();
$lang     = lang();
$otherLang = $lang === 'nl' ? 'en' : 'nl';
$hasCv    = is_file(__DIR__ . '/' . $profile['cv_file']);
$categories = array_values(array_unique(array_column($projects, 'category')));

$palette = [
    ['label' => ui('nav_about'), 'href' => '#about', 'icon' => 'bi-person'],
    ['label' => ui('nav_skills'), 'href' => '#skills', 'icon' => 'bi-cpu'],
    ['label' => ui('nav_experience'), 'href' => '#experience', 'icon' => 'bi-briefcase'],
    ['label' => ui('nav_projects'), 'href' => '#projects', 'icon' => 'bi-folder2-open'],
    ['label' => ui('nav_contact'), 'href' => '#contact', 'icon' => 'bi-envelope'],
    ['label' => ui('recruiter_cta'), 'href' => root() . 'demos/match/', 'icon' => 'bi-bullseye'],
];
foreach ($projects as $p) {
    if ($d = safe_demo((string) ($p['demo'] ?? ''))) {
        $palette[] = ['label' => ui('demo') . ': ' . t($p['title']), 'href' => root() . $d, 'icon' => $p['icon']];
    }
}
if ($hasCv) { $palette[] = ['label' => ui('cv_download'), 'href' => root() . $profile['cv_file'], 'icon' => 'bi-download']; }
if (!empty($profile['email'])) { $palette[] = ['label' => $profile['email'], 'href' => 'mailto:' . $profile['email'], 'icon' => 'bi-at']; }
$palette[] = ['label' => strtoupper($otherLang) . ' / ' . ui('theme'), 'href' => lang_url($otherLang), 'icon' => 'bi-translate'];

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
<html lang="<?= e(ui('html_lang')) ?>" data-bs-theme="dark" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($profile['name']) ?> · <?= e(t($profile['role'])) ?> · <?= e(ui('title_suffix')) ?></title>
    <meta name="description" content="<?= e(t($profile['intro'])) ?>">
    <meta property="og:title" content="<?= e($profile['name']) ?> · <?= e(t($profile['role'])) ?>">
    <meta property="og:description" content="<?= e(t($profile['intro'])) ?>">
    <meta property="og:type" content="website">
    <script type="application/ld+json"><?= json_encode(array_filter($ld), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
    <meta name="theme-color" content="#0b1020">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%236366f1'/%3E%3Ctext x='50' y='68' font-size='56' text-anchor='middle' fill='white' font-family='Arial' font-weight='700'%3EC%3C/text%3E%3C/svg%3E">

    <!-- Set theme before paint to avoid a flash -->
    <script>
        (function () {
            try {
                var s = localStorage.getItem('theme');
                var t = s || (matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
                document.documentElement.setAttribute('data-bs-theme', t);
                document.documentElement.classList.toggle('dark', t === 'dark');
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Tailwind (Play CDN). Preflight is off so it doesn't fight Bootstrap's reboot. -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script><?= tailwind_config() ?></script>
    <link href="<?= e(root()) ?>assets/css/style.css" rel="stylesheet">
</head>
<body data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="90" tabindex="0">
<a href="#main" class="skip-link"><?= e(ui('skip')) ?></a>
<div id="scrollProgress" aria-hidden="true"></div>
<div class="bg-orbs" aria-hidden="true"><span></span><span></span><span></span></div>

<?php include __DIR__ . '/partials/nav.php'; ?>

<main id="main">
    <?php include __DIR__ . '/partials/hero.php'; ?>
    <?php include __DIR__ . '/partials/marquee.php'; ?>
    <?php include __DIR__ . '/partials/about.php'; ?>
    <?php include __DIR__ . '/partials/skills.php'; ?>
    <?php include __DIR__ . '/partials/experience.php'; ?>
    <?php include __DIR__ . '/partials/projects.php'; ?>
    <?php include __DIR__ . '/partials/recruiter.php'; ?>
    <?php include __DIR__ . '/partials/contact.php'; ?>
</main>

<footer class="py-5 text-center text-sm opacity-75">
    <div class="container">
        <div>© <?= date('Y') ?> <?= e($profile['name']) ?> · <?= e(ui('footer_made')) ?></div>
    </div>
</footer>

<button id="openPalette" class="btn-kbd d-none d-lg-flex" type="button" aria-label="<?= e(ui('palette_title')) ?>"><kbd>Ctrl</kbd><kbd>K</kbd></button>
<button id="toTop" class="btn-top" type="button" aria-label="<?= e(ui('to_top')) ?>"><i class="bi bi-arrow-up"></i></button>

<!-- Command palette (Ctrl/Cmd + K) -->
<div class="modal fade" id="palette" tabindex="-1" aria-label="<?= e(ui('palette_title')) ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass p-2">
            <input type="search" id="paletteInput" class="form-control form-control-lg border-0" placeholder="<?= e(ui('palette_hint')) ?>" autocomplete="off" aria-label="<?= e(ui('palette_hint')) ?>">
            <ul id="paletteList" class="list-unstyled mb-0 mt-2" role="listbox"></ul>
        </div>
    </div>
</div>

<!-- Project modal (Bootstrap) filled from embedded project data (same shape as api/projects.php) -->
<div class="modal fade" id="projectModal" tabindex="-1" aria-hidden="true" aria-labelledby="pmTitle">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass">
            <div class="modal-header border-0">
                <h2 class="modal-title h4 fw-bold" id="pmTitle"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= e(ui('close')) ?>"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="text-sm opacity-75 mb-2" id="pmMeta"></p>
                <p id="pmDesc"></p>
                <div id="pmTags" class="flex flex-wrap gap-2 my-3"></div>
                <div id="pmLinks" class="flex flex-wrap gap-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="toast-container position-fixed bottom-0 start-50 translate-middle-x p-3">
    <div id="appToast" class="toast align-items-center border-0" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="appToastBody"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="<?= e(ui('close')) ?>"></button>
        </div>
    </div>
</div>

<script>
    window.APP = {
        lang: <?= json_encode($lang) ?>,
        mode: <?= json_encode(STATIC_BUILD ? 'static' : 'php') ?>,
        // Static build: contact form sends via Formspree (if contact_endpoint is set) or opens the mail client
        contact: <?= json_encode(['endpoint' => safe_url((string) ($profile['contact_endpoint'] ?? '')), 'email' => $profile['email']]) ?>,
        projects: <?= json_encode(array_map('project_public', $projects), JSON_UNESCAPED_UNICODE) ?>,
        palette: <?= json_encode($palette, JSON_UNESCAPED_UNICODE) ?>,
        typed: <?= json_encode(t($profile['typed']), JSON_UNESCAPED_UNICODE) ?>,
        i18n: {
            sending: <?= json_encode(ui('f_sending')) ?>,
            send: <?= json_encode(ui('f_send')) ?>,
            ok: <?= json_encode(ui('f_ok')) ?>,
            err: <?= json_encode(ui('f_err')) ?>,
            invalid: <?= json_encode(ui('f_invalid')) ?>,
            visit: <?= json_encode(ui('visit')) ?>,
            demo: <?= json_encode(ui('demo')) ?>,
            mailto: <?= json_encode(ui('f_mailto')) ?>,
            source: <?= json_encode(ui('source')) ?>
        }
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(root()) ?>assets/js/app.js"></script>
</body>
</html>
