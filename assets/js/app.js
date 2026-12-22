(() => {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => [...c.querySelectorAll(s)];
    const { i18n } = window.APP;
    const html = document.documentElement;
    const mk = (tag, cls, text) => { const n = document.createElement(tag); if (cls) n.className = cls; if (text) n.textContent = text; return n; };

    /* ---------- Theme ---------- */
    const themeBtn = $('#themeToggle');
    const meta = $('meta[name="theme-color"]');
    const syncTheme = () => {
        themeBtn.setAttribute('aria-label', html.dataset.theme === 'dark' ? i18n.themeLight : i18n.themeDark);
        if (meta) meta.content = html.dataset.theme === 'dark' ? '#0a3238' : '#d3dedf';
    };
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

    /* ---------- Embedded demo: as tall as its content, up to 900px ---------- */
    const frame = $('.case__demo iframe');
    const fit = () => new ResizeObserver(() => { frame.style.height = Math.min(900, frame.contentDocument.body.scrollHeight + 4) + 'px'; }).observe(frame.contentDocument.body);
    if (frame) { if (frame.contentDocument?.readyState === 'complete' && frame.contentDocument.querySelector('.demo')) fit(); else frame.addEventListener('load', fit); }

    /* ---------- Contact form ---------- */
    const form = $('#contactForm');
    if (form) {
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
    }

    /* ---------- Vacancy text on the homepage: hand it to the match page ---------- */
    $('#askForm')?.addEventListener('submit', () => { try { sessionStorage.setItem('vacancy', $('#ask').value.trim()); } catch (e) {} });

    /* ---------- Quick jump (Ctrl/Cmd + K) ---------- */
    const pal = $('#palette'), palInput = $('#paletteInput'), palList = $('#paletteList');
    pal.addEventListener('click', e => { if (e.target === pal) pal.close(); });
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
