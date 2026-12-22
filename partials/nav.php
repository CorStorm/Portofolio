<?php
$otherLang = lang() === 'nl' ? 'en' : 'nl';
$navLinks = ['projects' => ui('nav_projects'), 'about' => ui('nav_about'), 'experience' => ui('nav_experience'), 'contact' => ui('nav_contact')];
$navHome ??= home_url(); // the homepage sets '' for plain #anchors
?>
<header class="nav" id="nav">
    <div class="wrap nav__in">
        <a class="nav__brand" href="<?= e($navHome ?: '#home') ?>"><?= e($profile['name']) ?></a>
        <nav class="nav__links" aria-label="<?= e(ui('palette_title')) ?>">
            <?php foreach ($navLinks as $id => $label): ?><a href="<?= e($navHome . '#' . $id) ?>"><?= e($label) ?></a><?php endforeach; ?>
        </nav>
        <div class="nav__tools">
            <button type="button" class="icon-btn nav__search" id="openPalette" aria-label="<?= e(ui('palette_hint')) ?>"><?= icon('search') ?></button>
            <a class="icon-btn" href="<?= e(lang_url($otherLang)) ?>" hreflang="<?= e($otherLang) ?>" lang="<?= e($otherLang) ?>" aria-label="<?= $otherLang === 'en' ? 'English' : 'Nederlands' ?>"><?= e(strtoupper($otherLang)) ?></a>
            <button type="button" class="icon-btn" id="themeToggle" aria-label="<?= e(ui('theme')) ?>"><span class="when-light"><?= icon('moon') ?></span><span class="when-dark"><?= icon('sun') ?></span></button>
            <button type="button" class="icon-btn nav__burger" id="menuToggle" aria-expanded="false" aria-controls="menu" aria-label="<?= e(ui('nav_menu')) ?>"><?= icon('menu') ?></button>
        </div>
    </div>
</header>
<!-- Outside the header: its backdrop-filter would trap a fixed child -->
<div class="menu" id="menu" hidden>
    <nav class="wrap" aria-label="<?= e(ui('nav_menu')) ?>">
        <?php foreach ($navLinks as $id => $label): ?><a href="<?= e($navHome . '#' . $id) ?>"><?= e($label) ?></a><?php endforeach; ?>
    </nav>
</div>
