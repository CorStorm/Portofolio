<section id="experience" class="section">
    <div class="container">
        <header class="section-head reveal">
            <h2><?= e(ui('exp_title')) ?></h2>
            <p><?= e(ui('exp_sub')) ?></p>
        </header>
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7">
                <h3 class="h5 fw-bold mb-4 reveal"><i class="bi bi-briefcase-fill me-2 text-indigo-400"></i><?= e(ui('work')) ?></h3>
                <ol class="timeline list-unstyled">
                    <?php foreach ($experience as $item): ?>
                        <li class="timeline-item reveal">
                            <span class="timeline-dot <?= $item['type'] === 'dev' ? 'is-dev' : '' ?>"></span>
                            <div class="glass card-pad">
                                <div class="text-sm font-mono text-indigo-400"><?= e($item['period']) ?></div>
                                <h4 class="h6 fw-bold mt-1 mb-0"><?= e(t($item['title'])) ?></h4>
                                <div class="opacity-75 text-sm mb-2"><?= e($item['org']) ?></div>
                                <ul class="mb-0 ps-3 text-sm opacity-90">
                                    <?php foreach (t($item['points']) as $p): ?>
                                        <li class="mb-1"><?= e($p) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
            <div class="col-lg-5">
                <h3 class="h5 fw-bold mb-4 reveal"><i class="bi bi-mortarboard-fill me-2 text-indigo-400"></i><?= e(ui('education')) ?></h3>
                <ol class="timeline list-unstyled">
                    <?php foreach ($education as $item): ?>
                        <li class="timeline-item reveal">
                            <span class="timeline-dot"></span>
                            <div class="glass card-pad">
                                <div class="text-sm font-mono text-indigo-400"><?= e($item['period']) ?></div>
                                <h4 class="h6 fw-bold mt-1 mb-0"><?= e(t($item['title'])) ?></h4>
                                <div class="opacity-75 text-sm"><?= e($item['org']) ?></div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </div>
</section>
