(() => {
    'use strict';
    const $ = s => document.querySelector(s);
    const out = $('#result');
    const SAMPLE = 'Wij zoeken een Junior Full-stack Developer. Je werkt met PHP, MySQL en JavaScript, React voor de frontend en Git. Kennis van TypeScript, Docker en Agile werken is een plus.';

    const chips = (list, cls) => {
        const wrap = document.createElement('div');
        wrap.className = 'tags';
        list.forEach(t => { const s = document.createElement('span'); s.className = 'tag ' + cls; s.textContent = t; wrap.append(s); });
        return wrap;
    };
    const block = (title, node) => {
        const h = document.createElement('div');
        h.className = 'lbl';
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
            score.className = 'score';
            score.textContent = d.score === null ? '-' : d.score + '%';
            const lbl = document.createElement('div');
            lbl.className = 'muted';
            lbl.textContent = d.score === null ? 'Geen bekende technologieën gevonden in de tekst.' : 'van de herkende technologieën uit de vacature heb ik ervaring mee';
            out.append(score, lbl);
            if (d.matched.length) block('Dit heb ik', chips(d.matched, 'tag--hit'));
            if (d.missing.length) block('Hier ben ik nog niet sterk in (leergierig!)', chips(d.missing, 'tag--miss'));
        } catch {
            out.textContent = 'Plak minimaal 20 tekens en probeer het opnieuw.';
        }
    });

    // Text pasted on the homepage arrives through sessionStorage: analyse it right away
    let pasted = '';
    try { pasted = sessionStorage.getItem('vacancy') || ''; sessionStorage.removeItem('vacancy'); } catch (e) { /* storage blocked */ }
    if (pasted) { $('#vac').value = pasted; $('#matchForm').requestSubmit(); }
})();
