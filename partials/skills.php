<section id="skills" class="section section-alt">
    <div class="container">
        <header class="section-head reveal">
            <h2><?= e(ui('skills_title')) ?></h2>
            <p><?= e(ui('skills_sub')) ?></p>
        </header>
        <div class="row g-4">
            <?php foreach ($skills as $i => $group): ?>
                <div class="col-md-6 col-lg-4 reveal" style="--d:<?= $i * 100 ?>ms">
                    <div class="glass card-pad h-100 hover-lift">
                        <div class="icon-box mb-3"><i class="bi <?= e($group['icon']) ?>"></i></div>
                        <h3 class="h5 fw-bold mb-3"><?= e(t($group['title'])) ?></h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($group['items'] as $item): ?>
                                <span class="chip chip-hover"><?= e($item) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-center text-sm opacity-60 mt-4 reveal"><?= e(ui('skills_note')) ?></p>
    </div>
</section>
