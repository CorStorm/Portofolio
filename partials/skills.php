<section id="skills" class="sec">
    <div class="wrap sec__grid">
        <header class="sec__head">
            <h2><?= e(ui('skills_title')) ?></h2>
            <p><?= e(ui('skills_sub')) ?></p>
        </header>
        <div class="sec__body">
            <div class="skills">
                <?php foreach ($skills as $g): ?>
                    <section class="tile skills__group">
                        <h3><?= e(t($g['title'])) ?></h3>
                        <ul>
                            <?php foreach ($g['items'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
                        </ul>
                    </section>
                <?php endforeach; ?>
            </div>
            <p class="note"><?= e(ui('skills_note')) ?></p>
        </div>
    </div>
</section>
