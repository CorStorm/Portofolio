/* Hero wind: particles follow a stream function, so the flow bends around the letters of the name.
   Wind speed and direction come from Open-Meteo (Monster, NL); the slider overrides them. */
(() => {
    'use strict';
    const hero = document.querySelector('.hero');
    const cv = document.querySelector('#wind');
    const range = document.querySelector('#bft');
    const gl = cv?.getContext('webgl', { alpha: true, antialias: true });
    if (!gl) { document.querySelector('.gauge')?.remove(); return; }

    const TXT = window.WIND;
    const CELL = 8;             // px per grid cell of the velocity field
    const TRAIL = 22;           // points per streak
    const LIMITS = [.3, 1.6, 3.4, 5.5, 8, 10.8, 13.9, 17.2, 20.8, 24.5, 28.5, 32.7]; // m/s, lower bound of Beaufort 1..12
    const SPEED = [0, 1, 2.5, 4.5, 6.8, 9.4, 12.4, 15.6, 19, 22.7, 26.5, 30.6, 35];  // m/s used per slider step
    const toBft = ms => LIMITS.filter(l => ms >= l).length;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const smooth = r => r * r * r * (r * (r * 6 - 15) + 10);

    /* ---------- State ---------- */
    let W = 0, H = 0, cols = 0, rows = 0, dist, owner, psi, vx, vy, centers = [];
    let N = 0, hist, life, span, tone, verts, head = 0;
    let speed = 0, goal = SPEED[+range.value], dir = Math.PI / 4, dirGoal = dir; // dir = heading the wind blows towards, from north, clockwise
    let live = null, phase = [0, 0, 0];
    const ptr = { x: 0, y: 0, force: 0 };

    /* ---------- WebGL: coloured line segments, nothing more ---------- */
    const shader = (type, src) => { const s = gl.createShader(type); gl.shaderSource(s, src); gl.compileShader(s); return s; };
    const prog = gl.createProgram();
    gl.attachShader(prog, shader(gl.VERTEX_SHADER, 'attribute vec3 p;uniform vec2 r;varying float a;void main(){a=p.z;gl_Position=vec4(p.x/r.x*2.-1.,1.-p.y/r.y*2.,0.,1.);}'));
    gl.attachShader(prog, shader(gl.FRAGMENT_SHADER, 'precision mediump float;uniform vec3 c;varying float a;void main(){gl_FragColor=vec4(c*a,a);}'));
    gl.bindAttribLocation(prog, 0, 'p');
    gl.linkProgram(prog);
    gl.useProgram(prog);
    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.enableVertexAttribArray(0);
    gl.vertexAttribPointer(0, 3, gl.FLOAT, false, 0, 0);
    gl.enable(gl.BLEND);
    gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
    const uSize = gl.getUniformLocation(prog, 'r'), uColor = gl.getUniformLocation(prog, 'c');
    const setColor = () => {
        const hex = getComputedStyle(document.documentElement).getPropertyValue('--streak').trim();
        gl.uniform3fv(uColor, [1, 3, 5].map(i => parseInt(hex.slice(i, i + 2), 16) / 255));
    };

    /* ---------- Obstacles: the real glyphs of the name, plus the boxes marked data-solid ---------- */
    function obstacles() {
        const box = hero.getBoundingClientRect();
        const c = document.createElement('canvas');
        c.width = cols; c.height = rows;
        const x = c.getContext('2d', { willReadFrequently: true });
        const layers = [];
        const grab = () => { layers.push(x.getImageData(0, 0, cols, rows).data); x.clearRect(0, 0, cols, rows); };
        hero.querySelectorAll('.hero__word').forEach(el => {
            const cs = getComputedStyle(el), node = el.firstChild, r = document.createRange();
            x.save();
            x.scale(1 / CELL, 1 / CELL);
            x.font = `${cs.fontWeight} expanded ${cs.fontSize} ${cs.fontFamily}`;
            for (let i = 0; i < node.length; i++) {
                r.setStart(node, i); r.setEnd(node, i + 1);
                const b = r.getBoundingClientRect();
                const m = x.measureText(node.data[i]);
                x.fillText(node.data[i], b.left - box.left, b.top - box.top + m.fontBoundingBoxAscent);
            }
            x.restore();
            grab();
        });
        hero.querySelectorAll('[data-solid]').forEach(el => {
            const b = el.getBoundingClientRect(), pad = 14;
            x.fillRect((b.left - box.left - pad) / CELL, (b.top - box.top - pad) / CELL, (b.width + 2 * pad) / CELL, (b.height + 2 * pad) / CELL);
            grab();
        });

        // Distance (in px) to the nearest obstacle and which one it is: two-pass chamfer transform
        dist = new Float32Array(cols * rows).fill(1e6);
        owner = new Uint8Array(cols * rows);
        const sum = layers.map(() => [0, 0, 0]);
        layers.forEach((d, l) => {
            for (let i = 0; i < cols * rows; i++) if (d[i * 4 + 3] > 90) {
                dist[i] = 0; owner[i] = l;
                sum[l][0] += i % cols; sum[l][1] += (i / cols) | 0; sum[l][2]++;
            }
        });
        centers = sum.map(([a, b, n]) => [a / (n || 1) * CELL, b / (n || 1) * CELL]);
        const relax = (i, j, w) => { if (dist[j] + w < dist[i]) { dist[i] = dist[j] + w; owner[i] = owner[j]; } };
        const D = CELL * 1.414;
        for (let y = 1; y < rows - 1; y++) for (let q = 1; q < cols - 1; q++) {
            const i = y * cols + q;
            relax(i, i - 1, CELL); relax(i, i - cols, CELL); relax(i, i - cols - 1, D); relax(i, i - cols + 1, D);
        }
        for (let y = rows - 2; y > 0; y--) for (let q = cols - 2; q > 0; q--) {
            const i = y * cols + q;
            relax(i, i + 1, CELL); relax(i, i + cols, CELL); relax(i, i + cols + 1, D); relax(i, i + cols - 1, D);
        }
    }

    function resize() {
        const dpr = Math.min(devicePixelRatio || 1, 2);
        W = hero.clientWidth; H = hero.clientHeight;
        cv.width = W * dpr; cv.height = H * dpr;
        gl.viewport(0, 0, cv.width, cv.height);
        gl.uniform2f(uSize, W, H);
        cols = Math.ceil(W / CELL) + 2; rows = Math.ceil(H / CELL) + 2;
        psi = new Float32Array(cols * rows); vx = new Float32Array(cols * rows); vy = new Float32Array(cols * rows);
        obstacles();
        N = Math.round(Math.min(3400, Math.max(700, W * H / 380)));
        hist = new Float32Array(N * TRAIL * 2); life = new Float32Array(N); span = new Float32Array(N); tone = new Float32Array(N);
        verts = new Float32Array(N * (TRAIL - 1) * 6);
        for (let i = 0; i < N; i++) { spawn(i); life[i] = Math.random() * span[i]; }
        setColor();
        if (reduced) still();
    }

    function spawn(i) {
        let x, y, tries = 0;
        do { x = Math.random() * W; y = Math.random() * H; } while (dist[((y / CELL) | 0) * cols + ((x / CELL) | 0)] < CELL && ++tries < 8);
        for (let k = 0; k < TRAIL; k++) { hist[(i * TRAIL + k) * 2] = x; hist[(i * TRAIL + k) * 2 + 1] = y; }
        life[i] = 0; span[i] = 80 + Math.random() * 220; tone[i] = .35 + Math.random() * .65;
    }

    /* ---------- One simulation step (1/60 s) ---------- */
    function step() {
        speed += (goal - speed) * .03;
        dir += Math.atan2(Math.sin(dirGoal - dir), Math.cos(dirGoal - dir)) * .03;
        const v = speed * .28;                                  // px per step
        const U = Math.sin(dir) * v, V = -Math.cos(dir) * v;
        const gust = (.12 + v * .42);                           // turbulence grows with the wind
        phase = [phase[0] + U * .5, phase[1] + V * .5, phase[2] + .006 + v * .0015];

        // Stream function: uniform wind + drifting eddies. Tables per axis, so no trig per cell.
        const K = [.011, .0083, .021, .017], A = [gust / .014, gust * .45 / .027];
        const sx = [0, 1].map(o => Float32Array.from({ length: cols }, (_, i) => Math.sin((i * CELL - phase[0]) * K[o * 2] + phase[2] * (o + 1))));
        const cy = [0, 1].map(o => Float32Array.from({ length: rows }, (_, j) => Math.cos((j * CELL - phase[1]) * K[o * 2 + 1] - phase[2] * (o ? .7 : 1.3))));
        const at = (i, j) => U * j * CELL - V * i * CELL + A[0] * sx[0][i] * cy[0][j] + A[1] * sx[1][i] * cy[1][j];
        const own = centers.map(([x, y]) => at(Math.min(cols - 1, Math.round(x / CELL)), Math.min(rows - 1, Math.round(y / CELL))));
        const R = 64;
        for (let j = 0, n = 0; j < rows; j++) for (let i = 0; i < cols; i++, n++) {
            let s = at(i, j);
            if (ptr.force > .01) { const dx = i * CELL - ptr.x, dy = j * CELL - ptr.y, q = dx * dx + dy * dy; if (q < 6e4) s += ptr.force * (180 + v * 70) * Math.exp(-q / 9800); }
            // Near an obstacle psi flattens to that obstacle's own value,
            // so nothing flows through it, only along it
            if (dist[n] < R) { const c = own[owner[n]]; s = c + smooth(dist[n] / R) * (s - c); }
            psi[n] = s;
        }
        ptr.force *= .965;
        const cap = v * 2 + .6;
        for (let j = 1; j < rows - 1; j++) for (let i = 1; i < cols - 1; i++) {
            const n = j * cols + i;
            let a = (psi[n + cols] - psi[n - cols]) / (2 * CELL), b = (psi[n - 1] - psi[n + 1]) / (2 * CELL);
            const m = Math.hypot(a, b);
            if (m > cap) { a *= cap / m; b *= cap / m; }
            vx[n] = a; vy[n] = b;
        }

        const prev = head;
        head = (head + 1) % TRAIL;
        for (let i = 0; i < N; i++) {
            const o = i * TRAIL;
            let x = hist[(o + prev) * 2], y = hist[(o + prev) * 2 + 1];
            const gx = x / CELL, gy = y / CELL, ix = gx | 0, iy = gy | 0, n = iy * cols + ix;
            if (++life[i] > span[i] || x < -40 || y < -40 || x > W + 40 || y > H + 40 || (dist[n] === 0 && life[i] > 2)) { spawn(i); continue; }
            if (ix >= 0 && iy >= 0 && ix < cols - 1 && iy < rows - 1) {
                const fx = gx - ix, fy = gy - iy, a = (1 - fx) * (1 - fy), b = fx * (1 - fy), c = (1 - fx) * fy, d = fx * fy;
                x += vx[n] * a + vx[n + 1] * b + vx[n + cols] * c + vx[n + cols + 1] * d;
                y += vy[n] * a + vy[n + 1] * b + vy[n + cols] * c + vy[n + cols + 1] * d;
            } else { x += U; y += V; }
            hist[(o + head) * 2] = x; hist[(o + head) * 2 + 1] = y;
        }
    }

    function draw() {
        let w = 0;
        for (let i = 0; i < N; i++) {
            const o = i * TRAIL, fade = Math.min(1, life[i] / 30, (span[i] - life[i]) / 30) * tone[i];
            for (let k = 1; k < TRAIL; k++) {
                const p = (o + (head + k) % TRAIL) * 2, q = (o + (head + k + 1) % TRAIL) * 2;
                verts[w++] = hist[p]; verts[w++] = hist[p + 1]; verts[w++] = fade * ((k - 1) / TRAIL);
                verts[w++] = hist[q]; verts[w++] = hist[q + 1]; verts[w++] = fade * (k / TRAIL);
            }
        }
        gl.clearColor(0, 0, 0, 0);
        gl.clear(gl.COLOR_BUFFER_BIT);
        gl.bufferData(gl.ARRAY_BUFFER, verts, gl.STREAM_DRAW);
        gl.drawArrays(gl.LINES, 0, w / 3);
    }

    // Reduced motion: compute a while, then show one still image
    function still() { speed = goal; dir = dirGoal; for (let k = 0; k < 70; k++) step(); draw(); }

    /* ---------- Loop: fixed 60 Hz steps, paused once the page covers the hero ---------- */
    let last = 0, cost = 0, running = false;
    function frame(now) {
        if (scrollY > H || document.hidden) { running = false; return; }
        const due = Math.min(2, Math.floor((now - last) / 15.5));
        if (due > 0) {
            last = now;
            const t = performance.now();
            for (let k = 0; k < due; k++) step();
            draw();
            cost += ((performance.now() - t) / due - cost) * .05;
            if (cost > 9 && N > 700) { N = Math.round(N * .8); cost = 4; } // slow device: fewer streaks
        }
        requestAnimationFrame(frame);
    }
    const start = () => { if (!running && !reduced && scrollY <= H) { running = true; requestAnimationFrame(frame); } };

    /* ---------- Gauge ---------- */
    const out = document.querySelector('#bftOut'), src = document.querySelector('#bftSrc'), back = document.querySelector('#bftLive');
    function show(isLive) {
        const b = +range.value;
        out.textContent = `${TXT.force} ${b}, ${TXT.names[b]}`;
        range.setAttribute('aria-valuetext', out.textContent);
        range.style.setProperty('--fill', b / 12);
        src.hidden = !isLive;
        back.hidden = isLive || !live;
        if (isLive) src.firstElementChild.textContent = TXT.now.replace('{dir}', TXT.dirs[Math.round(live.from / 45) % 8]);
        if (reduced && W) still();
    }
    const useLive = () => { range.value = toBft(live.speed); goal = live.speed; dirGoal = (live.from + 180) * Math.PI / 180; show(true); };
    range.addEventListener('input', () => { goal = SPEED[+range.value]; show(false); });
    back.addEventListener('click', () => { useLive(); range.focus(); });

    fetch('https://api.open-meteo.com/v1/forecast?latitude=52.02&longitude=4.17&current=wind_speed_10m,wind_direction_10m&wind_speed_unit=ms')
        .then(r => (r.ok ? r.json() : Promise.reject(r.status)))
        .then(({ current: c }) => {
            if (!Number.isFinite(c?.wind_speed_10m) || !Number.isFinite(c?.wind_direction_10m)) return;
            live = { speed: c.wind_speed_10m, from: c.wind_direction_10m };
            if (range.dataset.touched) show(false); else useLive();
        })
        .catch(() => { /* offline or blocked: the gauge keeps its default and claims nothing about the live wind */ });
    range.addEventListener('input', () => { range.dataset.touched = '1'; }, { once: true });

    hero.addEventListener('pointermove', e => {
        const b = hero.getBoundingClientRect(), x = e.clientX - b.left, y = e.clientY - b.top;
        ptr.force = Math.min(1, ptr.force + Math.hypot(x - ptr.x, y - ptr.y) / 260);
        ptr.x = x; ptr.y = y;
    }, { passive: true });

    /* ---------- Start ---------- */
    show(false);
    document.fonts.ready.then(() => {
        resize();
        start();
        let wide = W, tall = H;
        // Phones fire resize when the address bar slides away; only rebuild for a real change
        new ResizeObserver(() => { if (hero.clientWidth !== wide || Math.abs(hero.clientHeight - tall) > 2) { wide = hero.clientWidth; tall = hero.clientHeight; resize(); } }).observe(hero);
    });
    addEventListener('scroll', start, { passive: true });
    document.addEventListener('visibilitychange', start);
    new MutationObserver(() => { setColor(); if (reduced) draw(); }).observe(document.documentElement, { attributeFilter: ['data-theme'] });
})();
