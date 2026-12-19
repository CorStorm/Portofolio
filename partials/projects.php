<section id="projects" class="sec">
    <div class="wrap sec__grid">
        <header class="sec__head">
            <h2><?= e(ui('projects_title')) ?></h2>
            <p><?= e(ui('projects_sub')) ?></p>
        </header>
        <div class="sec__body">
            <div class="filters" role="group" aria-label="Filter">
                <button type="button" class="filter is-active" data-filter="all" aria-pressed="true"><?= e(ui('filter_all')) ?></button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="filter" data-filter="<?= e($cat) ?>" aria-pressed="false"><?= e(ui('filter_' . $cat)) ?></button>
                <?php endforeach; ?>
            </div>

            <ul class="projects" id="projectGrid">
                <?php foreach ($projects as $p):
                    $img = (!empty($p['image']) && is_file(__DIR__ . '/../' . $p['image'])) ? root() . $p['image'] : '';
                    $demo = safe_demo((string) ($p['demo'] ?? '')); ?>
                    <li class="proj" data-category="<?= e($p['category']) ?>"<?= $img ? ' data-img="' . e($img) . '"' : '' ?>>
                        <?php if ($img): ?><img class="proj__thumb" src="<?= e($img) ?>" alt="" loading="lazy" width="1200" height="750"><?php endif; ?>
                        <span class="proj__year"><?= e($p['year']) ?></span>
                        <div class="proj__main">
                            <h3><button type="button" class="proj__title js-project" data-id="<?= e($p['id']) ?>"><?= e(t($p['title'])) ?><?= icon('arrow-up-right') ?></button></h3>
                            <p class="proj__sum"><?= e(t($p['summary'])) ?></p>
                            <ul class="tags">
                                <?php if (!empty($p['ai'])): ?><li class="tag tag--ai"><?= e(ui('ai_badge')) ?></li><?php endif; ?>
                                <?php foreach ($p['tags'] as $tag): ?><li class="tag"><?= e($tag) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                        <?php if ($demo): ?>
                            <a class="proj__demo btn btn--line" href="<?= e(root() . $demo) ?>"><?= e(ui('demo')) ?><?= icon('arrow-up-right') ?></a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="note"><?= e(ui('ai_note')) ?></p>
        </div>
    </div>
</section>
<div class="peek" id="peek" aria-hidden="true"><img alt="" width="1200" height="750"></div>
