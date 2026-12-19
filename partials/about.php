<?php $paras = t($profile['about']); $lead = array_shift($paras); $edu = $education[0] ?? null;
$hasPhoto = !empty($profile['photo']) && is_file(__DIR__ . '/../' . $profile['photo']); ?>
<section id="about" class="sec">
    <div class="wrap sec__grid">
        <header class="sec__head">
            <h2><?= e(ui('about_title')) ?></h2>
            <p><?= e(ui('about_sub')) ?></p>
        </header>
        <div class="sec__body bento">
            <div class="tile tile--lead"><p class="about__lead" data-words><?= e($lead) ?></p></div>
            <?php if ($hasPhoto): ?>
                <figure class="tile tile--photo">
                    <img src="<?= e(root() . $profile['photo']) ?>" alt="<?= e($profile['name']) ?>" width="308" height="308" loading="lazy">
                    <figcaption><span><?= e($profile['location']) ?></span><strong data-clock>--:--</strong></figcaption>
                </figure>
            <?php endif; ?>
            <div class="tile tile--prose prose">
                <?php foreach ($paras as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
            </div>
            <dl class="tile tile--facts facts">
                <div><dt><?= e(ui('languages')) ?></dt><dd><?= e(implode(', ', array_map(static fn($l) => t($l), $profile['languages']))) ?></dd></div>
                <?php if ($edu): ?><div><dt><?= e(ui('education')) ?></dt><dd><?= e(t($edu['title'])) ?><span><?= e($edu['org']) ?></span></dd></div><?php endif; ?>
            </dl>
        </div>
    </div>
</section>
