<nav class="navbar navbar-expand-lg fixed-top nav-glass" id="mainNav">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#home">
            <span class="logo-dot">C</span><span><?= e($profile['name']) ?></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false" aria-label="Menu">
            <i class="bi bi-list fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link" href="#about"><?= e(ui('nav_about')) ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#skills"><?= e(ui('nav_skills')) ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#experience"><?= e(ui('nav_experience')) ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#projects"><?= e(ui('nav_projects')) ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#contact"><?= e(ui('nav_contact')) ?></a></li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-sm btn-outline-secondary rounded-pill px-3" href="<?= e(lang_url($otherLang)) ?>" hreflang="<?= e($otherLang) ?>"><?= e(strtoupper($otherLang)) ?></a>
                </li>
                <li class="nav-item ms-lg-1">
                    <button id="themeToggle" type="button" class="btn btn-sm btn-outline-secondary rounded-circle" aria-label="<?= e(ui('theme')) ?>">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>
