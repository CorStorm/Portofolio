(() => {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => [...c.querySelectorAll(s)];
    const { i18n } = window.APP;
    const html = document.documentElement;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const mk = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text) n.textContent = text; return n; };

    /* ---------- Theme ---------- */
    const themeBtn = $('#themeToggle');
    const meta = $('meta[name="theme-color"]');
    const syncTheme = () => {
        themeBtn.setAttribute('aria-label', html.dataset.theme === 'dark' ? i18n.themeLight : i18n.themeDark);
        if (meta) meta.content = html.dataset.theme === 'dark' ? '#090d0e' : '#eef0ee';
    };
    if (/Mac|iPhone|iPad/.test(navigator.platform)) $$('.kbd-btn kbd').forEach(k => { k.textContent = '⌘ K'; });
    syncTheme();
    themeBtn.addEventListener('click', () => {
        const next = html.dataset.theme === 'dark' ? 'light' : 'dark';
        html.dataset.theme = next;
        try { localStorage.setItem('theme', next); } catch (e) {}
        syncTheme();
    });

    /* ---------- Nav: border on scroll, current section, mobile menu ---------- */
    const nav = $('#nav');
    const onScroll = () => nav.classList.toggle('is-stuck', scrollY > 8);
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const links = $$('.nav__links a');
    const spy = new IntersectionObserver(entries => {
        entries.forEach(en => {
            if (!en.isIntersecting) return;
            links.forEach(a => a.setAttribute('aria-current', String(a.hash === '#' + en.target.id)));
        });
    }, { rootMargin: '-45% 0px -50% 0px' });
    $$('main section[id]').forEach(s => spy.observe(s));

    const menu = $('#menu'), burger = $('#menuToggle');
    const setMenu = open => {
        menu.hidden = !open;
        burger.setAttribute('aria-expanded', String(open));
        $('use', burger).setAttribute('href', open ? '#i-x' : '#i-menu');
        document.body.classList.toggle('is-locked', open);
    };
    burger.addEventListener('click', () => setMenu(menu.hidden));
    $$('a', menu).forEach(a => a.addEventListener('click', () => setMenu(false)));
    addEventListener('keydown', e => { if (e.key === 'Escape' && !menu.hidden) { setMenu(false); burger.focus(); } });
    matchMedia('(min-width: 900px)').addEventListener('change', e => { if (e.matches) setMenu(false); });

    /* ---------- Toast ---------- */
    const toastEl = $('#toast');
    let toastTimer;
    const toast = (msg, error = false) => {
        toastEl.textContent = msg;
        toastEl.classList.toggle('is-error', error);
        toastEl.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('show'), 4500);
    };

    /* ---------- Dialog helper: close on backdrop click or [data-close] ---------- */
    const wireDialog = d => {
        d.addEventListener('click', e => { if (e.target === d || e.target.closest('[data-close]')) d.close(); });
    };

    /* ---------- Project filter ---------- */
    const filters = $$('.filter');
    filters.forEach(btn => btn.addEventListener('click', () => {
        filters.forEach(b => { const on = b === btn; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', String(on)); });
        $$('.card').forEach(p => { p.hidden = btn.dataset.filter !== 'all' && p.dataset.category !== btn.dataset.filter; });
        renumber();
    }));
    // Sticky offset per visible card, so the stack stays tidy after filtering
    const renumber = () => $$('.card:not([hidden])').forEach((c, n) => c.style.setProperty('--n', n));
    renumber();


    /* ---------- Local time (Rotterdam area) ---------- */
    const clocks = $$('[data-clock]');
    const fmt = new Intl.DateTimeFormat(window.APP.lang, { hour: '2-digit', minute: '2-digit', timeZone: 'Europe/Amsterdam' });
    const tick = () => clocks.forEach(c => { c.textContent = fmt.format(new Date()); });
    tick();
    setInterval(tick, 15000);

    const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
    const ptr = { x: -1e4, y: -1e4, on: false };
    addEventListener('pointermove', e => { if (e.pointerType === 'mouse') { ptr.x = e.clientX; ptr.y = e.clientY; ptr.on = true; } }, { passive: true });
    document.documentElement.addEventListener('pointerleave', () => { ptr.on = false; });

    /* ---------- Spotlight, cursor ring, tile highlights, magnetic buttons, card tilt (mouse only) ---------- */
    if (finePointer) {
        const cursor = $('.cursor');
        addEventListener('pointermove', e => {
            html.style.setProperty('--mx', e.clientX + 'px');
            html.style.setProperty('--my', e.clientY + 'px');
            cursor.style.setProperty('--cx', e.clientX + 'px');
            cursor.style.setProperty('--cy', e.clientY + 'px');
            cursor.classList.add('on');
            cursor.classList.toggle('is-link', !!e.target.closest('a, button, input, textarea, label'));
        }, { passive: true });
        document.documentElement.addEventListener('pointerleave', () => cursor.classList.remove('on'));

        $$('.tile').forEach(t => t.addEventListener('pointermove', e => {
            const r = t.getBoundingClientRect();
            t.style.setProperty('--x', e.clientX - r.left + 'px');
            t.style.setProperty('--y', e.clientY - r.top + 'px');
        }));
        $$('.magnetic').forEach(m => {
            m.addEventListener('pointermove', e => {
                const r = m.getBoundingClientRect();
                m.style.setProperty('--mx2', (e.clientX - r.left - r.width / 2) * .22 + 'px');
                m.style.setProperty('--my2', (e.clientY - r.top - r.height / 2) * .3 + 'px');
            });
            m.addEventListener('pointerleave', () => { m.style.removeProperty('--mx2'); m.style.removeProperty('--my2'); });
        });
        $$('.frame').forEach(f => {
            f.addEventListener('pointermove', e => {
                const r = f.getBoundingClientRect();
                f.style.setProperty('--ry', ((e.clientX - r.left) / r.width - .5) * 8 + 'deg');
                f.style.setProperty('--rx', (.5 - (e.clientY - r.top) / r.height) * 6 + 'deg');
            });
            f.addEventListener('pointerleave', () => { f.style.removeProperty('--rx'); f.style.removeProperty('--ry'); });
        });
    }

    /* ---------- Scroll-linked word reveal ---------- */
    $$('[data-words]').forEach(el => {
        const words = el.textContent.trim().split(/\s+/);
        el.replaceChildren(...words.flatMap((w, i) => { const s = mk('span', 'w', w); return i ? [document.createTextNode(' '), s] : [s]; }));
        if (reduced) return;
        const spans = $$('.w', el);
        const update = () => {
            const r = el.getBoundingClientRect();
            const p = Math.min(1, Math.max(0, (innerHeight * .9 - r.top) / (r.height + innerHeight * .35)));
            spans.forEach((s, i) => { s.style.opacity = (.2 + .8 * Math.min(1, Math.max(0, p * spans.length * 1.25 - i))).toFixed(2); });
        };
        addEventListener('scroll', update, { passive: true });
        addEventListener('resize', update);
        update();
    });

    /* ---------- Hero: cursor-reactive variable type + data-point field ---------- */
    const hero = $('#home');
    const chars = $$('.ch');
    const cv = $('#field');
    if (hero && !reduced) {
        let visible = true, running = false;
        const start = () => { if (!running) { running = true; requestAnimationFrame(frame); } };
        new IntersectionObserver(([en]) => { visible = en.isIntersecting; if (visible) start(); }).observe(hero);

        // Canvas field: a grid of "listings"; a scan beam sweeps across (scraper), the pointer pushes points aside
        const ctx = cv.getContext('2d');
        const GAP = 30;
        let W = 0, H = 0, dpr = 1, cols = 0, rows = 0, ink = '', acc = '';
        const colors = () => { const cs = getComputedStyle(html); ink = cs.getPropertyValue('--ink').trim(); acc = cs.getPropertyValue('--accent').trim(); };
        const size = () => {
            dpr = Math.min(devicePixelRatio || 1, 2);
            W = cv.clientWidth; H = cv.clientHeight;
            cv.width = W * dpr; cv.height = H * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            cols = Math.ceil(W / GAP) + 1; rows = Math.ceil(H / GAP) + 1;
            colors();
        };
        size();
        addEventListener('resize', size);
        new MutationObserver(colors).observe(html, { attributes: true, attributeFilter: ['data-theme'] });

        const t0 = performance.now();
        const wave = new Array(chars.length).fill(.4);
        function frame(now = performance.now()) {
            if (!visible) { running = false; return; }
            const t = now - t0;
            const hr = hero.getBoundingClientRect();
            const px = ptr.on ? ptr.x - hr.left : -1e4, py = ptr.on ? ptr.y - hr.top : -1e4;

            // field
            ctx.clearRect(0, 0, W, H);
            const beam = ((t / 5200) % 1.4 - .2) * W;
            for (let r = 0; r < rows; r++) {
                for (let c = 0; c < cols; c++) {
                    let x = c * GAP, y = r * GAP;
                    const dx = x - px, dy = y - py, d = Math.hypot(dx, dy);
                    const f = Math.max(0, 1 - d / 170);
                    if (f > 0) { x += dx / (d || 1) * f * f * 24; y += dy / (d || 1) * f * f * 24; }
                    const b = Math.max(0, 1 - Math.abs(c * GAP - beam) / 110);
                    ctx.globalAlpha = .2 + f * .6 + b * .5;
                    ctx.fillStyle = f > .25 || b > .5 ? acc : ink;
                    ctx.beginPath();
                    ctx.arc(x, y, 1.1 + f * 2.4 + b * 1.6, 0, 6.283);
                    ctx.fill();
                }
            }

            // name: weight and width follow the pointer; idle = slow wave
            chars.forEach((ch, i) => {
                let target;
                if (ptr.on) {
                    const r = ch.getBoundingClientRect();
                    const d = Math.hypot(ptr.x - (r.left + r.width / 2), ptr.y - (r.top + r.height / 2));
                    target = Math.max(0, 1 - d / 320) ** 1.6;
                } else {
                    target = .5 + .5 * Math.sin(t / 900 - i * .75);
                    target *= .85;
                }
                wave[i] += (target - wave[i]) * .14;
                ch.style.fontWeight = Math.round(430 + 370 * wave[i]);
                ch.style.fontStretch = (90 + 10 * wave[i]).toFixed(1) + '%';
            });
            requestAnimationFrame(frame);
        }
        start();
    } else if (cv) {
        cv.hidden = true; // reduced motion: static hero, no field
    }

    /* ---------- Project details (data embedded in the page, same shape as api/projects.php) ---------- */
    const pd = $('#projectDialog');
    wireDialog(pd);
    $$('.js-project').forEach(btn => btn.addEventListener('click', () => {
        const p = (window.APP.projects || []).find(x => x.id === btn.dataset.id);
        if (!p) return toast(i18n.err, true);
        $('#pmTitle').textContent = p.title;
        $('#pmMeta').textContent = p.year;
        $('#pmDesc').textContent = p.description;
        $('#pmTags').replaceChildren(...p.tags.map(t => mk('li', 'tag', t)));
        const links = $('#pmLinks');
        links.replaceChildren();
        const add = (href, label, cls, ext) => { const a = mk('a', 'btn ' + cls, label); a.href = href; if (ext) { a.target = '_blank'; a.rel = 'noopener noreferrer'; } links.append(a); };
        if (p.demo) add(p.demo, i18n.demo, 'btn--accent');
        if (p.link) add(p.link, i18n.visit, 'btn--accent', true);
        if (p.repo) add(p.repo, i18n.source, 'btn--line', true);
        pd.showModal();
    }));

    /* ---------- Contact form ---------- */
    const form = $('#contactForm');
    const submit = $('#cSubmit');
    const label = $('span', submit);
    const showErr = el => {
        const field = el.closest('.field');
        field.classList.toggle('has-err', !el.validity.valid);
        $('.field__err', field).textContent = el.validity.valid ? '' : el.validationMessage;
        el.setAttribute('aria-invalid', String(!el.validity.valid));
    };
    $$('input:not([type=hidden]), textarea', form).forEach(el => {
        el.addEventListener('blur', () => { if (el.value) showErr(el); });
        el.addEventListener('input', () => { if (el.closest('.field')?.classList.contains('has-err')) showErr(el); });
    });
    form.addEventListener('submit', async ev => {
        ev.preventDefault();
        const fields = $$('.field input, .field textarea', form);
        fields.forEach(showErr);
        if (!form.checkValidity()) { toast(i18n.invalid, true); fields.find(f => !f.validity.valid)?.focus(); return; }

        submit.disabled = true;
        label.textContent = i18n.sending;
        try {
            const { mode, contact } = window.APP;
            if (mode === 'static') {
                const f = Object.fromEntries(new FormData(form));
                const mailApp = () => {
                    // Fallback without backend: hand the message to the visitor's mail app
                    const body = `${f.message}\n\n- ${f.name} (${f.email})`;
                    location.href = `mailto:${contact.email}?subject=${encodeURIComponent('Portfolio: ' + f.name)}&body=${encodeURIComponent(body)}`;
                    toast(i18n.mailto);
                };
                if (contact.endpoint) {
                    // Form service (FormSubmit/Formspree, set in data/profile.json) mails the message to the portfolio owner
                    try {
                        const r = await fetch(contact.endpoint, {
                            method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                            body: JSON.stringify({ name: f.name, email: f.email, message: f.message, _subject: 'Portfolio: bericht van ' + f.name, _captcha: 'false' }),
                        });
                        if (!r.ok) throw new Error('send');
                        toast(i18n.ok);
                    } catch (e) {
                        if (!contact.email) throw e;
                        mailApp();
                    }
                } else if (contact.email) {
                    mailApp();
                } else throw new Error('no_target');
                form.reset();
            } else {
                const res = await fetch('api/contact.php', { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.ok) {
                    toast(i18n.ok);
                    form.reset();
                    if (data.csrf) form.elements.csrf.value = data.csrf; // rotated token for the next message
                } else if (res.status === 422) {
                    toast(i18n.invalid, true);
                } else {
                    toast(i18n.err, true);
                }
            }
        } catch (e) {
            toast(i18n.err, true);
        } finally {
            submit.disabled = false;
            label.textContent = i18n.send;
        }
    });

    /* ---------- Quick jump (Ctrl/Cmd + K) ---------- */
    const pal = $('#palette'), palInput = $('#paletteInput'), palList = $('#paletteList');
    wireDialog(pal);
    let sel = 0;
    const items = () => $$('li', palList);
    const mark = () => items().forEach((li, i) => li.classList.toggle('is-active', i === sel));
    const renderPal = q => {
        const hits = window.APP.palette.filter(i => i.label.toLowerCase().includes(q.toLowerCase()));
        palList.replaceChildren(...hits.map(i => {
            const li = mk('li'), a = mk('a', '', i.label);
            a.href = i.href;
            a.addEventListener('click', () => pal.close());
            li.append(a);
            return li;
        }));
        sel = 0;
        mark();
    };
    const openPal = () => { if (pal.open) return; palInput.value = ''; renderPal(''); pal.showModal(); palInput.focus(); };
    palInput.addEventListener('input', () => renderPal(palInput.value));
    palInput.addEventListener('keydown', e => {
        const n = items().length;
        if (!n) return;
        if (e.key === 'ArrowDown') { e.preventDefault(); sel = (sel + 1) % n; mark(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); sel = (sel - 1 + n) % n; mark(); }
        else if (e.key === 'Enter') { e.preventDefault(); $('a', items()[sel]).click(); }
    });
    addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); openPal(); }
    });
    $('#openPalette')?.addEventListener('click', openPal);
})();
