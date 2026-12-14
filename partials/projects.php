<section id="projects" class="section section-alt">
    <div class="container">
        <header class="section-head reveal">
            <h2><?= e(ui('projects_title')) ?></h2>
            <p><?= e(ui('projects_sub')) ?></p>
        </header>

        <div class="flex flex-wrap gap-2 mb-5 reveal" role="group" aria-label="Filter">
            <button type="button" class="filter-btn active" data-filter="all"><?= e(ui('filter_all')) ?></button>
            <?php foreach ($categories as $cat): ?>
                <button type="button" class="filter-btn" data-filter="<?= e($cat) ?>"><?= e(ui('filter_' . $cat)) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="row g-4" id="projectGrid">
            <?php foreach ($projects as $i => $p): ?>
                <div class="col-md-6 col-lg-4 project-item reveal" data-category="<?= e($p['category']) ?>" style="--d:<?= $i * 80 ?>ms">
                    <article class="glass project-card h-100 hover-lift d-flex flex-column">
                        <div class="project-thumb">
                            <?php if (!empty($p['image']) && is_file(__DIR__ . '/../' . $p['image'])): ?>
                                <img src="<?= e(root() . $p['image']) ?>" alt="<?= e(t($p['title'])) ?>" loading="lazy" width="1200" height="750">
                            <?php else: ?>
                                <div class="icon-box" aria-hidden="true"><i class="bi <?= e($p['icon']) ?>"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="project-body d-flex flex-column flex-grow-1">
                        <div class="text-sm font-mono mb-1 opacity-60"><?= e($p['year']) ?></div>
                        <h3 class="h5 fw-bold"><?= e(t($p['title'])) ?></h3>
                        <p class="opacity-75 text-sm flex-grow-1"><?= e(t($p['summary'])) ?></p>
                        <div class="flex flex-wrap gap-2 mb-3">
                            <?php if (!empty($p['ai'])): ?><span class="chip chip-sm" style="border-color:var(--accent-text)"><i class="bi bi-stars me-1"></i><?= e(ui('ai_badge')) ?></span><?php endif; ?>
                            <?php foreach ($p['tags'] as $tag): ?>
                                <span class="chip chip-sm"><?= e($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                        <?php if ($d = safe_demo((string) ($p['demo'] ?? ''))): ?>
                            <a class="btn btn-primary btn-sm rounded-pill px-3" href="<?= e(root() . $d) ?>"><i class="bi bi-play-fill me-1"></i><?= e(ui('demo')) ?></a>
                        <?php endif; ?>
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 js-project" data-id="<?= e($p['id']) ?>">
                            <?= e(ui('details')) ?> <i class="bi bi-arrow-up-right ms-1"></i>
                        </button>
                        </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-center text-sm opacity-60 mt-4 reveal"><?= e(ui('ai_note')) ?></p>
    </div>
</section>
