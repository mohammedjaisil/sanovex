import Lenis from 'lenis';

const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
root.classList.add('js');

/* ---------- Smooth scrolling ---------- */
let lenis = null;
if (!reduceMotion) {
    lenis = new Lenis({
        duration: 1.1,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        anchors: { offset: -88 },
        autoRaf: true,
    });
}

/* ---------- Header state ---------- */
const header = document.querySelector('[data-header]');
const darkHero = document.querySelector('[data-lab]');
const onScroll = () => {
    if (!header) return;
    header.toggleAttribute('data-scrolled', window.scrollY > 12);
    // Over the dark home hero the header turns light-on-dark.
    if (darkHero) header.toggleAttribute('data-dark', darkHero.getBoundingClientRect().bottom > 80);
};
onScroll();
// Lenis drives native scroll position, so the window scroll event covers both modes.
window.addEventListener('scroll', onScroll, { passive: true });

/* ---------- Mobile menu ---------- */
const menu = document.querySelector('[data-menu]');
const openers = document.querySelectorAll('[data-menu-open]');
const closers = document.querySelectorAll('[data-menu-close]');
const setMenu = (open) => {
    if (!menu) return;
    menu.toggleAttribute('data-open', open);
    menu.setAttribute('aria-hidden', String(!open));
    menu.inert = !open;
    openers.forEach((b) => b.setAttribute('aria-expanded', String(open)));
    if (open) {
        lenis?.stop();
        menu.querySelector('a, button')?.focus();
    } else {
        lenis?.start();
    }
};
if (menu) menu.inert = true;
openers.forEach((b) => b.addEventListener('click', () => setMenu(true)));
closers.forEach((b) => b.addEventListener('click', () => setMenu(false)));
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu?.hasAttribute('data-open')) {
        setMenu(false);
        openers[0]?.focus();
    }
});

/* ---------- Blister pack light ---------- */
const stage = document.querySelector('[data-blister]');
if (stage && !reduceMotion && window.matchMedia('(pointer: fine)').matches) {
    let frame = 0;
    window.addEventListener(
        'pointermove',
        (e) => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => {
                stage.style.setProperty('--mx', (e.clientX / window.innerWidth).toFixed(3));
                stage.style.setProperty('--my', (e.clientY / window.innerHeight).toFixed(3));
            });
        },
        { passive: true },
    );
}

/* ---------- Reveal on scroll, staggered per batch ---------- */
const revealIO =
    'IntersectionObserver' in window
        ? new IntersectionObserver(
              (entries) => {
                  let n = 0;
                  entries.forEach((entry) => {
                      if (!entry.isIntersecting) return;
                      const el = entry.target;
                      el.style.setProperty('--rd', `${Math.min(n++, 8) * 70}ms`);
                      el.classList.add('is-in');
                      revealIO.unobserve(el);
                      // Clear the stagger delay so later hover transitions respond instantly.
                      setTimeout(() => el.style.removeProperty('--rd'), 1200);
                  });
              },
              { rootMargin: '0px 0px -8% 0px' },
          )
        : null;
document.querySelectorAll('[data-reveal]').forEach((el) => (revealIO ? revealIO.observe(el) : el.classList.add('is-in')));

/* ---------- Count-up numbers ---------- */
document.querySelectorAll('[data-count]').forEach((el) => {
    const target = +el.dataset.count;
    if (reduceMotion || !target) return;
    const start = performance.now();
    const tick = (now) => {
        const p = Math.min((now - start) / 1200, 1);
        el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(tick);
    };
    el.textContent = '0';
    setTimeout(() => requestAnimationFrame(tick), 500);
});

