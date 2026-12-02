# Softrings Group of Companies — Corporate Website & Admin Dashboard

A complete, modern company-profile website for the **Softrings Group of Companies** —
Sri Lanka's authorised SLT-Mobitel dealer network, multi-brand mobile distributor,
Softrings mPOS terminal network and technical service group — with a full
content-management dashboard behind it.

Built with **HTML, CSS, JavaScript, PHP, Bootstrap 5 and MySQL**, with no build step
and no framework dependencies. Everything visible on the public site — colours,
fonts, logos, hero slides, divisions, branches, team, news, careers, FAQs, partners,
testimonials, animations and the softdealz.lk banner — is editable from `/admin`.

---

## Highlights

| Area | What you get |
| --- | --- |
| **Design** | Custom brand system (navy → blue gradient, green accent), 5 variable web fonts, glass sticky header, animated hero carousel, line-by-line headline reveals |
| **Motion** | Loader, scroll-progress bar, cursor glow, reveal engine (fade/zoom/flip/blur/clip/mask), staggered grids, Ken Burns hero, parallax, counters, marquee, spotlight cards, magnetic buttons, map pin pulses — all switchable and all `prefers-reduced-motion` aware |
| **Structure** | Home, About, Divisions (+ detail), Branches (interactive national map + Colombo-corridor zoom), softdealz.lk showcase, News (+ article), Careers (+ application), Contact (inquiry form), Track reference, Privacy, Terms, 404 |
| **Admin** | Dashboard stats, Posts (Quill editor), Hero slides, Divisions & items, Group entities, Branches, Team, Timeline, FAQs, Careers, Gallery, Partners, Testimonials, Inquiries, Applications, Newsletter, Media library, Settings (theme/branding/seo/contact/social/softdealz/home), Profile |
| **Theme engine** | 6 one-click palettes, 11 individual colour tokens, heading/body font pickers, corner radius, animation intensity, loader text, hero overlay strength, 8 experience toggles — applied live from the dashboard |
| **Performance** | Server-rendered HTML, ~115 KB CSS + ~20 KB JS of custom code (Bootstrap vendored), WebP `<picture>` variants, lazy loading with `fetchpriority` on the first hero, gzip, immutable caching for `/assets`, single DB query per list, no jQuery |
| **Responsive** | Verified from 360 px phones to 1440 px+ desktops; mobile sticky call/branch/inquiry bar; off-canvas nav; table and card layouts that reflow |
| **Accessibility** | Semantic landmarks, skip link, visible focus rings, ARIA on FAQ accordions / map pins / carousel, `prefers-reduced-motion` hard stop, keyboard-operable controls |

---

## Requirements

* PHP **8.1+** (tested on 8.3) with `pdo_mysql`, `gd` (or Imagick) for image optimisation
* MySQL **5.7+** or MariaDB **10.4+**
* Apache with `mod_rewrite` **or** Nginx **or** PHP's built-in server

The site deliberately avoids `mbstring`-only APIs, `intl` and composer packages so it
runs on commodity shared hosting.

---

## Installation

### 1. Get the files onto the server

Upload the repository contents to your web root (e.g. `public_html/`).

### 2. Create the database

```sql
CREATE DATABASE softrings CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'softrings'@'localhost' IDENTIFIED BY 'a-strong-password';
GRANT ALL PRIVILEGES ON softrings.* TO 'softrings'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Configure

Copy `.env.example` to `.env` and fill it in:

```ini
APP_ENV=production
APP_DEBUG=0
APP_URL=https://www.softrings.lk

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=softrings
DB_USER=softrings
DB_PASS=a-strong-password
```

`.env` is git-ignored. On a host that cannot use dotfiles, either set real
environment variables or edit the defaults in `config/config.php`.

Make `uploads/` writable:

```bash
chmod -R 775 uploads storage
```

### 4. Create the tables and seed the content

```bash
php tools/install.php
```

This runs `database/schema.sql` (18 tables), then `database/seed.sql` (all corporate
content: 52 settings, 5 entities, 4 divisions with 17 service items, 15 branches,
9 team members, 4 news posts, careers, FAQs, partners, testimonials, gallery).
Re-running it is safe — it asks before wiping existing data.

To load the SQL manually instead:

```bash
mysql -u softrings -p softrings < database/schema.sql
mysql -u softrings -p softrings < database/seed.sql
```

### 5. Sign in

```
URL:      https://your-domain/admin
Email:    admin@softrings.lk
Password: admin123
```

**Change this password immediately** from *Profile*.

### 6. Web-server routing

**Apache** — `.htaccess` is included and handles both the public front controller
and `/admin`:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^admin/(.*)$ admin/index.php [QSA,L]
RewriteRule ^(.*)$ index.php [QSA,L]
```

