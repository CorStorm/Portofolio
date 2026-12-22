<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

/** Shared <head> content for every page; $prefix leads from the page to the site root. */
function head_tags(string $title, string $description, string $prefix): void
{
    ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#0a3238">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='18' fill='%230a3238'/%3E%3Cpath d='M18 40h42a12 12 0 1 0-12-12M18 58h56a12 12 0 1 1-12 12M18 76h26' fill='none' stroke='%23eaf3f0' stroke-width='8' stroke-linecap='round'/%3E%3C/svg%3E">
    <!-- Set theme before paint to avoid a flash -->
    <script>
        try { document.documentElement.dataset.theme = localStorage.getItem('theme') || 'dark'; } catch (e) {}
        // A page transition the browser skips is cosmetic: don't report it as an error
        ['pageswap', 'pagereveal'].forEach(function (ev) {
            addEventListener(ev, function (e) { if (e.viewTransition) { ['ready', 'finished', 'updateCallbackDone'].forEach(function (k) { e.viewTransition[k].catch(function () {}); }); } });
        });
    </script>
    <link rel="preload" href="<?= e($prefix) ?>assets/fonts/archivo-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link href="<?= e($prefix) ?>assets/css/site.css" rel="stylesheet">
    <?php
}

/** Footer, dialogs, icons and app script for the main site pages (home and project pages). */
function page_foot(array $profile): void
{
    $palette = [
        [ui('nav_projects'), home_url() . '#projects'], [ui('nav_about'), home_url() . '#about'],
        [ui('nav_experience'), home_url() . '#experience'], [ui('nav_contact'), home_url() . '#contact'],
    ];
    foreach (load_json('projects') as $p) {
        if (!empty($p['how'])) { $palette[] = [t($p['title']), project_url($p['id'])]; }
        if ($d = safe_demo((string) ($p['demo'] ?? ''))) { $palette[] = [ui('demo') . ': ' . t($p['title']), root() . $d]; }
    }
    if (!empty($profile['email'])) { $palette[] = [$profile['email'], 'mailto:' . $profile['email']]; }
    $app = [
        // Static build: contact form sends via FormSubmit/Formspree (if contact_endpoint is set) or opens the mail client
        'mode' => STATIC_BUILD ? 'static' : 'php',
        'contact' => ['endpoint' => safe_url((string) ($profile['contact_endpoint'] ?? '')), 'email' => $profile['email']],
        'palette' => array_map(static fn($i) => ['label' => $i[0], 'href' => $i[1]], $palette),
        'i18n' => ['sending' => ui('f_sending'), 'send' => ui('f_send'), 'ok' => ui('f_ok'), 'err' => ui('f_err'), 'invalid' => ui('f_invalid'),
            'mailto' => ui('f_mailto'), 'themeLight' => ui('theme_light'), 'themeDark' => ui('theme_dark')],
    ];
    ?>
<footer class="footer">
    <div class="wrap footer__in">
        <span>© <?= date('Y') ?> <?= e($profile['name']) ?></span>
        <span><?= e(ui('footer_made')) ?></span>
        <a href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer"><?= e(ui('wind_source')) ?></a>
    </div>
</footer>

<!-- Quick jump (Ctrl/Cmd + K) -->
<dialog id="palette" class="palette" aria-label="<?= e(ui('palette_title')) ?>">
    <input type="text" id="paletteInput" class="palette__input" enterkeyhint="go" spellcheck="false" placeholder="<?= e(ui('palette_hint')) ?>" autocomplete="off" aria-label="<?= e(ui('palette_hint')) ?>">
    <ul id="paletteList" class="palette__list"></ul>
</dialog>
<div id="toast" class="toast" role="status" aria-live="polite"></div>
<?= icon_sprite() ?>
<script>window.APP = <?= json_encode($app, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
<script src="<?= e(root()) ?>assets/js/app.js" defer></script>
</body>
</html>
    <?php
}
