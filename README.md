# Sanovex Biologicals — website

Laravel 13 · Tailwind CSS 4 · Vite 8 · Lenis smooth scroll. No jQuery, no UI framework: about 7 KB of gzipped JS and 9 KB of gzipped CSS.

## Run locally

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate   # first time only
php artisan migrate
npm run build        # or `npm run dev` while editing
php artisan serve
```

Tests: `php artisan test` checks every page for title, description, canonical, OG image, a single `<h1>` and valid JSON-LD. It also checks the sitemap, robots.txt and the enquiry form, including validation and the honeypot.

## Where to edit content

| What | File |
|---|---|
| Company details, phone, email, address, hours, nav, enquiry types, career roles | `config/site.php` |
| **Brands and therapeutic segments** (add a brand here; the products page, segment pages, sitemap and structured data all update) | `config/site.php` → `segments` |
| Page copy | `resources/views/pages/*.blade.php` |
| Page titles & meta descriptions | `app/Http/Controllers/PageController.php` |
| Colours, type scale, components | `resources/css/app.css` (`@theme` block at the top) |

**Product images:** every brand shows a generated 3D pack in its segment colour. To use a real photo, save it as `public/images/products/{brand-slug}.webp` (or `.png`/`.jpg`), for example `sanostat.webp` or `sano-gaba-nt.png`. Square images around 800×800 px with a transparent background work best. The photo replaces the drawn pack automatically on the products page, the segment pages and the quick view. No code change is needed.

Contact-form enquiries are saved in the `enquiries` table and emailed to `ENQUIRY_RECIPIENT`.

## Deploying to production

1. Set the `.env` values:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://sanovexbio.com
   SITE_URL=https://sanovexbio.com
   ENQUIRY_RECIPIENT=info@sanovexbio.com
   MAIL_MAILER=smtp           # plus MAIL_HOST / MAIL_PORT / MAIL_USERNAME / MAIL_PASSWORD
   ```
   Until `APP_ENV=production`, every page sends `noindex` and robots.txt blocks all crawlers. This keeps staging copies out of Google.
2. Build and cache:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan optimize        # caches config, routes, views and events
   ```
3. Point the web root at `public/`. `public/.htaccess` already enables gzip/brotli and one-year immutable caching for `/build/*`. On Nginx, add the equivalent `expires` and `gzip` rules.
4. Serve over HTTPS. The app sends HSTS and security headers automatically on secure requests.

Re-run `php artisan optimize` after any change to `config/site.php` or `.env`.

## SEO workflow

**Built in**
- A unique `<title>` and meta description on every page (descriptions are trimmed to 160 characters), plus canonical URLs on the production domain.
- Open Graph and Twitter cards with a 1200×630 share image (`public/og-image.png`).
- JSON-LD on every page: `Organization` (address, phone, hours), `WebSite`, `WebPage` and `BreadcrumbList`. The products and segment pages add an `ItemList` of `Drug` entries with each brand's active ingredients.
- A dedicated page per therapeutic segment (`/products/cardiovascular-healthcare` and so on), so brand and molecule searches land on focused pages.
- `/sitemap.xml` is generated from the config. `/robots.txt` adapts to the environment.
- 301 redirects for common legacy URLs (`/about-us`, `/contact-us` and others). See `routes/web.php`.
- Semantic HTML: one `h1` per page, breadcrumbs, landmark regions, accessible forms, alt-free decorative graphics.

**Performance (Core Web Vitals)**
- Fonts are self-hosted at build time and preloaded, with metric-matched fallbacks, so there is no layout shift from font loading.
- There are no third-party requests at all.
- Speculation rules prerender internal pages on hover, so navigation is near-instant in Chromium browsers.
- Native cross-document view transitions give smooth page changes with no JS router.
- The hero visual is pure CSS (no image to download), and motion respects `prefers-reduced-motion`.

**After launch**
1. Verify the domain in **Google Search Console** and **Bing Webmaster Tools**, then submit `https://sanovexbio.com/sitemap.xml`.
2. Create a **Google Business Profile** for the Indiranagar office. Use exactly the same name, address and phone as `config/site.php`.
3. Check structured data with the Rich Results Test and the Schema Markup Validator.
4. Run PageSpeed Insights on `/` and `/products`, then review CrUX field data monthly in Search Console.
5. Add LinkedIn and other profiles to `config/site.php` → `social`. They feed `sameAs` in the Organization schema.
6. When approved product information is ready, extend each brand entry (indications, pack sizes) to deepen the segment pages.
