import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

/* ---------- Smooth scrolling (mouse wheel, trackpad and in-page links) ---------- */
const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    anchors: { offset: -96 },
    prevent: (node) => node.closest('.mobile-menu'),
});
const raf = (time) => {
    lenis.raf(time);
    requestAnimationFrame(raf);
};
requestAnimationFrame(raf);

/* ---------- Mobile menu ---------- */
const menu = document.querySelector('[data-menu]');
const opener = document.querySelector('[data-menu-open]');
const setMenu = (open) => {
    menu.toggleAttribute('data-open', open);
    opener.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
    open ? lenis.stop() : lenis.start();
    (open ? menu.querySelector('button[data-menu-close]') : opener).focus();
};
if (menu && opener) {
    opener.addEventListener('click', () => setMenu(true));
    menu.querySelectorAll('[data-menu-close]').forEach((el) => el.addEventListener('click', () => setMenu(false)));
    menu.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') return setMenu(false);
        if (e.key !== 'Tab') return;
        const items = [...menu.querySelectorAll('a, button, summary')].filter((el) => el.offsetParent !== null);
        const edge = e.shiftKey ? items[0] : items.at(-1);
        if (document.activeElement === edge) {
            e.preventDefault();
            (e.shiftKey ? items.at(-1) : items[0]).focus();
        }
    });
    // Leaving the mobile layout (rotation, resize) must not leave the page locked.
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (e) => {
        if (e.matches && menu.hasAttribute('data-open')) setMenu(false);
    });
}

/* ---------- Product filter and search ---------- */
const register = document.querySelector('[data-register]');
if (register) {
    const cards = [...register.querySelectorAll('[data-brand]')];
    const chips = [...document.querySelectorAll('[data-filter]')];
    const search = document.querySelector('[data-search]');
    const status = document.querySelector('[data-register-status]');
    const empty = document.querySelector('[data-register-empty]');
    let segment = 'all';
    const apply = () => {
        const q = search.value.trim().toLowerCase();
        let shown = 0;
        cards.forEach((card) => {
            card.hidden = !((segment === 'all' || card.dataset.segment === segment) && card.dataset.brand.includes(q));
            if (!card.hidden) shown++;
        });
        empty.hidden = shown !== 0;
        status.textContent = `${shown} ${shown === 1 ? 'product' : 'products'} shown`;
    };
    const select = document.querySelector('[data-filter-select]');
    const setSegment = (value) => {
        segment = value;
        select.value = value;
        chips.forEach((c) => c.setAttribute('aria-pressed', String(c.dataset.filter === value)));
        apply();
    };
    chips.forEach((chip) => chip.addEventListener('click', () => setSegment(chip.dataset.filter)));
    select.addEventListener('change', () => setSegment(select.value));
    search.addEventListener('input', apply);
}

/* ---------- Fade in / out on scroll ---------- */
if ('IntersectionObserver' in window) {
    const targets = [
        ...document.querySelectorAll('main > section:not([data-slider]), main > div'),
        ...document.querySelectorAll('main section ul > li, main section dl > div'),
    ];
    const observer = new IntersectionObserver(
        (entries) => entries.forEach((e) => e.target.classList.toggle('is-visible', e.isIntersecting)),
        { threshold: 0, rootMargin: '0px 0px -8% 0px' },
    );
    targets.forEach((el) => {
        // Stagger items in the same list
        const li = el.matches('li, dl > div') ? [...el.parentElement.children].indexOf(el) % 4 : 0;
        el.style.setProperty('--reveal-delay', `${li * 90}ms`);
        el.classList.add('reveal');
        observer.observe(el);
    });
}

/* ---------- Home video band: pause / play ---------- */
const video = document.querySelector('[data-video]');
const videoToggle = document.querySelector('[data-video-toggle]');
if (video && videoToggle) {
    videoToggle.addEventListener('click', () => {
        const paused = !video.paused;
        paused ? video.pause() : video.play();
        videoToggle.setAttribute('aria-pressed', String(paused));
        videoToggle.setAttribute('aria-label', paused ? 'Play background video' : 'Pause background video');
    });
}

/* ---------- Home hero slider ---------- */
const slider = document.querySelector('[data-slider]');
if (slider) {
    const track = slider.querySelector('[data-slider-track]');
    const slides = [...slider.querySelectorAll('[data-slide]')];
    const dots = [...slider.querySelectorAll('[data-slider-dot]')];
    let current = 0;
    let timer = null;
    const go = (i) => {
        current = (i + slides.length) % slides.length;
        track.style.transform = `translateX(-${current * 100}%)`;
        slides.forEach((s, n) => {
            s.toggleAttribute('inert', n !== current);
            s.setAttribute('aria-hidden', String(n !== current));
        });
        dots.forEach((d, n) => (n === current ? d.setAttribute('aria-current', 'true') : d.removeAttribute('aria-current')));
    };
    const stop = () => clearInterval(timer);
    const start = () => {
        stop();
        timer = setInterval(() => go(current + 1), 5000);
    };
    slider.querySelector('[data-slider-prev]').addEventListener('click', () => { go(current - 1); start(); });
    slider.querySelector('[data-slider-next]').addEventListener('click', () => { go(current + 1); start(); });
    dots.forEach((d) => d.addEventListener('click', () => { go(Number(d.dataset.sliderDot)); start(); }));
    slider.addEventListener('focusin', stop);
    slider.addEventListener('focusout', (e) => slider.contains(e.relatedTarget) || start());
    // Swipe on touch screens
    let x0 = null;
    slider.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; stop(); }, { passive: true });
    slider.addEventListener('touchend', (e) => {
        if (x0 === null) return;
        const dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 40) go(current + (dx < 0 ? 1 : -1));
        x0 = null;
        start();
    });
    start();
}

/* ---------- Header dropdowns: Escape closes them (they open on hover and focus via CSS) ---------- */
document.querySelectorAll('.nav-item').forEach((item) => {
    item.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        item.toggleAttribute('data-closed', true);
        item.querySelector('a').focus();
    });
    item.addEventListener('mouseleave', () => item.removeAttribute('data-closed'));
    item.addEventListener('focusout', (e) => item.contains(e.relatedTarget) || item.removeAttribute('data-closed'));
});
