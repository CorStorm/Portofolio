(() => {
    'use strict';
    const COLS = ['todo', 'doing', 'done'];
    const $ = (s, c = document) => c.querySelector(s);

    const call = async (payload) => {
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
            b.innerHTML = `<i class="bi ${icon}"></i>`;
            b.addEventListener('click', fn);
            return b;
        };
        const i = COLS.indexOf(col);
        li.append(txt);
        if (i > 0) li.append(mkBtn('bi-chevron-left', 'Verplaats naar links', () => call({ action: 'move', id: c.id, column: COLS[i - 1], index: 999 })));
        if (i < 2) li.append(mkBtn('bi-chevron-right', 'Verplaats naar rechts', () => call({ action: 'move', id: c.id, column: COLS[i + 1], index: 999 })));
        li.append(mkBtn('bi-trash', 'Verwijderen', () => call({ action: 'delete', id: c.id })));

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

    fetch('api.php').then(r => r.json()).then(d => render(d.board));
})();
