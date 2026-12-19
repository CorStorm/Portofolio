<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/demo_layout.php';
demo_head('Woningdashboard', 'Voorbeelddata (verzonnen, geen echte woningen) met filters, sortering en grafieken (op een PHP-host aggregeert een PHP-API, op GitHub Pages gebeurt dat in je browser). Geïnspireerd op het type werk dat ik bij Treehouse deed.');
?>
<form id="filters" class="tile filters-grid">
    <div><label class="lbl" for="fPlatform">Platform</label><select id="fPlatform" name="platform" class="control"><option value="">Alle</option></select></div>
    <div><label class="lbl" for="fCity">Stad</label><select id="fCity" name="city" class="control"><option value="">Alle</option></select></div>
    <div><label class="lbl" for="fUser">Gebruiker</label><select id="fUser" name="user" class="control"><option value="">Alle</option></select></div>
    <div><label class="lbl" for="fPrice">Max. prijs: <span id="priceOut">geen</span></label><input id="fPrice" name="max_price" type="range" min="0" max="2200" step="50" value="0"></div>
</form>
<div class="kpis" id="kpis"></div>
<div class="split">
    <section class="tile"><h2 class="panel-title">Woningen per platform</h2><div id="chartPlatform"></div></section>
    <section class="tile"><h2 class="panel-title">Woningen per gebruiker</h2><div id="chartUser"></div></section>
</div>
<section class="tile">
    <h2 class="panel-title">Woningen <span class="muted">(eerste 25, klik op een kolomkop om te sorteren)</span></h2>
    <div class="table-wrap">
        <table id="table">
            <thead><tr>
                <th data-th="platform"><button type="button" data-sort="platform">Platform</button></th>
                <th data-th="city"><button type="button" data-sort="city">Stad</button></th>
                <th>Type</th>
                <th class="num" data-th="price"><button type="button" data-sort="price">Prijs</button></th>
                <th class="num" data-th="m2"><button type="button" data-sort="m2">m²</button></th>
                <th class="num" data-th="days_ago"><button type="button" data-sort="days_ago">Dagen oud</button></th>
            </tr></thead>
            <tbody></tbody>
        </table>
    </div>
</section>
<?php demo_static_data(load_json('demo_listings')); demo_foot('dashboard.js');
