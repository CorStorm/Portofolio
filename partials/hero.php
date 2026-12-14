<section id="home" class="min-vh-100 d-flex align-items-center hero">
    <div class="container pt-5">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7 reveal">
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="badge-pill badge-open"><span class="pulse-dot"></span><?= e(ui('open_to')) ?></span>
                    <span class="badge-pill"><i class="bi bi-geo-alt-fill"></i> <?= e($profile['location']) ?></span>
                </div>
                <p class="text-lg opacity-75 mb-1"><?= e(ui('hero_hi')) ?></p>
                <h1 class="display-3 fw-extrabold mb-2 gradient-text"><?= e($profile['name']) ?></h1>
                <h2 class="h3 fw-semibold mb-3"><?= e(t($profile['role'])) ?></h2>
                <p class="h5 font-mono text-indigo-400 mb-4" style="min-height:2rem">
                    <span id="typed" aria-live="off"></span><span class="cursor">|</span>
                </p>
                <p class="lead opacity-75 mb-4 max-w-xl"><?= e(t($profile['intro'])) ?></p>
                <div class="flex flex-wrap gap-3 mb-4">
                    <a href="#projects" class="btn btn-primary btn-lg rounded-pill px-4 btn-glow"><?= e(ui('hero_cta_projects')) ?> <i class="bi bi-arrow-right ms-1"></i></a>
                    <a href="#contact" class="btn btn-outline-secondary btn-lg rounded-pill px-4"><?= e(ui('hero_cta_contact')) ?></a>
                    <?php if ($hasCv): ?>
                        <a href="<?= e(root() . $profile['cv_file']) ?>" class="btn btn-outline-secondary btn-lg rounded-pill px-4" download><i class="bi bi-download me-1"></i><?= e(ui('cv_download')) ?></a>
                    <?php endif; ?>
                </div>
                <div class="flex gap-3 fs-4">
                    <?php if ($u = safe_url($profile['github'])): ?><a class="social" href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="bi bi-github"></i></a><?php endif; ?>
                    <?php if ($u = safe_url($profile['linkedin'])): ?><a class="social" href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                    <?php if (!empty($profile['phone'])): ?><a class="social" href="tel:<?= e(preg_replace('/[^+\d]/', '', $profile['phone'])) ?>" aria-label="Tel"><i class="bi bi-telephone-fill"></i></a><?php endif; ?>
                    <?php if (!empty($profile['email'])): ?><a class="social" href="mailto:<?= e($profile['email']) ?>" aria-label="E-mail"><i class="bi bi-envelope-fill"></i></a><?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5 reveal">
                <div class="glass profile-card">
                    <?php if (!empty($profile['photo']) && is_file(__DIR__ . '/../' . $profile['photo'])): ?>
                        <img src="<?= e(root() . $profile['photo']) ?>" alt="<?= e($profile['name']) ?>" class="avatar" width="320" height="320">
                    <?php endif; ?>
                    <ul class="facts">
                        <li><i class="bi bi-person-workspace"></i><?= e(t($profile['role'])) ?></li>
                        <li><i class="bi bi-geo-alt"></i><?= e($profile['location']) ?></li>
                        <li><i class="bi bi-translate"></i><?= e(implode(' · ', array_map(static fn($l) => t($l), $profile['languages']))) ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <a href="#about" class="scroll-hint" aria-label="Scroll"><i class="bi bi-chevron-double-down"></i></a>
</section>
