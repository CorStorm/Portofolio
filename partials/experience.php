<section id="experience" class="sec wrap split">
    <h2><?= e(ui('exp_title')) ?></h2>
    <div>
        <?php foreach ([ui('work') => $experience, ui('education') => $education] as $heading => $items): ?>
            <h3 class="sub"><?= e($heading) ?></h3>
            <ol class="timeline">
                <?php foreach ($items as $item): ?>
                    <li>
                        <span class="timeline__when"><?= e($item['period']) ?></span>
                        <div>
                            <h4><?= e(t($item['title'])) ?></h4>
                            <p><?= e($item['org']) ?></p>
                            <?php if (!empty($item['points'])): ?><ul><?php foreach (t($item['points']) as $point): ?><li><?= e($point) ?></li><?php endforeach; ?></ul><?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endforeach; ?>
    </div>
</section>
