<?php $paras = t($profile['about']); $lead = array_shift($paras); $edu = $education[0] ?? null; ?>
<section id="about" class="sec">
    <div class="wrap sec__grid">
        <header class="sec__head">
            <h2><?= e(ui('about_title')) ?></h2>
            <p><?= e(ui('about_sub')) ?></p>
        </header>
        <div class="sec__body">
            <p class="about__lead"><?= e($lead) ?></p>
            <div class="about__cols">
                <div class="prose">
                    <?php foreach ($paras as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
                </div>
                <dl class="facts">
                    <div><dt><?= e(ui('location')) ?></dt><dd><?= e($profile['location']) ?></dd></div>
                    <div><dt><?= e(ui('languages')) ?></dt><dd><?= e(implode(', ', array_map(static fn($l) => t($l), $profile['languages']))) ?></dd></div>
                    <?php if ($edu): ?><div><dt><?= e(ui('education')) ?></dt><dd><?= e(t($edu['title'])) ?><span><?= e($edu['org']) ?></span></dd></div><?php endif; ?>
                    <div><dt><?= e(ui('status')) ?></dt><dd><?= e(ui('open_to')) ?></dd></div>
                </dl>
            </div>
        </div>
    </div>
</section>
