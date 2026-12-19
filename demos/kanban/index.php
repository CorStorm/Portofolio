<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/demo_layout.php';
demo_head('Kanban-bord', 'Taken slepen tussen kolommen. Op een PHP-host draait dit op een PHP-API, op GitHub Pages in je eigen browser (localStorage). Jouw bord blijft alleen van jou.');
$cols = ['todo' => 'Te doen', 'doing' => 'Bezig', 'done' => 'Klaar'];
?>
<div class="toolbar">
    <p class="muted">Sleep een kaart naar een andere kolom, of gebruik de pijltjes (werkt ook met toetsenbord).</p>
    <button type="button" class="btn btn--line btn--sm" id="reset"><?= icon('rotate-ccw') ?>Reset</button>
</div>
<div class="kb-board" id="board">
    <?php foreach ($cols as $key => $label): ?>
        <section class="tile kb-col" data-col="<?= e($key) ?>" aria-label="<?= e($label) ?>">
            <h2 class="kb-col__title"><?= e($label) ?> <span class="tag" data-count>0</span></h2>
            <ul class="kb-list" data-list></ul>
            <form class="kb-add">
                <input class="control" name="text" maxlength="120" placeholder="Nieuwe taak..." aria-label="Nieuwe taak in <?= e($label) ?>" required>
                <button class="btn btn--accent btn--icon" aria-label="Toevoegen"><?= icon('plus') ?></button>
            </form>
        </section>
    <?php endforeach; ?>
</div>
<?php demo_static_data(load_json('demo_kanban')); demo_foot('kanban.js');
