# Sanovex Biologicals: design system

Corporate pharmaceutical design built on the client's logo and reference sites: Lividus (contact bar, rounded hero, overlapping photos, tinted panels), Cipla (fact cards, photo tiles, careers band) and Lupin (full-width colour sections).

**Rules from the client:** no animations, no decorative fonts, no shop features. Every product button is "Get a quote".

| Token | Value | Role |
|---|---|---|
| `brand` | `#20A68A` | Logo green: logo, icons, highlights. Not behind small white text (3:1 contrast) |
| `green` | `#12806A` | Buttons, links, green panels (logo green darkened so white text passes WCAG AA) |
| `navy` | `#123B63` | Logo navy: headings, top bar, footer, photo overlays |
| `tint` / `mist` | `#E8F6F2` / `#F2F7FA` | Section backgrounds |
| `line` | `#D8E3EA` | Borders |

- **Font:** Inter only (400, 500, 600).
- **Logo:** `<x-logo />` (add `inverse` for white on dark), traced from the client's vector file. SVG copies are in `public/images/brand/`.
- **Content rule:** no customer counts, certifications, testimonials or partner logos unless the client supplies real ones.

## Images
- `public/images/packs/`: illustrative renders. A real photo in `public/images/products/` overrides the render.
- `public/images/site/`: stock photos, free for commercial use, with phone sizes in `thumb/` and therapy-area tiles in `area/`.

| File | Source |
|---|---|
| home-hero, about, about-2, quality, careers, why | Pexels 8863043, 13119976, 11589208, 3735747, 4308091, 4266938 |
| area/ cardiovascular, nutritional, gastrointestinal, diabetic | Pexels 14558560, 3873135, 7298905, 16984200 |
| area/ pain, anti-infective, general | Pexels 8763984, 8413428, 7578806 |
| market, business, contact, products, segment | Unsplash photo-1586528116311, photo-1551836022, photo-1576602976047, photo-1631549916768, photo-1471864190281 |

## Page openings

Only the home page has a photo hero. Inner pages use `<x-page-hero variant="split|center|navy|tint|plain">`, which has no photo banner, so each page opens differently.
