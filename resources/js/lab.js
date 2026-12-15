/*
 * Home hero: a capsule drawn as a 3D point cloud, with granules inside and an orbit around it.
 * It assembles on load, leans toward the pointer, parts around the cursor, takes the colour of the
 * formulation shown in the readout, and disperses as the hero scrolls away. Canvas 2D only, so no
 * WebGL dependency; the loop pauses whenever the hero is off screen.
 */
export function initCapsule(canvas, lab, reduceMotion) {
    const ctx = canvas.getContext('2d');
    const rnd = Math.random;
    const mobile = window.matchMedia('(max-width: 48rem)').matches;
    const N = mobile ? 2000 : 4200;
    const R = 0.62; // capsule radius
    const H = 0.95; // half-length of the cylindrical part
    const CAM = 5;
    const TILT = (38 * Math.PI) / 180;

    const unit = () => {
        const u = rnd() * 2 - 1;
        const t = rnd() * Math.PI * 2;
        const s = Math.sqrt(1 - u * u);
        return [s * Math.cos(t), s * Math.sin(t), u];
    };
    const scatter = (p) => {
        const d = unit();
        const sp = 1.6 + rnd() * 2.8;
        p.dx = d[0] * sp;
        p.dy = d[1] * sp;
        p.dz = d[2] * sp;
        return p;
    };

    // Groups: 0 = coloured half, 1 = white half, 2 = granules, 3 = orbit
    const groups = [[], [], [], []];
    const cyl = 2 * Math.PI * R * 2 * H;
    const sph = 4 * Math.PI * R * R;
    for (let i = 0; i < N; i++) {
        let x, y, z;
        if (rnd() < cyl / (cyl + sph)) {
            x = (rnd() * 2 - 1) * H;
            const a = rnd() * Math.PI * 2;
            y = R * Math.cos(a);
            z = R * Math.sin(a);
        } else {
            const [a, b, c] = unit();
            x = a * R + (a < 0 ? -H : H);
            y = b * R;
            z = c * R;
        }
        if (Math.abs(x) < 0.035) continue; // the seam between the two halves
        groups[x < 0 ? 0 : 1].push(scatter({ x, y, z, s: rnd() }));
    }
    for (let i = 0; i < N / 7; i++) {
        const x = (rnd() * 2 - 1) * (H + R * 0.55);
        const a = rnd() * Math.PI * 2;
        const r = Math.sqrt(rnd()) * R * 0.7;
        const y = r * Math.cos(a);
        const z = r * Math.sin(a);
        const cx = Math.max(-H, Math.min(H, x));
        if ((x - cx) ** 2 + y * y + z * z > (R * 0.75) ** 2) continue;
        groups[2].push(scatter({ x, y, z, s: rnd(), ph: rnd() * Math.PI * 2 }));
    }
    const ORBIT = mobile ? 160 : 260;
    for (let i = 0; i < ORBIT; i++) {
        const a = (i / ORBIT) * Math.PI * 2;
        groups[3].push(scatter({ x: Math.cos(a) * 1.9, y: Math.sin(a) * 0.55, z: Math.sin(a) * 1.6, s: rnd(), a }));
    }

    // Colours: the first half follows the readout's segment hue, lightened to read on the dark ground.
    const lighten = (hex, k) => {
        const n = parseInt(hex.slice(1), 16);
        return [(n >> 16) & 255, (n >> 8) & 255, n & 255].map((c) => Math.round(c + (255 - c) * k));
    };
    let hue = lighten("#0b6e6e", 0.18);
    let hueTarget = hue.slice();
    lab.addEventListener('readout:change', (e) => (hueTarget = lighten(e.detail, 0.18)));

    let w = 0, h = 0, dpr = 1, cx = 0, cy = 0, scale = 1;
    const resize = () => {
        const r = canvas.getBoundingClientRect();
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        w = r.width;
        h = r.height;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        if (w >= 1024) {
            cx = w * 0.72;
            cy = h * 0.44;
            scale = Math.min(w * 0.15, h * 0.25);
        } else {
            cx = w * 0.5;
            cy = Math.min(h * 0.27, 230);
            scale = Math.min(w * 0.26, 150);
        }
        if (!running) draw(performance.now());
    };

    const pointer = { x: -9999, y: -9999, tx: 0, ty: 0, lx: 0, ly: 0 };
    lab.addEventListener('pointermove', (e) => {
        const r = canvas.getBoundingClientRect();
        pointer.x = e.clientX - r.left;
        pointer.y = e.clientY - r.top;
        pointer.tx = (pointer.x / w - 0.5) * 2;
        pointer.ty = (pointer.y / h - 0.5) * 2;
    }, { passive: true });
    lab.addEventListener('pointerleave', () => {
        pointer.x = pointer.y = -9999;
        pointer.tx = pointer.ty = 0;
    });

    const start = performance.now();
    const easeOut = (t) => 1 - Math.pow(1 - t, 3);
    let running = false;
    let raf = 0;

    function draw(now) {
        const t = (now - start) / 1000;
        const assemble = reduceMotion ? 1 : easeOut(Math.min(1, Math.max(0, (t - 0.15) / 1.9)));
        const rect = lab.getBoundingClientRect();
        const away = Math.min(1, Math.max(0, -rect.top / Math.max(1, rect.height)));
        const spread = (1 - assemble) * 1.15 + Math.pow(away, 1.4) * 1.6;
        const fade = 1 - away * 0.7;

        pointer.lx += (pointer.tx - pointer.lx) * 0.05;
        pointer.ly += (pointer.ty - pointer.ly) * 0.05;
        for (let i = 0; i < 3; i++) hue[i] += (hueTarget[i] - hue[i]) * 0.04;

        const spin = reduceMotion ? 0.6 : t * 0.35; // around the capsule's own axis
        const yaw = (reduceMotion ? -0.5 : Math.sin(t * 0.25) * 0.6 - 0.35) + pointer.lx * 0.45;
        const pitch = 0.18 + pointer.ly * 0.3;
        const cs = Math.cos(spin), ss = Math.sin(spin);
        const ct = Math.cos(TILT), st = Math.sin(TILT);
        const cyw = Math.cos(yaw), syw = Math.sin(yaw);
        const cp = Math.cos(pitch), sp = Math.sin(pitch);

        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, w, h);

        // Soft bloom behind the capsule
        const g = ctx.createRadialGradient(cx, cy, 0, cx, cy, scale * 2.1);
        g.addColorStop(0, `rgba(${hue.map(Math.round).join(',')},${0.2 * fade * assemble})`);
        g.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, w, h);

        ctx.globalCompositeOperation = 'lighter';
        const repel = 90;
        const colours = [`rgb(${hue.map(Math.round).join(',')})`, '#ffffff', '#9fd8cc', '#9fd8cc'];

        for (let gi = 0; gi < 4; gi++) {
            ctx.fillStyle = colours[gi];
            const list = groups[gi];
            for (let i = 0; i < list.length; i++) {
                const p = list[i];
                let x = p.x, y = p.y, z = p.z;
                if (gi === 2 && !reduceMotion) {
                    x += Math.sin(t * 0.8 + p.ph) * 0.05;
                    y += Math.cos(t * 0.6 + p.ph) * 0.04;
                }
                if (gi === 3) {
                    // the orbit turns independently of the capsule
                    const a = p.a + (reduceMotion ? 0 : t * 0.12);
                    x = Math.cos(a) * 1.9;
                    y = Math.sin(a) * 0.55;
                    z = Math.sin(a) * 1.6;
                } else {
                    // spin around the long (x) axis
                    const y1 = y * cs - z * ss;
                    z = y * ss + z * cs;
                    y = y1;
                    // tilt like the logo mark
                    const x1 = x * ct - y * st;
                    y = x * st + y * ct;
                    x = x1;
                }
                x += p.dx * spread;
                y += p.dy * spread;
                z += p.dz * spread;
                // yaw, then pitch
                const x2 = x * cyw + z * syw;
                z = -x * syw + z * cyw;
                x = x2;
                const y2 = y * cp - z * sp;
                z = y * sp + z * cp;
                y = y2;

                const k = CAM / (CAM - z);
                let sx = cx + x * scale * k;
                let sy = cy - y * scale * k;
                const dxp = sx - pointer.x;
                const dyp = sy - pointer.y;
                const d2 = dxp * dxp + dyp * dyp;
                if (d2 < repel * repel) {
                    const d = Math.sqrt(d2) || 1;
                    const f = (1 - d / repel) * 26;
                    sx += (dxp / d) * f;
                    sy += (dyp / d) * f;
                }
                const depth = Math.min(1, Math.max(0, (z + 2) / 4));
                let alpha = (0.18 + 0.82 * depth) * fade;
                let size = 1 + 1.7 * depth;
                if (gi === 2) {
                    alpha *= 0.55 + 0.45 * Math.sin(t * 2 + p.ph);
                    size *= 0.9;
                } else if (gi === 3) {
                    alpha *= 0.35;
                    size *= 0.8;
                } else {
                    alpha *= 0.55 + p.s * 0.45;
                }
                ctx.globalAlpha = Math.max(0, alpha);
                ctx.fillRect(sx - size / 2, sy - size / 2, size, size);
            }
        }

        // Three bright markers travelling the orbit
        if (assemble > 0.6) {
            for (let m = 0; m < 3; m++) {
                const a = (reduceMotion ? 0 : t * 0.12) + (m * Math.PI * 2) / 3 + 0.4;
                let x = Math.cos(a) * 1.9, y = Math.sin(a) * 0.55, z = Math.sin(a) * 1.6;
                const x2 = x * cyw + z * syw;
                z = -x * syw + z * cyw;
                x = x2;
                const y2 = y * cp - z * sp;
                z = y * sp + z * cp;
                y = y2;
                const k = CAM / (CAM - z);
                const sx = cx + x * scale * k;
                const sy = cy - y * scale * k;
                ctx.globalAlpha = (0.5 + 0.5 * Math.min(1, Math.max(0, (z + 2) / 4))) * fade * (1 - spread * 0.6);
                ctx.fillStyle = '#d9fff6';
                ctx.beginPath();
                ctx.arc(sx, sy, 2.6, 0, Math.PI * 2);
                ctx.fill();
            }
        }
        ctx.globalAlpha = 1;
        ctx.globalCompositeOperation = 'source-over';
    }

    const loop = (now) => {
        draw(now);
        raf = requestAnimationFrame(loop);
    };
    const play = () => {
        if (running || reduceMotion) return;
        running = true;
        raf = requestAnimationFrame(loop);
    };
    const pause = () => {
        running = false;
        cancelAnimationFrame(raf);
    };

    resize();
    window.addEventListener('resize', resize);
    if (reduceMotion) {
        lab.addEventListener('readout:change', () => setTimeout(() => {
            hue = hueTarget.slice();
            draw(performance.now());
        }));
        return;
    }
    new IntersectionObserver(([e]) => (e.isIntersecting && !document.hidden ? play() : pause())).observe(lab);
    document.addEventListener('visibilitychange', () => (document.hidden ? pause() : lab.getBoundingClientRect().bottom > 0 && play()));
}

