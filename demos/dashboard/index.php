<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/demo_layout.php';
demo_head('Woningdashboard', 'Voorbeelddata (verzonnen, geen echte woningen) met filters, sortering en grafieken (op een PHP-host aggregeert een PHP-API, op GitHub Pages gebeurt dat in je browser). Geïnspireerd op het type werk dat ik bij Treehouse deed.');
?>
<div class="glass card-pad mb-4">
    <form id="filters" class="row g-2 align-items-end">
        <div class="col-6 col-md"><label class="form-label small mb-1" for="fPlatform">Platform</label><select id="fPlatform" name="platform" class="form-select form-select-sm"><option value="">Alle</option></select></div>
        <div class="col-6 col-md"><label class="form-label small mb-1" for="fCity">Stad</label><select id="fCity" name="city" class="form-select form-select-sm"><option value="">Alle</option></select></div>
        <div class="col-6 col-md"><label class="form-label small mb-1" for="fUser">Gebruiker</label><select id="fUser" name="user" class="form-select form-select-sm"><option value="">Alle</option></select></div>
        <div class="col-6 col-md"><label class="form-label small mb-1" for="fPrice">Max. prijs: <span id="priceOut">geen</span></label><input id="fPrice" name="max_price" type="range" min="0" max="2200" step="50" value="0" class="form-range"></div>
    </form>
</div>
<div class="row g-3 mb-4" id="kpis"></div>
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="glass card-pad h-100"><h2 class="h6 fw-bold mb-3">Woningen per platform</h2><div id="chartPlatform"></div></div></div>
    <div class="col-lg-6"><div class="glass card-pad h-100"><h2 class="h6 fw-bold mb-3">Woningen per gebruiker</h2><div id="chartUser"></div></div></div>
</div>
<div class="glass card-pad">
    <h2 class="h6 fw-bold mb-3">Woningen <span class="opacity-60 fw-normal">(eerste 25, klik op een kolomkop om te sorteren)</span></h2>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="table">
            <thead><tr>
                <th data-sort="platform" role="button">Platform</th><th data-sort="city" role="button">Stad</th><th>Type</th>
                <th data-sort="price" role="button" class="text-end">Prijs</th><th data-sort="m2" role="button" class="text-end">m²</th><th data-sort="days_ago" role="button" class="text-end">Dagen oud</th>
            </tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>
<style>th[data-sort]:hover { color: var(--accent); } .bar-row { display:grid; grid-template-columns: 110px 1fr 34px; gap:.6rem; align-items:center; margin-bottom:.55rem; font-size:.85rem; }
.bar-track { background: var(--surface-2); border-radius: 99px; height: 12px; overflow: hidden; } .bar-fill { height: 100%; border-radius: 99px; background: var(--accent); transition: width .6s; width: 0; }</style>
<?php demo_static_data(load_json('demo_listings')); demo_foot('dashboard.js');