**Nginx**:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
location /admin {
    try_files $uri $uri/ /admin/index.php?$query_string;
}
# Safe because asset() appends ?v=<filemtime>: a changed file gets a new URL.
location ~ ^/(assets|uploads)/ {
    expires 1y;
    add_header Cache-Control "public, immutable";
    # If you ever disable the ?v= fingerprint, change this to
    #   add_header Cache-Control "public, max-age=0, must-revalidate";
    # otherwise visitors keep an old stylesheet for a year after a deploy.
}
```

**Local development** (no Apache needed):

```bash
php -S localhost:8000 router.php
```

`router.php` serves static files directly and routes everything else to the correct
front controller.

### 7. Uploads

`uploads/` must be web-writable. Uploaded images are re-encoded and resized to
1600 px (JPEG q82 / WebP q80) by `optimise_image()`; logos and favicons keep their
transparency. Files are stored under `uploads/<subdir>/YYYY/MM/` and served directly.

---

## The admin dashboard

Sign in at `/admin`.

| Section | Manages |
| --- | --- |
| **Dashboard** | Counts, recent inquiries, recent posts, quick actions |
| **Posts & News** | Titles, slugs, categories, excerpts, Quill rich-text body, cover images, publish state, view counters |
| **Hero Slides** | The three-slide home carousel: eyebrow, title, subtitle, two CTA buttons, background image |
| **Divisions / Group Entities** | The four operational divisions (with service items) and the five group companies |
| **Branches** | Address, province, district, GPS coordinates (which drive the map), phones, email, opening hours per weekday, service tags, category |
| **Team / Timeline / FAQs** | Leadership profiles, heritage milestones, question bank |
| **Careers** | Openings, locations, departments, summaries; applications arrive in the dashboard with CV downloads |
| **Gallery / Partners / Testimonials** | Image tiles, partner logos band (also feeds the marquee), client quotes |
| **Inquiries / Applications** | Full inquiry and job-application inboxes with statuses, internal notes and email reply links |
| **Newsletter** | Subscriber list |
| **Media Library** | Every uploaded file with size, date and delete |
| **Settings** | General, Logos & Branding, **Colour Theme + Animations**, Contact, Social, softdealz.lk, SEO, Home Content |
| **Profile** | Your name and password |

### Theme & experience controls

*Six presets* — Softrings Blue & Green, Ocean Teal, Royal Purple, Crimson & Gold,
Forest Green, Slate & Amber.

*Eleven colour tokens* — primary, primary-dark, primary-light, accent, accent-dark,
sky, background, alt background, text, muted text, border — each with a native colour
picker synced to a hex field.

*Fonts* — Plus Jakarta Sans, Inter, Sora, Manrope, Outfit or system UI, independently
for headings and body.

*Motion* — animation intensity (`Off` / `Subtle` / `Standard` / `Cinematic`), hero
overlay strength, loader wording, and individual switches for scroll animations,
the loading screen, cursor glow, scroll progress bar, partner marquee, sticky
hide-on-scroll header, back-to-top button and the mobile quick-contact bar.

Colours are emitted as CSS custom properties by `includes/theme.php`, so a saved
change restyles the entire public site immediately with no file edits.

---

## Project layout

```
index.php                 Public front controller — all routes + form handlers
router.php                PHP built-in-server router
.htaccess                 Apache routing + caching rules

config/config.php         Configuration, .env loader, paths, Asia/Colombo timezone
includes/
  db.php                  PDO layer with reconnect/retry, buffered queries
  functions.php           Escaping, settings cache, URLs, icons, CSRF, uploads, pagination
  auth.php                Session admin authentication
  theme.php               CSS-variable generator, presets
  map.php                 Lat/lng → map projection, pin layout, live open/closed status
  icons.php               266 inline Lucide icons (no icon font)
  sri-lanka-districts.php District geometry for the map

