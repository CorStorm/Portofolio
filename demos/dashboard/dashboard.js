(() => {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const form = $('#filters');
    const state = { sort: 'days_ago', dir: 'asc' };
    let optionsFilled = false;
    const eur = n => new Intl.NumberFormat('nl-NL', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(n);

    const cell = (text, cls = '') => { const td = document.createElement('td'); td.textContent = text; td.className = cls; return td; };

    function fillOptions(opts) {
        ['platform', 'city', 'user'].forEach(k => {
            const sel = form.elements[k];
            opts[k].forEach(v => sel.append(new Option(v, v)));
        });
        optionsFilled = true;
    }

    function bars(el, data) {
        const max = Math.max(1, ...Object.values(data));
        const rows = Object.entries(data).map(([name, n]) => {
            const row = document.createElement('div');
            row.className = 'bar-row';
            const label = document.createElement('span'); label.textContent = name;
            const track = document.createElement('div'); track.className = 'bar-track';
            const fill = document.createElement('div'); fill.className = 'bar-fill';
            track.append(fill);
            const num = document.createElement('span'); num.className = 'num'; num.textContent = n;
            row.append(label, track, num);
            requestAnimationFrame(() => { fill.style.width = (n / max * 100) + '%'; });
            return row;
        });
        el.replaceChildren(...rows);
    }

    function kpis(k) {
        const items = [['Woningen', k.total], ['Gem. prijs', eur(k.avg_price)], ['Gem. oppervlak', k.avg_m2 + ' m²'], ['Nieuw (7 dagen)', k.new_week]];
        $('#kpis').replaceChildren(...items.map(([label, val]) => {
            const tile = document.createElement('div'); tile.className = 'tile kpi';
            const num = document.createElement('strong'); num.textContent = val;
            const lbl = document.createElement('span'); lbl.textContent = label;
            tile.append(num, lbl);
            return tile;
        }));
    }

    const STATIC = !!(window.DEMO && window.DEMO.static);

    /* Static mode (GitHub Pages, no PHP): same filtering/aggregation as api.php, done in the browser */
    function localQuery(p) {
        const all = window.DEMO.data;
        const platform = p.get('platform') || '', city = p.get('city') || '', user = p.get('user') || '', max = +p.get('max_price') || 0;
        const keys = ['price', 'm2', 'days_ago', 'city', 'platform'];
        const sort = keys.includes(p.get('sort')) ? p.get('sort') : 'days_ago';
        const dir = p.get('dir') === 'desc' ? -1 : 1;
        const rows = all.filter(l => (!platform || l.platform === platform) && (!city || l.city === city) && (!user || l.user === user) && (max <= 0 || l.price <= max))
            .sort((a, b) => dir * (a[sort] < b[sort] ? -1 : a[sort] > b[sort] ? 1 : 0));
        const group = key => Object.fromEntries(Object.entries(rows.reduce((o, r) => (o[r[key]] = (o[r[key]] || 0) + 1, o), {})).sort((a, b) => b[1] - a[1]));
        const uniq = key => [...new Set(all.map(l => l[key]))];
        const n = rows.length, avg = key => n ? Math.round(rows.reduce((s, r) => s + r[key], 0) / n) : 0;
        return {
            options: { platform: uniq('platform'), city: uniq('city'), user: uniq('user') },
            kpi: { total: n, avg_price: avg('price'), avg_m2: avg('m2'), new_week: rows.filter(l => l.days_ago <= 7).length },
            by_platform: group('platform'), by_user: group('user'), listings: rows.slice(0, 25),
        };
    }

    async function load() {
        const params = new URLSearchParams(new FormData(form));
        params.set('sort', state.sort); params.set('dir', state.dir);
        const d = STATIC ? localQuery(params) : await (await fetch('api.php?' + params)).json();
        if (!optionsFilled) fillOptions(d.options);
        kpis(d.kpi);
        bars($('#chartPlatform'), d.by_platform);
        bars($('#chartUser'), d.by_user);
        $('#table tbody').replaceChildren(...d.listings.map(l => {
            const tr = document.createElement('tr');
            tr.append(cell(l.platform), cell(l.city), cell(l.type), cell(eur(l.price), 'num'), cell(l.m2, 'num'), cell(l.days_ago, 'num'));
            return tr;
        }));
        if (!d.listings.length) $('#table tbody').innerHTML = '<tr><td colspan="6" class="empty">Geen resultaten</td></tr>';
    }

    form.addEventListener('input', () => {
        const v = +form.elements.max_price.value;
        $('#priceOut').textContent = v ? eur(v) : 'geen';
        load();
    });
    const markSort = () => document.querySelectorAll('th[data-th]').forEach(th => {
        if (th.dataset.th === state.sort) th.setAttribute('aria-sort', state.dir === 'asc' ? 'ascending' : 'descending');
        else th.removeAttribute('aria-sort');
    });
    document.querySelectorAll('button[data-sort]').forEach(btn => btn.addEventListener('click', () => {
        const k = btn.dataset.sort;
        state.dir = state.sort === k && state.dir === 'asc' ? 'desc' : 'asc';
        state.sort = k;
        markSort();
        load();
    }));
    markSort();
    load();
})();
