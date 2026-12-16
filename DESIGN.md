# Sanovex Biologicals: design system

Photo-led pharmacy layout based on the client's reference (December 2026). **No animations or transitions**: no smooth scrolling, reveals, parallax or hover movement.

| Token | Value | Role |
|---|---|---|
| `teal` | `#36807A` | Buttons, icon tiles, footer (reference teal, darkened slightly so white text passes WCAG AA) |
| `forest` | `#173F3A` | Section headings |
| `mist` | `#F7FEFE` | Alternate section bands |
| `stage` | `#ECF3F3` | Product card background |
| `aqua` / `lilac` / `sand` | `#D7F0F3` / `#ECECF8` / `#F7F1E1` | Segment tiles and the contact panel |

- **Headings:** Syne 500 (h1, h2). **Text and UI:** Inter 400, 500, 600.
- **Radius:** buttons 10px, cards 16px, tiles 20px.
- **Product cards:** segment, brand, composition and a "Get a quote" button. No prices, ratings or cart: this is not a shop.
- **Content rule:** do not add customer counts, ratings, testimonials or hospital logos unless the client supplies real ones.

## Images
- `public/images/packs/`: illustrative renders. A real photo in `public/images/products/` overrides the render.
- `public/images/site/`: stock photos (Pexels and Unsplash licences, free for commercial use), with phone sizes in `thumb/`. To replace one, save both files under the same name.

| File | Source |
|---|---|
| home-hero, about, why | Pexels 4266936, 4266931, 4266938 |
| quality, market, business | Unsplash photo-1584308666744, photo-1586528116311, photo-1551836022 |
| careers, contact, products, segment | Unsplash photo-1556761175, photo-1576602976047, photo-1631549916768, photo-1471864190281 |
