<section id="about" class="section">
    <div class="container">
        <header class="section-head reveal">
            <h2><?= e(ui('about_title')) ?></h2>
            <p><?= e(ui('about_sub')) ?></p>
        </header>
        <div class="row g-4 align-items-start">
            <div class="col-lg-7 reveal">
                <?php foreach (t($profile['about']) as $para): ?>
                    <p class="mb-3 fs-6 opacity-90"><?= e($para) ?></p>
                <?php endforeach; ?>
                <div class="flex flex-wrap gap-4 mt-4">
                    <div>
                        <div class="text-xs uppercase tracking-wider opacity-60 mb-1"><?= e(ui('languages')) ?></div>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($profile['languages'] as $l): ?>
                                <span class="chip"><?= e(t($l)) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wider opacity-60 mb-1"><?= e(ui('location')) ?></div>
                        <span class="chip"><i class="bi bi-geo-alt me-1"></i><?= e($profile['location']) ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <?php foreach ($profile['stats'] as $i => $s): ?>
                        <div class="col-6 reveal" style="--d:<?= $i * 80 ?>ms">
                            <div class="stat glass">
                                <div class="stat-num" data-count="<?= (int) $s['value'] ?>">0</div>
                                <div class="stat-label"><?= e(t($s['label'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
