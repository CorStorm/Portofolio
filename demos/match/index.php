<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/demo_layout.php';
demo_head('Vacature-match', 'Plak een vacaturetekst en zie welke technologieën uit mijn skill-lijst terugkomen. Ook de dingen die ik (nog) niet heb, worden eerlijk getoond. Draait als PHP-API op een PHP-host en in je browser op GitHub Pages.');
?>
<div class="split">
    <form id="matchForm" class="tile">
        <label for="vac" class="lbl">Vacaturetekst</label>
        <textarea id="vac" class="control" rows="11" maxlength="8000" required placeholder="Plak hier de vacaturetekst..."></textarea>
        <div class="row">
            <button class="btn btn--accent"><?= icon('search') ?>Analyseer</button>
            <button type="button" id="sample" class="btn btn--line">Voorbeeld</button>
        </div>
    </form>
    <div class="tile result" id="result" aria-live="polite">
        <p class="muted">Het resultaat verschijnt hier.</p>
    </div>
</div>
<?php demo_static_data(load_json('match_rules')); demo_foot('match.js');
