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
    const syncTheme = () => themeBtn.setAttribute('aria-label', html.dataset.theme === 'dark' ? i18n.themeLight : i18n.themeDark);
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
        $$('.proj').forEach(p => { p.hidden = btn.dataset.filter !== 'all' && p.dataset.category !== btn.dataset.filter; });
    }));

    /* ---------- Hover preview that follows the cursor (mouse only) ---------- */
    const peek = $('#peek');
    if (peek && matchMedia('(hover: hover) and (pointer: fine)').matches) {
        const img = $('img', peek);
        let tx = 0, ty = 0, x = 0, y = 0, raf = 0;
        const loop = () => {
            x += (tx - x) * (reduced ? 1 : .18);
            y += (ty - y) * (reduced ? 1 : .18);
            peek.style.setProperty('--x', x.toFixed(1) + 'px');
            peek.style.setProperty('--y', y.toFixed(1) + 'px');
            raf = peek.classList.contains('on') || Math.abs(tx - x) > .5 || Math.abs(ty - y) > .5 ? requestAnimationFrame(loop) : 0;
        };
        const place = e => { tx = Math.min(e.clientX + 28, innerWidth - 380); ty = Math.min(e.clientY - 110, innerHeight - 240); if (!raf) raf = requestAnimationFrame(loop); };
        $$('.proj[data-img]').forEach(row => {
            row.addEventListener('mouseenter', e => { img.src = row.dataset.img; x = tx = Math.min(e.clientX + 28, innerWidth - 380); y = ty = Math.min(e.clientY - 110, innerHeight - 240); peek.classList.add('on'); place(e); });
            row.addEventListener('mousemove', place);
            row.addEventListener('mouseleave', () => peek.classList.remove('on'));
        });
        addEventListener('scroll', () => peek.classList.remove('on'), { passive: true });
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
