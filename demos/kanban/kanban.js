(() => {
    'use strict';
    const COLS = ['todo', 'doing', 'done'];
    const $ = (s, c = document) => c.querySelector(s);

    /* Static mode (GitHub Pages, no PHP): same actions as api.php, kept in localStorage */
    const STATIC = !!(window.DEMO && window.DEMO.static);
    const KEY = 'kanban-demo-v1';
    const seed = () => JSON.parse(JSON.stringify(window.DEMO.data));
    const loadLocal = () => {
        try { const s = JSON.parse(localStorage.getItem(KEY)); if (s && COLS.every(c => Array.isArray(s[c]))) return s; } catch (e) { /* fall through */ }
        return seed();
    };
    const localCall = (p) => {
        const board = loadLocal();
        const find = id => { for (const c of COLS) { const i = board[c].findIndex(x => x.id === id); if (i >= 0) return [c, i]; } return null; };
        const count = COLS.reduce((n, c) => n + board[c].length, 0);
        let next = board;
        if (p.action === 'add') {
            const text = String(p.text || '').trim();
            if (!COLS.includes(p.column) || !text || text.length > 120 || count >= 40) throw new Error('invalid');
            const id = 1 + Math.max(0, ...COLS.flatMap(c => board[c].map(x => x.id)));
            board[p.column].push({ id, text });
        } else if (p.action === 'move') {
            const pos = find(+p.id);
            if (!pos || !COLS.includes(p.column)) throw new Error('invalid');
            const [card] = board[pos[0]].splice(pos[1], 1);
            board[p.column].splice(Math.min(Math.max(0, +p.index || 0), board[p.column].length), 0, card);
        } else if (p.action === 'delete') {
            const pos = find(+p.id);
            if (!pos) throw new Error('not_found');
            board[pos[0]].splice(pos[1], 1);
        } else if (p.action === 'reset') {
            next = seed();
        } else throw new Error('unknown_action');
        try { localStorage.setItem(KEY, JSON.stringify(next)); } catch (e) { /* private mode: still works for this view */ }
        return next;
    };

    const call = async (payload) => {
        if (STATIC) { render(localCall(payload)); return; }
        const res = await fetch('api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' },
            body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) throw new Error(data.error || 'error');
        render(data.board);
    };

    const card = (c, col) => {
        const li = document.createElement('li');
        li.className = 'kb-card';
        li.draggable = true;
        li.dataset.id = c.id;

        const txt = document.createElement('span');
        txt.className = 'txt';
        txt.textContent = c.text; // textContent: no XSS

        const mkBtn = (icon, label, fn) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.setAttribute('aria-label', label);
            b.innerHTML = `<svg class="i" aria-hidden="true" focusable="false"><use href="#i-${icon}"/></svg>`;
            b.addEventListener('click', fn);
            return b;
        };
        const i = COLS.indexOf(col);
        li.append(txt);
        if (i > 0) li.append(mkBtn('chevron-left', 'Verplaats naar links', () => call({ action: 'move', id: c.id, column: COLS[i - 1], index: 999 })));
        if (i < 2) li.append(mkBtn('chevron-right', 'Verplaats naar rechts', () => call({ action: 'move', id: c.id, column: COLS[i + 1], index: 999 })));
        li.append(mkBtn('trash', 'Verwijderen', () => call({ action: 'delete', id: c.id })));

        li.addEventListener('dragstart', e => { e.dataTransfer.setData('text/plain', String(c.id)); li.classList.add('dragging'); });
        li.addEventListener('dragend', () => li.classList.remove('dragging'));
        return li;
    };

    function render(board) {
        COLS.forEach(col => {
            const sec = $(`[data-col="${col}"]`);
            const list = $('[data-list]', sec);
            list.replaceChildren(...board[col].map(c => card(c, col)));
            $('[data-count]', sec).textContent = board[col].length;
        });
    }

    COLS.forEach(col => {
        const sec = $(`[data-col="${col}"]`);
        sec.addEventListener('dragover', e => { e.preventDefault(); sec.classList.add('over'); });
        sec.addEventListener('dragleave', () => sec.classList.remove('over'));
        sec.addEventListener('drop', e => {
            e.preventDefault();
            sec.classList.remove('over');
            const id = +e.dataTransfer.getData('text/plain');
            if (id) call({ action: 'move', id, column: col, index: 999 }).catch(() => {});
        });
        $('form', sec).addEventListener('submit', e => {
            e.preventDefault();
            const input = e.target.elements.text;
            call({ action: 'add', column: col, text: input.value }).then(() => { input.value = ''; }).catch(() => {});
        });
    });
    $('#reset').addEventListener('click', () => call({ action: 'reset' }));

    if (STATIC) render(loadLocal());
    else fetch('api.php').then(r => r.json()).then(d => render(d.board));
})();