/* Readout: cycles through the portfolio, one formulation at a time. */
export function initReadout(el, lab, reduceMotion) {
    const data = JSON.parse(el.querySelector('[data-readout-data]').textContent);
    const $ = (s) => el.querySelector(s);
    const bar = $('[data-readout-bar]');
    const cycle = 3400;
    let i = 0;
    let timer = 0;

    const show = (n) => {
        const [name, comp, seg, hue] = data[n];
        el.classList.add('is-swap');
        setTimeout(() => {
            $('[data-readout-name]').textContent = name;
            $('[data-readout-comp]').textContent = comp;
            $('[data-readout-seg]').textContent = seg;
            $('[data-readout-dot]').style.background = hue;
            el.classList.remove('is-swap');
        }, reduceMotion ? 0 : 260);
        lab.dispatchEvent(new CustomEvent('readout:change', { detail: hue }));
        if (!reduceMotion) {
            bar.classList.remove('is-run');
            void bar.offsetWidth; // restart the progress animation
            bar.classList.add('is-run');
        }
    };
    const tick = () => {
        i = (i + 1) % data.length;
        show(i);
    };
    const play = () => {
        clearInterval(timer);
        timer = setInterval(tick, cycle);
        if (!reduceMotion) {
            bar.classList.remove('is-run');
            void bar.offsetWidth;
            bar.classList.add('is-run');
        }
    };
    el.style.setProperty('--cycle', `${cycle}ms`);
    if (reduceMotion) return; // keep the first formulation still
    // Pause while the visitor is reading it
    el.addEventListener('pointerenter', () => {
        clearInterval(timer);
        bar.classList.remove('is-run');
    });
    el.addEventListener('pointerleave', play);
    new IntersectionObserver(([e]) => (e.isIntersecting ? play() : clearInterval(timer))).observe(el);
}
