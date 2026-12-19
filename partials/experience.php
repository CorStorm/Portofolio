<section id="experience" class="sec">
    <div class="wrap sec__grid">
        <header class="sec__head">
            <h2><?= e(ui('exp_title')) ?></h2>
            <p><?= e(ui('exp_sub')) ?></p>
        </header>
        <div class="sec__body">
            <h3 class="sub"><?= e(ui('work')) ?></h3>
            <ol class="timeline">
                <?php foreach ($experience as $item): ?>
                    <li class="timeline__item">
                        <time class="timeline__when"><?= e($item['period']) ?></time>
                        <div>
                            <h4 class="timeline__title<?= $item['type'] === 'dev' ? ' is-dev' : '' ?>"><?= e(t($item['title'])) ?></h4>
                            <p class="timeline__org"><?= e($item['org']) ?></p>
                            <ul class="timeline__points">
                                <?php foreach (t($item['points']) as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
            <h3 class="sub"><?= e(ui('education')) ?></h3>
            <ol class="timeline">
                <?php foreach ($education as $item): ?>
                    <li class="timeline__item">
                        <time class="timeline__when"><?= e($item['period']) ?></time>
                        <div>
                            <h4 class="timeline__title"><?= e(t($item['title'])) ?></h4>
                            <p class="timeline__org"><?= e($item['org']) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>
