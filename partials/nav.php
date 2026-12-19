<header class="nav" id="nav">
    <div class="wrap nav__in">
        <a class="nav__brand" href="#home"><?= e($profile['name']) ?></a>
        <nav class="nav__links" aria-label="<?= e(ui('palette_title')) ?>">
            <a href="#about"><?= e(ui('nav_about')) ?></a>
            <a href="#skills"><?= e(ui('nav_skills')) ?></a>
            <a href="#experience"><?= e(ui('nav_experience')) ?></a>
            <a href="#projects"><?= e(ui('nav_projects')) ?></a>
            <a href="#contact"><?= e(ui('nav_contact')) ?></a>
        </nav>
        <div class="nav__tools">
            <button type="button" class="kbd-btn" id="openPalette" aria-label="<?= e(ui('palette_title')) ?>"><?= icon('search') ?><kbd>Ctrl K</kbd></button>
            <a class="pill-btn" href="<?= e(lang_url($otherLang)) ?>" hreflang="<?= e($otherLang) ?>" lang="<?= e($otherLang) ?>"><?= e(strtoupper($otherLang)) ?></a>
            <button type="button" class="icon-btn" id="themeToggle" aria-label="<?= e(ui('theme')) ?>"><span class="when-light"><?= icon('moon') ?></span><span class="when-dark"><?= icon('sun') ?></span></button>
            <button type="button" class="icon-btn nav__burger" id="menuToggle" aria-expanded="false" aria-controls="menu" aria-label="<?= e(ui('nav_menu')) ?>"><?= icon('menu') ?></button>
        </div>
    </div>
    <div class="menu" id="menu" hidden>
        <nav class="wrap" aria-label="<?= e(ui('nav_menu')) ?>">
            <a href="#about"><?= e(ui('nav_about')) ?></a>
            <a href="#skills"><?= e(ui('nav_skills')) ?></a>
            <a href="#experience"><?= e(ui('nav_experience')) ?></a>
            <a href="#projects"><?= e(ui('nav_projects')) ?></a>
            <a href="#contact"><?= e(ui('nav_contact')) ?></a>
        </nav>
    </div>
</header>
