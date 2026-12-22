<?php
$sources = ['Huurwoningen', 'Pararius', 'Rent a Roof', 'Immomio', 'Toitpourtoit'];
/** One card on the homepage; the picture morphs into the project page (view transition). */
$card = static function (array $p, string $class): void { ?>
    <a class="work <?= $class ?>" href="<?= e(project_url($p['id'])) ?>">
        <span class="work__shot"><img src="<?= e(root() . $p['image']) ?>" alt="" <?= getimagesize(__DIR__ . '/../' . $p['image'])[3] ?> loading="lazy" style="view-transition-name:shot-<?= e($p['id']) ?>"></span>
        <h3><?= e(t($p['title'])) ?></h3>
        <p><?= e(t($p['summary'])) ?></p>
    </a>
<?php };
?>
<section id="projects" class="sec wrap">
    <h2 class="display"><?= e(ui('projects_title')) ?></h2>

    <article class="flow">
        <div class="flow__text">
            <h3><?= e(ui('flow_title')) ?></h3>
            <p><?= e(t($projects['woning-scraper']['summary'])) ?> <?= e(t($projects['woning-scraper']['description'])) ?></p>
            <p><?= e(t($projects['twig-dashboard']['description'])) ?></p>
        </div>
        <div class="flow__map" role="img" aria-label="<?= e(ui('flow_alt')) ?>">
            <ul><?php foreach ($sources as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul>
            <svg viewBox="0 0 200 300" preserveAspectRatio="none" aria-hidden="true"><?php foreach ([30, 90, 150, 210, 270] as $y): ?><path d="M0 <?= $y ?>C110 <?= $y ?> 90 150 200 150" pathLength="100"/><?php endforeach; ?></svg>
            <strong>Scraper</strong>
            <svg class="flow__one" viewBox="0 0 200 300" preserveAspectRatio="none" aria-hidden="true"><path d="M0 150H200" pathLength="100"/></svg>
            <strong>Dashboard<span><?= e(ui('flow_users')) ?></span></strong>
        </div>
    </article>

    <div class="works">
        <?php $card($projects['woning-dashboard-demo'], 'work--wide'); $card($projects['vacature-match'], 'work--left'); $card($projects['kanban-bord'], 'work--right'); $card($projects['portfolio-site'], 'work--wide'); ?>
    </div>
    <p class="note"><?= e(ui('ai_note')) ?></p>
</section>
