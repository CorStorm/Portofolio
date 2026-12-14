(() => {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => [...c.querySelectorAll(s)];
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Theme toggle ---------- */
    const html = document.documentElement;
    const themeBtn = $('#themeToggle');
    const setTheme = (t, save = true) => {
        html.setAttribute('data-bs-theme', t);
        html.classList.toggle('dark', t === 'dark');
        themeBtn.innerHTML = `<i class="bi bi-${t === 'dark' ? 'moon-stars-fill' : 'sun-fill'}"></i>`;
        if (save) { try { localStorage.setItem('theme', t); } catch (e) {} }
    };
    setTheme(html.getAttribute('data-bs-theme'), false);
    themeBtn.addEventListener('click', () => setTheme(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark'));

    /* ---------- Typed text ---------- */
    const typedEl = $('#typed');
    const words = window.APP.typed || [];
    if (typedEl && words.length) {
        if (reduced) { typedEl.textContent = words[0]; }
        else {
            let w = 0, c = 0, del = false;
            const tick = () => {
                const word = words[w];
                typedEl.textContent = word.slice(0, c);
                let delay = del ? 35 : 70;
                if (!del && c === word.length) { del = true; delay = 1600; }
                else if (del && c === 0) { del = false; w = (w + 1) % words.length; delay = 350; }
                c += del ? -1 : 1;
                setTimeout(tick, delay);
            };
            tick();
        }
    }

    /* ---------- Scroll reveal + counters ---------- */
    const countUp = el => {
        const target = +el.dataset.count;
        if (reduced) { el.textContent = target; return; }
        const start = performance.now(), dur = 1200;
        const step = now => {
            const p = Math.min((now - start) / dur, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    const io = new IntersectionObserver(entries => {
        entries.forEach(en => {
            if (!en.isIntersecting) return;
            en.target.classList.add('in');
            $$('[data-count]', en.target).forEach(countUp);
            io.unobserve(en.target);
        });
    }, { threshold: 0.12 });
    $$('.reveal').forEach(el => io.observe(el));

    /* ---------- Scroll progress + back to top ---------- */
    const bar = $('#scrollProgress'), toTop = $('#toTop');
    const onScroll = () => {
        const h = document.documentElement;
        const max = h.scrollHeight - h.clientHeight;
        bar.style.width = (max > 0 ? (h.scrollTop / max) * 100 : 0) + '%';
        toTop.classList.toggle('show', h.scrollTop > 600);
    };
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    toTop.addEventListener('click', () => scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' }));

    /* ---------- Close mobile menu after clicking a link ---------- */
    $$('#navMenu .nav-link').forEach(a => a.addEventListener('click', () => {
        const m = bootstrap.Collapse.getInstance($('#navMenu'));
        if (m && $('#navMenu').classList.contains('show')) m.hide();
    }));

    /* ---------- Project filter ---------- */
    const filters = $$('.filter-btn');
    filters.forEach(btn => btn.addEventListener('click', () => {
        filters.forEach(b => b.classList.toggle('active', b === btn));
        const f = btn.dataset.filter;
        $$('.project-item').forEach(it => it.classList.toggle('is-hidden', f !== 'all' && it.dataset.category !== f));
    }));

    /* ---------- Toast helper ---------- */
    const toastEl = $('#appToast');
    const toast = (msg, error = false) => {
        $('#appToastBody').textContent = msg;
        toastEl.classList.toggle('is-error', error);
        bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 4500 }).show();
    };

    /* ---------- Project modal (data from api/projects.php) ---------- */
    const modalEl = $('#projectModal');
    const modal = new bootstrap.Modal(modalEl);
    const mk = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text) n.textContent = text; return n; };

    $$('.js-project').forEach(btn => btn.addEventListener('click', async () => {
        btn.disabled = true;
        try {
            // Projects are embedded in the page (same shape as api/projects.php), so this also works without PHP
            const p = (window.APP.projects || []).find(x => x.id === btn.dataset.id);
            if (!p) throw new Error('load');
            $('#pmTitle').textContent = p.title;
            $('#pmMeta').textContent = p.year;
            $('#pmDesc').textContent = p.description;
            const tags = $('#pmTags'), links = $('#pmLinks');
            tags.replaceChildren(...p.tags.map(t => mk('span', 'chip chip-sm', t)));
            links.replaceChildren();
            if (p.demo) { const a = mk('a', 'btn btn-primary btn-sm rounded-pill px-3', window.APP.i18n.demo); a.href = p.demo; links.append(a); }
            if (p.link) { const a = mk('a', 'btn btn-primary btn-sm rounded-pill px-3', window.APP.i18n.visit); a.href = p.link; a.target = '_blank'; a.rel = 'noopener noreferrer'; links.append(a); }
            if (p.repo) { const a = mk('a', 'btn btn-outline-secondary btn-sm rounded-pill px-3', window.APP.i18n.source); a.href = p.repo; a.target = '_blank'; a.rel = 'noopener noreferrer'; links.append(a); }
            modal.show();
        } catch (e) {
            toast(window.APP.i18n.err, true);
        } finally {
            btn.disabled = false;
        }
    }));

    /* ---------- Contact form (fetch + validation) ---------- */
    const form = $('#contactForm');
    const submit = $('#cSubmit');
    const label = $('span', submit);
    form.addEventListener('submit', async ev => {
        ev.preventDefault();
        form.classList.add('was-validated');
        if (!form.checkValidity()) { toast(window.APP.i18n.invalid, true); $(':invalid', form)?.focus(); return; }

        submit.disabled = true;
        label.textContent = window.APP.i18n.sending;
        try {
            const { mode, contact } = window.APP;
            if (mode === 'static') {
                const f = Object.fromEntries(new FormData(form));
                const mailApp = () => {
                    // Fallback without backend: hand the message to the visitor's mail app
                    const body = `${f.message}\n\n- ${f.name} (${f.email})`;
                    location.href = `mailto:${contact.email}?subject=${encodeURIComponent('Portfolio: ' + f.name)}&body=${encodeURIComponent(body)}`;
                    toast(window.APP.i18n.mailto);
                };
                if (contact.endpoint) {
                    // Form service (FormSubmit/Formspree, set in data/profile.json) mails the message to the portfolio owner
                    try {
                        const r = await fetch(contact.endpoint, {
                            method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                            body: JSON.stringify({ name: f.name, email: f.email, message: f.message, _subject: 'Portfolio: bericht van ' + f.name, _captcha: 'false' }),
                        });
                        if (!r.ok) throw new Error('send');
                        toast(window.APP.i18n.ok);
                    } catch (e) {
                        if (!contact.email) throw e;
                        mailApp();
                    }
                } else if (contact.email) {
                    mailApp();
                } else throw new Error('no_target');
                form.reset();
                form.classList.remove('was-validated');
            } else {
                const res = await fetch('api/contact.php', { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.ok) {
                    toast(window.APP.i18n.ok);
                    form.reset();
                    form.classList.remove('was-validated');
                    if (data.csrf) form.elements.csrf.value = data.csrf; // rotated token for the next message
                } else if (res.status === 422) {
                    toast(window.APP.i18n.invalid, true);
                } else {
                    toast(window.APP.i18n.err, true);
                }
            }
        } catch (e) {
            toast(window.APP.i18n.err, true);
        } finally {
            submit.disabled = false;
            label.textContent = window.APP.i18n.send;
        }
    });

    /* ---------- Command palette (Ctrl/Cmd + K) ---------- */
    const palEl = $('#palette'), palInput = $('#paletteInput'), palList = $('#paletteList');
    const pal = new bootstrap.Modal(palEl);
    let sel = 0;
    const palItems = () => $$('li', palList);
    const renderPal = q => {
        const items = window.APP.palette.filter(i => i.label.toLowerCase().includes(q.toLowerCase()));
        palList.replaceChildren(...items.map((i, idx) => {
            const li = document.createElement('li');
            li.setAttribute('role', 'option');
            li.className = 'pal-item' + (idx === 0 ? ' active' : '');
            const a = document.createElement('a');
            a.href = i.href;
            const ic = document.createElement('i'); ic.className = 'bi ' + i.icon + ' me-2';
            a.append(ic, i.label);
            a.addEventListener('click', closePal);
            li.append(a);
            return li;
        }));
        sel = 0;
    };
    // Bootstrap ignores hide() while the fade-in is still running, so wait for 'shown' when needed
    let palReady = false;
    const closePal = () => { if (palReady) pal.hide(); else palEl.addEventListener('shown.bs.modal', () => pal.hide(), { once: true }); };
    palEl.addEventListener('shown.bs.modal', () => { palReady = true; });
    palEl.addEventListener('hide.bs.modal', () => { palReady = false; });
    const markSel = () => palItems().forEach((li, i) => li.classList.toggle('active', i === sel));
    const openPal = () => { palInput.value = ''; renderPal(''); pal.show(); };
    palEl.addEventListener('shown.bs.modal', () => palInput.focus());
    palInput.addEventListener('input', () => renderPal(palInput.value));
    palInput.addEventListener('keydown', e => {
        const n = palItems().length;
        if (e.key === 'ArrowDown') { e.preventDefault(); sel = (sel + 1) % n; markSel(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); sel = (sel - 1 + n) % n; markSel(); }
        else if (e.key === 'Enter' && n) { e.preventDefault(); palItems()[sel].querySelector('a').click(); }
    });
    addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); openPal(); }
    });
    $('#openPalette')?.addEventListener('click', openPal);
})();