/* ---------- Product filter (animated with View Transitions) ---------- */
const register = document.querySelector('[data-register]');
if (register) {
    const cards = [...register.querySelectorAll('[data-brand]')];
    const chips = [...document.querySelectorAll('[data-filter]')];
    const search = document.querySelector('[data-search]');
    const status = document.querySelector('[data-register-status]');
    const empty = document.querySelector('[data-register-empty]');
    let segment = 'all';

    const apply = () => {
        const q = (search?.value ?? '').trim().toLowerCase();
        let shown = 0;
        cards.forEach((card) => {
            const match = (segment === 'all' || card.dataset.segment === segment) && (!q || card.dataset.brand.includes(q));
            card.hidden = !match;
            if (match) {
                shown++;
                card.classList.add('is-in'); // filtered-in cards appear immediately
            }
        });
        if (empty) empty.hidden = shown !== 0;
        if (status) status.textContent = `${shown} ${shown === 1 ? 'brand' : 'brands'} shown`;
    };
    const animate = (fn) => (document.startViewTransition && !reduceMotion ? document.startViewTransition(fn) : fn());

    chips.forEach((chip) =>
        chip.addEventListener('click', () => {
            segment = chip.dataset.filter;
            chips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
            animate(apply);
            const top = document.getElementById('brands');
            if (top && top.getBoundingClientRect().bottom < 0) lenis ? lenis.scrollTo(top, { offset: -90 }) : top.scrollIntoView();
        }),
    );
    let debounce;
    search?.addEventListener('input', () => {
        clearTimeout(debounce);
        debounce = setTimeout(() => animate(apply), 120);
    });

    // Shadow under the filter bar once it sticks.
    const bar = document.querySelector('[data-filter-bar]');
    if (bar) {
        const sentinel = document.createElement('div');
        bar.before(sentinel);
        new IntersectionObserver(([e]) => bar.toggleAttribute('data-stuck', !e.isIntersecting), { rootMargin: '-80px 0px 0px 0px' }).observe(sentinel);
    }
}

/* ---------- Product quick view ---------- */
const dialog = document.querySelector('[data-quickview-dialog]');
if (dialog) {
    const $ = (sel) => dialog.querySelector(sel);
    const open = (btn) => {
        const card = btn.closest('.product-card');
        const d = btn.dataset;
        dialog.style.setProperty('--hue', card.style.getPropertyValue('--hue'));
        const visual = card.querySelector('.pack, .pack-photo').cloneNode(true);
        visual.classList.remove('pack--md');
        visual.classList.add(visual.classList.contains('pack') ? 'pack--xl' : 'pack-photo--xl');
        $('[data-qv-stage]').replaceChildren(visual);
        $('[data-qv-name]').textContent = d.name;
        $('[data-qv-composition]').textContent = d.composition;
        $('[data-qv-segment-name]').textContent = d.segmentName;
        $('[data-qv-segment]').href = d.segmentUrl;
        $('[data-qv-segment-btn]').href = d.segmentUrl;
        $('[data-qv-enquire]').href = d.enquireUrl;
        dialog.returnFocus = btn;
        dialog.showModal();
        lenis?.stop();
        history.replaceState(null, '', `#${card.id}`);
    };
    const close = () => dialog.close();
    document.querySelectorAll('[data-quickview]').forEach((btn) => btn.addEventListener('click', () => open(btn)));
    dialog.querySelector('[data-quickview-close]').addEventListener('click', close);
    dialog.addEventListener('click', (e) => e.target === dialog && close()); // backdrop click
    dialog.addEventListener('close', () => {
        lenis?.start();
        dialog.returnFocus?.focus({ preventScroll: true });
        history.replaceState(null, '', location.pathname + location.search);
    });

    // Deep link: /products#sanostat opens that product.
    const fromHash = location.hash && document.querySelector(`${CSS.escape ? '#' + CSS.escape(location.hash.slice(1)) : location.hash} [data-quickview]`);
    if (fromHash) {
        const go = () => setTimeout(() => open(fromHash), 400);
        document.prerendering ? document.addEventListener('prerenderingchange', go, { once: true }) : go();
    }
}

