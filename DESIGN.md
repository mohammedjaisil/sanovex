# Sanovex Biologicals — design system

**Direction: clinical calm.** An institutional pharmaceutical look: generous white space, one brand colour, serif display headings, square-cut imagery and hairline structure. Credibility comes from restraint and real product imagery, not effects.

**Reference sites studied (December 2026):** Novartis, Roche, Sanofi, Cipla, Glenmark, Lupin, Zydus and Mankind.
- Novartis and Roche: headline first, then a wide image band; single accent; light, large headings; resource tiles per audience.
- Glenmark: serif display headings; fact tiles with icons; image cards per therapy area.
- Cipla and Zydus: fact rows; photo-plus-colour split panels.
- Lupin: one full-bleed brand-colour band for the story section.
- Sanofi: a single large statement sentence between sections.

## Colour

| Token | Value | Role |
|---|---|---|
| `paper` | `#FFFFFF` | Page background |
| `mist` | `#F2F5F5` | Alternate section bands, card stages |
| `line` | `#DCE3E5` | Hairline borders and dividers |
| `ink` | `#0F2530` | Headings and body text |
| `ink-2` | `#3C5260` | Secondary text |
| `ink-3` | `#66787F` | Captions, meta, placeholders (4.6:1 on white) |
| `teal` | `#0B6E6E` | **Primary**: buttons, links, active states, focus |
| `teal-deep` | `#074F4F` | Button hover; text on mint |
| `brand` | `#073F43` | Deep brand band (network section, footer, fact tile) |
| `mint` | `#DCEFEA` | Tints behind imagery and icons |
| `mint-on-dark` | `#9FD8CC` | Highlights and links on `brand`/`ink` grounds |
| Segment hues | see `config/site.php` | Product artwork and segment markers only, never UI chrome |
| `error` | `#B3261E` | Form errors |

## Typography

- **Display: Newsreader**, weights 400 and 500, for h1–h3 and statements. It is never bold and never italic-for-emphasis.
- **Text: Hanken Grotesk**, weights 400, 500 and 600, for body, UI, labels and brand names (600). Brand names are set in uppercase as printed on the packs.

| Step | Size | Line height | Use |
|---|---|---|---|
| display | 44 → 84px (fluid) | 1.02 | Home hero |
| h1 | 38 → 64px | 1.05 | Page titles |
| h2 | 30 → 46px | 1.1 | Section titles |
| h3 | 21 → 26px | 1.25 | Card and item titles |
| lede | 18 → 21px | 1.55 | Intro paragraphs |
| body | 17px | 1.65 | Running text, max 68ch |
| small | 14px | 1.5 | Meta, captions |

## Spacing and layout

- 4px base scale (Tailwind default).
- Content width is 84rem with 20–48px gutters.
- Sections use 72–144px vertical padding (fluid).
- Everything is left-aligned on a 12-column grid, with image and text splits at 7/5 or 6/6. Nothing is centred except the 404 page.

## Shape and depth

- Radius: 4px (`rounded`) for buttons, inputs, cards and images; full rounding only for dots and segment chips.
- No drop shadows on cards; structure comes from 1px `line` borders and `mist` bands. The only shadow is the soft floor shadow under product artwork.

## Components

- **Buttons:** primary (teal fill, white text), secondary (1px ink outline), and quiet (text link, teal, underlined on hover, with a trailing arrow icon). Hover darkens or fills; focus shows a 2.5px teal ring offset by 3px; disabled is 40% opacity.
- **Links in text:** teal with an underline at 30% that becomes solid on hover.
- **Inputs:** 1.5px `line` border and 4px radius; teal border plus 4px teal halo on focus; error border plus message below.
- **Cards:** white with a 1px `line` border and 4px radius, image on top (square-cut), then a small label, a serif title and a quiet link.
- **Fact tiles:** a line icon, a serif number and a small label, separated by vertical hairlines.
- **Navigation:** a utility bar (phone, email, careers) above a white main bar; the active page is underlined in teal.
- **Footer:** `brand` ground, white text and mint-on-dark links.

## Imagery and icons

- **Product imagery:** 3D carton and blister still-lifes on segment-tinted studio backdrops with a floor shadow. A real pack photo dropped into `public/images/products/{slug}.webp` replaces the artwork automatically.
- **Photography slots:** `<x-photo name="…">` loads `public/images/site/{name}.jpg|webp`. Until a photo exists, it shows a designed teal duotone panel. Use real photos of the team, office, pharmacists and partners, with natural light and no staged stock smiles.
- **Icons:** one custom line set (24px grid, 1.6 stroke) in `resources/views/components/icon.blade.php`. Never emoji.
- **Motion:** one entrance sequence per page (hero), quiet reveals on scroll and hover feedback. Everything respects `prefers-reduced-motion`.

## Home page: "the lab at night"

The home page is the one place the system turns dark and kinetic; inner pages stay calm and light.

- **Hero** (`.lab`, night `#05282b` → `#031a1d`): the Sanovex capsule drawn as a live 3D point cloud
  (`resources/js/lab.js`, Canvas 2D, loaded only on this page). It assembles on load, leans toward the
  pointer, parts around the cursor, takes the colour of the brand shown in the readout card, and
  disperses as you scroll. The header turns light-on-dark while over the hero (`data-dark`).
- **Readout card**: cycles through all 24 formulations, pauses on hover.
- **Segments journey** (`.segs`): on wide screens with a mouse, vertical scroll moves seven segment
  panels sideways (pinned); on touch it is a native swipe row. The hue bars show progress.
- **Brand index** (`.bindex` + `.bpreview`): every brand in one list; the sticky preview shows the pack.
- **Night band** (`.night`): the five pillars plus the partner network.
- Motion budget: one orchestrated moment (the capsule assembling); everything else answers the
  visitor (pointer, scroll, hover). All of it stops under `prefers-reduced-motion`.
