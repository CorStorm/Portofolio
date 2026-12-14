<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/demo_layout.php';
demo_head('Vacature-match', 'Plak een vacaturetekst en zie welke technologieën uit mijn skill-lijst terugkomen. Ook de dingen die ik (nog) niet heb, worden eerlijk getoond. Draait als PHP-API op een PHP-host en in je browser op GitHub Pages.');
?>
<div class="row g-4">
    <div class="col-lg-6">
        <form id="matchForm" class="glass card-pad">
            <label for="vac" class="form-label fw-semibold">Vacaturetekst</label>
            <textarea id="vac" class="form-control" rows="11" maxlength="8000" required placeholder="Plak hier de vacaturetekst..."></textarea>
            <div class="d-flex gap-2 mt-3">
                <button class="btn btn-primary rounded-pill px-4 btn-glow"><i class="bi bi-search me-2"></i>Analyseer</button>
                <button type="button" id="sample" class="btn btn-outline-secondary rounded-pill">Voorbeeld</button>
            </div>
        </form>
    </div>
    <div class="col-lg-6">
        <div class="glass card-pad h-100" id="result" aria-live="polite">
            <p class="opacity-60 mb-0">Het resultaat verschijnt hier.</p>
        </div>
    </div>
</div>
<?php demo_static_data(load_json('match_rules')); demo_foot('match.js');