/* ---------- Featured shelf: vertical scroll drives a sideways glide ---------- */
const shelf = document.querySelector('[data-shelf]');
if (shelf && !reduceMotion) {
    const track = shelf.querySelector('[data-shelf-track]');
    const wide = window.matchMedia('(min-width: 64rem) and (pointer: fine)');
    let distance = 0;
    let frame = 0;

    const measure = () => {
        if (!wide.matches) {
            shelf.classList.remove('shelf--pinned');
            shelf.style.removeProperty('--shelf-h');
            track.style.transform = '';
            return;
        }
        shelf.classList.add('shelf--pinned');
        distance = Math.max(0, track.scrollWidth - window.innerWidth);
        shelf.style.setProperty('--shelf-h', `${window.innerHeight + distance}px`);
        update();
    };
    const update = () => {
        if (!shelf.classList.contains('shelf--pinned')) return;
        const rect = shelf.getBoundingClientRect();
        const progress = Math.min(1, Math.max(0, -rect.top / Math.max(1, rect.height - window.innerHeight)));
        track.style.transform = `translate3d(${-progress * distance}px, 0, 0)`;
        shelf.style.setProperty('--p', progress.toFixed(4));
    };
    window.addEventListener('scroll', () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(update);
    }, { passive: true });
    // Touch and narrow screens swipe the track natively; the progress bar follows it.
    track.addEventListener('scroll', () => {
        if (shelf.classList.contains('shelf--pinned')) return;
        const max = track.scrollWidth - track.clientWidth;
        shelf.style.setProperty('--p', max > 0 ? (track.scrollLeft / max).toFixed(4) : 0);
    }, { passive: true });
    window.addEventListener('resize', measure);
    wide.addEventListener('change', measure);
    document.fonts?.ready.then(measure);
    measure();
}

/* ---------- Register rows: pack peek follows the cursor ---------- */
document.querySelectorAll('[data-register-peek] .register-row').forEach((row) => {
    row.addEventListener('pointermove', (e) => {
        const r = row.getBoundingClientRect();
        row.style.setProperty('--px', `${e.clientX - r.left + 90}px`);
    });
});

/* ---------- Words light up as the statement scrolls through view ---------- */
document.querySelectorAll('[data-words]').forEach((block) => {
    const words = [...block.querySelectorAll('.word')];
    if (reduceMotion) return words.forEach((w) => w.classList.add('is-lit'));
    let frame = 0;
    const update = () => {
        const r = block.getBoundingClientRect();
        const vh = window.innerHeight;
        const progress = Math.min(1, Math.max(0, (vh * 0.85 - r.top) / (vh * 0.55)));
        const lit = Math.round(progress * words.length);
        words.forEach((w, i) => w.classList.toggle('is-lit', i < lit));
    };
    window.addEventListener('scroll', () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(update);
    }, { passive: true });
    update();
});

/* ---------- Home hero: particle capsule + formulation readout (loaded only on the home page) ---------- */
if (darkHero) {
    import('./lab.js').then(({ initCapsule, initReadout }) => {
        const canvas = darkHero.querySelector('[data-capsule]');
        if (canvas?.getContext) initCapsule(canvas, darkHero, reduceMotion);
        const readout = darkHero.querySelector('[data-readout]');
        if (readout) initReadout(readout, darkHero, reduceMotion);
    });
}

/* ---------- Brand index: the preview follows the row under the pointer or focus ---------- */
const preview = document.querySelector('[data-index-preview]');
if (preview) {
    const packs = [...preview.querySelectorAll('[data-index-pack]')];
    const rows = [...document.querySelectorAll('[data-index-row]')];
    const name = preview.querySelector('[data-index-name]');
    const comp = preview.querySelector('[data-index-comp]');
    const seg = preview.querySelector('[data-index-seg]');
    let current = -1;
    const select = (row) => {
        const i = +row.dataset.indexRow;
        if (i === current) return;
        current = i;
        rows.forEach((r) => r.classList.toggle('is-active', r === row));
        packs.forEach((p, n) => p.classList.toggle('is-active', n === i));
        preview.style.setProperty('--hue', row.style.getPropertyValue('--hue'));
        name.textContent = row.querySelector('.bindex__name').textContent;
        comp.textContent = row.querySelector('.bindex__comp').textContent;
        seg.textContent = row.querySelector('.bindex__seg').textContent;
    };
    rows.forEach((row) => {
        row.addEventListener('pointerenter', () => select(row));
        row.addEventListener('focus', () => select(row));
    });
    if (rows[0]) select(rows[0]);
}

/* ---------- Footer year ---------- */
document.querySelectorAll('[data-year]').forEach((el) => (el.textContent = new Date().getFullYear()));
