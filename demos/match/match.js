(() => {
    'use strict';
    const $ = s => document.querySelector(s);
    const out = $('#result');
    const SAMPLE = 'Wij zoeken een Junior Full-stack Developer. Je werkt met PHP, MySQL en JavaScript, React voor de frontend en Git. Kennis van TypeScript, Docker en Agile werken is een plus.';

    const chips = (list, cls) => {
        const wrap = document.createElement('div');
        wrap.className = 'flex flex-wrap gap-2';
        list.forEach(t => { const s = document.createElement('span'); s.className = 'chip ' + cls; s.textContent = t; wrap.append(s); });
        return wrap;
    };
    const block = (title, node) => {
        const h = document.createElement('div');
        h.className = 'text-xs uppercase tracking-wider opacity-60 mt-4 mb-2';
        h.textContent = title;
        out.append(h, node);
    };

    const STATIC = !!(window.DEMO && window.DEMO.static);
    // Static mode (GitHub Pages, no PHP): same matching as api.php, done in the browser
    function localMatch(raw) {
        const text = raw.trim().toLowerCase();
        if (text.length < 20 || text.length > 8000) return null;
        const { aliases, gaps } = window.DEMO.data;
        const has = w => new RegExp('(?<![\\p{L}\\p{N}])' + w.replace(/[.*+?^${}()|[\]\\\/]/g, '\\$&') + '(?![\\p{L}\\p{N}])', 'u').test(text);
        const matched = Object.keys(aliases).filter(skill => aliases[skill].some(has));
        const missing = gaps.filter(g => has(g.toLowerCase()));
        const total = matched.length + missing.length;
        return { ok: true, matched, missing, score: total ? Math.round(matched.length / total * 100) : null };
    }

    $('#sample').addEventListener('click', () => { $('#vac').value = SAMPLE; });

    $('#matchForm').addEventListener('submit', async e => {
        e.preventDefault();
        out.textContent = '...';
        try {
            let d;
            if (STATIC) {
                d = localMatch($('#vac').value);
            } else {
                const res = await fetch('api.php', {
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' },
                    body: JSON.stringify({ text: $('#vac').value }),
                });
                d = await res.json();
                if (!res.ok) d = null;
            }
            if (!d || !d.ok) throw new Error();
            out.replaceChildren();
            const score = document.createElement('div');
            score.className = 'stat-num';
            score.textContent = d.score === null ? '-' : d.score + '%';
            const lbl = document.createElement('div');
            lbl.className = 'opacity-70 text-sm';
            lbl.textContent = d.score === null ? 'Geen bekende technologieën gevonden in de tekst.' : 'van de herkende technologieën uit de vacature heb ik ervaring mee';
            out.append(score, lbl);
            if (d.matched.length) block('Dit heb ik', chips(d.matched, ''));
            if (d.missing.length) block('Hier ben ik nog niet sterk in (leergierig!)', chips(d.missing, 'opacity-60'));
        } catch {
            out.textContent = 'Plak minimaal 20 tekens en probeer het opnieuw.';
        }
    });
})();
