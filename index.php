<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';

$profile    = load_json('profile');
$skills     = load_json('skills');
$experience = load_json('experience');
$education  = load_json('education');
$projects   = array_column(load_json('projects'), null, 'id');

if (!STATIC_BUILD) {
    $_SESSION['form_time'] = time();
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
$csrf = csrf_token();

$ld = [
    '@context' => 'https://schema.org', '@type' => 'Person', 'name' => $profile['name'],
    'jobTitle' => t($profile['role']), 'email' => $profile['email'] ?: null,
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Monster', 'addressCountry' => 'NL'],
    'sameAs' => array_values(array_filter([safe_url($profile['linkedin']), safe_url($profile['github'])])),
    'knowsAbout' => array_merge(...array_column($skills, 'items')),
    'alumniOf' => 'Grafisch Lyceum Rotterdam',
];
?>
<!DOCTYPE html>
<html lang="<?= e(ui('html_lang')) ?>" data-theme="dark">
<head>
    <?php head_tags($profile['name'] . ', ' . t($profile['role']), t($profile['intro']), root()); ?>
    <script type="application/ld+json"><?= json_encode(array_filter($ld), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>
<body>
<a href="#projects" class="skip-link"><?= e(ui('skip')) ?></a>
<?php $navHome = ''; include __DIR__ . '/partials/nav.php'; ?>
<main id="main">
    <?php include __DIR__ . '/partials/hero.php'; ?>
    <div class="sheet">
        <?php include __DIR__ . '/partials/projects.php'; ?>
        <?php include __DIR__ . '/partials/recruiter.php'; ?>
        <?php include __DIR__ . '/partials/about.php'; ?>
        <?php include __DIR__ . '/partials/experience.php'; ?>
        <?php include __DIR__ . '/partials/contact.php'; ?>
    </div>
</main>
<script>window.WIND = <?= json_encode(array_map('t', load_json('wind')), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
<script src="<?= e(root()) ?>assets/js/wind.js" defer></script>
<?php page_foot($profile);
