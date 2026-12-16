/* ---------- Mobile menu ---------- */
const menu = document.querySelector('[data-menu]');
const opener = document.querySelector('[data-menu-open]');
const setMenu = (open) => {
    menu.toggleAttribute('data-open', open);
    opener.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
    (open ? menu.querySelector('[data-menu-close]') : opener).focus();
};
if (menu && opener) {
    opener.addEventListener('click', () => setMenu(true));
    menu.querySelector('[data-menu-close]').addEventListener('click', () => setMenu(false));
    menu.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') return setMenu(false);
        if (e.key !== 'Tab') return;
        const items = [...menu.querySelectorAll('a, button')];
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
