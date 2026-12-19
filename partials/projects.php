<section id="projects" class="sec">
    <div class="wrap">
        <header class="sec__top">
            <div>
                <h2><?= e(ui('projects_title')) ?></h2>
                <p><?= e(ui('projects_sub')) ?></p>
            </div>
            <div class="filters" role="group" aria-label="Filter">
                <button type="button" class="filter is-active" data-filter="all" aria-pressed="true"><?= e(ui('filter_all')) ?></button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="filter" data-filter="<?= e($cat) ?>" aria-pressed="false"><?= e(ui('filter_' . $cat)) ?></button>
                <?php endforeach; ?>
            </div>
        </header>

        <ol class="stack" id="projectGrid">
            <?php foreach ($projects as $i => $p):
                $img = (!empty($p['image']) && is_file(__DIR__ . '/../' . $p['image'])) ? root() . $p['image'] : '';
                $demo = safe_demo((string) ($p['demo'] ?? '')); ?>
                <li class="card" data-category="<?= e($p['category']) ?>" style="--i:<?= (int) $i ?>">
                    <div class="card__text">
                        <p class="card__meta"><span><?= e($p['year']) ?></span><?php if (!empty($p['ai'])): ?><span class="tag tag--ai"><?= e(ui('ai_badge')) ?></span><?php endif; ?></p>
                        <h3 class="card__title"><?= e(t($p['title'])) ?></h3>
                        <p class="card__sum"><?= e(t($p['summary'])) ?></p>
                        <ul class="tags">
                            <?php foreach ($p['tags'] as $tag): ?><li class="tag"><?= e($tag) ?></li><?php endforeach; ?>
                        </ul>
                        <div class="card__acts">
                            <?php if ($demo): ?><a class="btn btn--accent magnetic" href="<?= e(root() . $demo) ?>"><?= e(ui('demo')) ?><?= icon('arrow-up-right') ?></a><?php endif; ?>
                            <button type="button" class="btn btn--line js-project" data-id="<?= e($p['id']) ?>"><?= e(ui('details')) ?></button>
                        </div>
                    </div>
                    <div class="card__visual">
                        <?php if ($img): ?>
                            <figure class="frame">
                                <div class="frame__bar" aria-hidden="true"><i></i><i></i><i></i></div>
                                <img src="<?= e($img) ?>" alt="<?= e(t($p['title'])) ?>" loading="lazy" width="1200" height="750">
                            </figure>
                        <?php else: ?>
                            <div class="blank" aria-hidden="true"><?php foreach (array_slice($p['tags'], 0, 3) as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
        <p class="note"><?= e(ui('ai_note')) ?></p>
    </div>
</section>
