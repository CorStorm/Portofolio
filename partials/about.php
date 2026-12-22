<?php $paras = t($profile['about']); $lead = array_shift($paras);
$hasPhoto = !empty($profile['photo']) && is_file(__DIR__ . '/../' . $profile['photo']);
$cv = is_file(__DIR__ . '/../' . $profile['cv_file']) ? root() . $profile['cv_file'] : ''; ?>
<section id="about" class="sec wrap">
    <div class="split">
        <div>
            <h2><?= e(ui('about_title')) ?></h2>
            <?php if ($hasPhoto): ?><img class="about__photo" src="<?= e(root() . $profile['photo']) ?>" alt="<?= e($profile['name']) ?>" width="308" height="308" loading="lazy"><?php endif; ?>
        </div>
        <div>
            <p class="lead"><?= e($lead) ?></p>
            <div class="prose"><?php foreach ($paras as $para): ?><p><?= e($para) ?></p><?php endforeach; ?></div>
            <dl class="facts">
                <div><dt><?= e(ui('location')) ?></dt><dd><?= e($profile['location']) ?></dd></div>
                <div><dt><?= e(ui('languages')) ?></dt><dd><?= e(implode(', ', array_map('t', $profile['languages']))) ?></dd></div>
            </dl>
            <p class="links">
                <?php if ($cv): ?><a href="<?= e($cv) ?>" download><?= icon('download') ?><?= e(ui('cv_download')) ?></a><?php endif; ?>
                <?php if ($u = safe_url($profile['linkedin'])): ?><a href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer"><?= icon('linkedin') ?>LinkedIn</a><?php endif; ?>
                <?php if ($u = safe_url($profile['github'])): ?><a href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer"><?= icon('github') ?>GitHub</a><?php endif; ?>
            </p>
        </div>
    </div>
    <div class="split skills">
        <div>
            <h2><?= e(ui('skills_title')) ?></h2>
            <p class="note"><?= e(ui('skills_note')) ?></p>
        </div>
        <dl>
            <?php foreach ($skills as $g): ?><div><dt><?= e(t($g['title'])) ?></dt><dd><?= e(implode(', ', $g['items'])) ?></dd></div><?php endforeach; ?>
        </dl>
    </div>
</section>
