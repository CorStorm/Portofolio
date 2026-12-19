<section id="home" class="hero">
    <canvas id="field" class="hero__field" aria-hidden="true"></canvas>
    <div class="wrap hero__wrap">
        <p class="status hero__in"><span class="status__dot" aria-hidden="true"></span><?= e(ui('open_to')) ?></p>
        <h1 class="hero__name" aria-label="<?= e($profile['name']) ?>">
            <?php foreach (explode(' ', $profile['name']) as $word): ?>
                <span class="hero__line" aria-hidden="true"><span class="hero__word"><?php foreach (mb_str_split($word) as $ch): ?><span class="ch"><?= e($ch) ?></span><?php endforeach; ?></span></span>
            <?php endforeach; ?>
        </h1>
        <div class="hero__row">
            <div class="hero__text hero__in">
                <p class="hero__role"><?= e(t($profile['role'])) ?></p>
                <p class="hero__intro"><?= e(t($profile['intro'])) ?></p>
                <div class="hero__cta">
                    <a href="#projects" class="btn btn--accent magnetic"><?= e(ui('hero_cta_projects')) ?><?= icon('arrow-right') ?></a>
                    <a href="#contact" class="btn btn--line"><?= e(ui('hero_cta_contact')) ?></a>
                </div>
                <div class="hero__links">
                    <?php if ($hasCv): ?><a href="<?= e(root() . $profile['cv_file']) ?>" download><?= icon('download') ?><?= e(ui('cv_download')) ?></a><?php endif; ?>
                    <?php if ($u = safe_url($profile['linkedin'])): ?><a href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer"><?= icon('linkedin') ?>LinkedIn</a><?php endif; ?>
                    <?php if ($u = safe_url($profile['github'])): ?><a href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer"><?= icon('github') ?>GitHub</a><?php endif; ?>
                </div>
            </div>
            <p class="hero__meta hero__in"><span><?= e($profile['location']) ?></span><strong data-clock>--:--</strong></p>
        </div>
    </div>
</section>
