<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/demo_layout.php';
demo_head('Kanban-bord', 'Taken slepen tussen kolommen. Op een PHP-host draait dit op een PHP-API, op GitHub Pages in je eigen browser (localStorage). Jouw bord blijft alleen van jou.');
$cols = ['todo' => ['Te doen', 'bi-circle'], 'doing' => ['Bezig', 'bi-arrow-repeat'], 'done' => ['Klaar', 'bi-check-circle-fill']];
?>
<div class="d-flex justify-content-end mb-3">
    <button class="btn btn-outline-secondary btn-sm rounded-pill" id="reset"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
</div>
<div class="row g-4" id="board">
    <?php foreach ($cols as $key => [$label, $icon]): ?>
        <div class="col-md-4">
            <section class="glass card-pad kb-col h-100" data-col="<?= e($key) ?>" aria-label="<?= e($label) ?>">
                <h2 class="h6 fw-bold mb-3"><i class="bi <?= e($icon) ?> me-2 text-indigo-400"></i><?= e($label) ?> <span class="chip chip-sm ms-1" data-count>0</span></h2>
                <ul class="list-unstyled kb-list mb-3" data-list></ul>
                <form class="d-flex gap-2 kb-add">
                    <input class="form-control form-control-sm" name="text" maxlength="120" placeholder="Nieuwe taak..." aria-label="Nieuwe taak in <?= e($label) ?>" required>
                    <button class="btn btn-primary btn-sm" aria-label="Toevoegen"><i class="bi bi-plus-lg"></i></button>
                </form>
            </section>
        </div>
    <?php endforeach; ?>
</div>
<p class="text-sm opacity-60 mt-4">Tip: sleep een kaart naar een andere kolom, of gebruik de pijltjes-knoppen (toetsenbord-vriendelijk).</p>
<style>
    .kb-list { min-height: 60px; display: grid; gap: .6rem; }
    .kb-card { padding: .7rem .8rem; border-radius: .8rem; background: var(--surface-2); border: 1px solid var(--border); display: flex; gap: .5rem; align-items: center; cursor: grab; }
    .kb-card.dragging { opacity: .4; }
    .kb-col.over { border-color: var(--accent); box-shadow: 0 0 0 3px color-mix(in srgb, var(--accent) 30%, transparent); }
    .kb-card .txt { flex: 1; word-break: break-word; }
    .kb-card button { border: 0; background: none; color: inherit; opacity: .55; padding: .1rem .3rem; }
    .kb-card button:hover { opacity: 1; }
</style>
<?php demo_static_data(load_json('demo_kanban')); demo_foot('kanban.js');