views/layouts/main.php    Public shell: header, nav, footer, loader, motion attributes
views/pages/*.php         One file per public page (16)

admin/index.php           Admin front controller — routing + all CRUD handlers
admin/lib/crud.php        Shared list/upload/toggle/delete/render helpers
admin/layouts/admin.php   Sidebar shell with live inquiry/application badges
admin/pages/*.php         One file per dashboard screen (24)

assets/css/
  site.css                Brand, layout, components
  motion.css              Loader, reveals, hero effects, micro-interactions
  admin.css               Dashboard styling
assets/js/
  site.js                 Live Colombo clock, FAQ, counters, mPOS calculator, map/filters
  motion.js               Loader, scroll progress, reveals, parallax, spotlight, tilt
  admin.js                Sidebar, Quill, confirms, colour sync, live theme preview
assets/fonts/             5 self-hosted variable fonts (OFL-1.1)
assets/images/            Optimised JPG + WebP imagery, logos, map outline, favicon

database/schema.sql       18 tables, MySQL 5.7 compatible, utf8mb4
database/seed.sql         Full corporate content
tools/install.php         CLI installer
tools/lint.php            Token-based PHP syntax checker
```

### Database tables

`settings`, `admins`, `posts`, `hero_slides`, `divisions`, `division_items`,
`entities`, `branches`, `team_members`, `timeline_events`, `faqs`, `careers`,
`applications`, `gallery_items`, `partners`, `testimonials`, `inquiries`,
`newsletter_subscribers`.

---

## Content notes

* **Head office** — the Colombo Corporate Office at No. 65/10, Piliyandala Road,
  Maharagama is presented as the group's Head Office complex, as requested.
* **softdealz.lk** — presented as the group's online marketplace (operated by
  Softrings Ecommerce (Pvt) Ltd) with showcase categories and outbound links.
  The cart/checkout remains on softdealz.lk; this site does not duplicate it.
* **Founding year** — 2000, from the corporate history (the softdealz.lk about page
  says 2001; the corporate timeline is used consistently).
* **Imagery** — hero, showroom, mPOS, accessories, hill-country and logistics
  photography comes from the existing corporate site. Team portraits are generated
  monogram placeholders; replace them from *Team* in the dashboard with real photos.
* **Company data** — entities, addresses, phones, opening hours, leadership emails
  and history are taken from the Softrings corporate profile.

---

## Responsiveness & performance

* Tested at 360, 390, 768, 1024, 1280 and 1440 px.
* Mobile: off-canvas navigation, stacked hero CTAs, single-column cards, a
  four-action sticky bar (Call · Branches · Inquiry · Shop) and a raised back-to-top
  button above it.
* All decorative motion stops under `prefers-reduced-motion: reduce`, and the
  dashboard can turn it off globally.
* Images ship as `<picture>` with WebP sources and lazy loading; only the first hero
  image loads eagerly with `fetchpriority="high"`.
* Static assets are safe to cache for a year because `asset_versioned()` puts the
  file's modification time in the URL (`site.css?v=1796199129`); bump the file and
  every browser fetches the new copy. HTML is always revalidated.
* **If you turn off the `?v=` fingerprint, switch assets to
  `Cache-Control: public, max-age=0, must-revalidate`.** Otherwise a visitor who
  cached an old stylesheet keeps the old layout for a year — the single most
  confusing failure mode when verifying responsive fixes.
* No jQuery, no icon font, no CSS framework beyond Bootstrap's grid/components.

---

## Security

* PDO prepared statements everywhere (native prepares, no string interpolation).
* CSRF tokens on every admin POST and every public form.
* `password_hash()` / `password_verify()` with bcrypt for admin accounts.
* Session regeneration on login; login throttling via `admins.last_login_at`.
* All output escaped through `e()` / `e_html()`; rich-text post bodies are the only
  intentionally unescaped fields and are admin-authored.
* Uploads validated by extension + MIME, re-encoded through GD (stripping payloads),
  stored outside executable paths and never trusted for type.
* `.env`, `storage/logs` and raw uploads are excluded from version control.

---

## Licence & credits

* Application code: © Softrings Group of Companies.
* Bootstrap 5.3.3 — MIT (`assets/vendor-bootstrap-LICENSE.txt`).
* Quill 2.0.3 — BSD-3-Clause (`assets/vendor-quill-LICENSE.txt`).
* Lucide icons — ISC.
* Inter, Plus Jakarta Sans, Sora, Manrope, Outfit — SIL Open Font License 1.1.
* Sri Lanka outline derived from `@svg-maps/sri-lanka` / MapSVG, CC BY 4.0.
