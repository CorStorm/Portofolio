<section id="home" class="hero">
    <div class="wrap">
        <p class="status hero__in"><span class="status__dot" aria-hidden="true"></span><?= e(ui('open_to')) ?></p>
        <h1 class="hero__name" aria-label="<?= e($profile['name']) ?>">
            <?php foreach (explode(' ', $profile['name']) as $word): ?>
                <span class="hero__line" aria-hidden="true"><span><?= e($word) ?></span></span>
            <?php endforeach; ?>
        </h1>
        <div class="hero__row">
            <div class="hero__text hero__in">
                <p class="hero__role"><?= e(t($profile['role'])) ?></p>
                <p class="hero__intro"><?= e(t($profile['intro'])) ?></p>
                <div class="hero__cta">
                    <a href="#projects" class="btn btn--accent"><?= e(ui('hero_cta_projects')) ?><?= icon('arrow-right') ?></a>
                    <a href="#contact" class="btn btn--line"><?= e(ui('hero_cta_contact')) ?></a>
                </div>
                <div class="hero__links">
                    <?php if ($hasCv): ?><a href="<?= e(root() . $profile['cv_file']) ?>" download><?= icon('download') ?><?= e(ui('cv_download')) ?></a><?php endif; ?>
                    <?php if ($u = safe_url($profile['linkedin'])): ?><a href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer"><?= icon('linkedin') ?>LinkedIn</a><?php endif; ?>
                    <?php if ($u = safe_url($profile['github'])): ?><a href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer"><?= icon('github') ?>GitHub</a><?php endif; ?>
                </div>
            </div>
            <?php if (!empty($profile['photo']) && is_file(__DIR__ . '/../' . $profile['photo'])): ?>
                <figure class="hero__photo hero__in">
                    <img src="<?= e(root() . $profile['photo']) ?>" alt="<?= e($profile['name']) ?>" width="640" height="800" fetchpriority="high">
                </figure>
            <?php endif; ?>
        </div>
    </div>
</section>
