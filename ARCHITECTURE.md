# ARCHITECTURE.md — Client Company Website

> **Project:** Pratama Jaya Teknik — company website (tent & event equipment rental)
> **Domain:** pratamajayateknik.com
> **Stack:** Laravel 13 · MySQL 8 · Filament v5 (admin CMS) · Blade + Tailwind CSS · Vite
> **Goals, in priority order:**
> 1. **SEO first.** Fast, server-rendered pages with complete metadata and structured data that rank for local searches.
> 2. **Everything editable.** Every piece of text, image, price and SEO field on the public site can be changed from the Filament admin. Nothing is hard-coded in Blade.
> 3. **Easy for a non-technical client.** The admin uses clear labels in Bahasa Indonesia, previews and sensible defaults.

---

## 1. High-level overview

```
                ┌──────────────────────────────────────────────┐
  Visitor ────► │  Public site (Blade SSR, Tailwind, Alpine)   │
  Googlebot     │  /  /layanan  /layanan/{slug}  /tentang-kami │
                │  /artikel  /artikel/{slug}  /sitemap.xml     │
                └───────────────┬──────────────────────────────┘
                                │ read (cached)
                ┌───────────────▼──────────────────────────────┐
                │  Laravel 13 application                      │
                │  Controllers → Services → Eloquent models    │
                │  SEO layer (meta, schema.org, sitemap)       │
                │  Response cache + model observers            │
                └───────────────┬──────────────────────────────┘
                                │ read/write
  Client admin ────► Filament v5 panel (/admin)  ──►  MySQL 8
                                │
                                └──► Storage (public disk / S3-compatible)
                                     images → WebP + responsive sizes
```

### Key decisions

| Decision | Choice | Why |
|---|---|---|
| Rendering | **Blade server-side rendering**, no SPA | Google gets full HTML on the first request. Best for SEO and Core Web Vitals. |
| Interactivity | Alpine.js for small bits (menu, accordion, gallery lightbox) | Very little JS, so pages stay fast. |
| Styling | Tailwind CSS via Vite | Small, purged CSS. Uses the same design tokens as the Filament theme. |
| CMS | Filament v5 at `/admin` | Clean admin UI out of the box. Forms, tables, media and settings in one place. |
| Content model | **Structured models + flexible page blocks** | Services and prices get real tables. Page layouts get a block builder the client can reorder. |
| Settings | `spatie/laravel-settings` + Filament settings plugin | Site-wide content (contact, WhatsApp, address, social links, default SEO) lives in one editable place. |
| Media | `spatie/laravel-medialibrary` + Filament plugin | Automatic WebP conversions, responsive `srcset`, alt text per image. |
| Caching | Full-page response cache, cleared on content save | Cached pages respond in milliseconds. Edits still appear right away. |

### Requirements

- **PHP 8.3+** (Laravel 13 minimum). Check the hosting before starting.
- Filament v5 needs **Livewire v4**. It is installed automatically with Filament.
- MySQL 8.0+ (utf8mb4).
- Node 20+ for building assets with Vite.

---

## 2. Site map (public routes)

Based on the agreed structure: Layanan and Daftar Harga are one menu, Galeri is removed, info pages are folded into Home / Tentang Kami, and Kontak sits on Home.

| URL | Page | Content source |
|---|---|---|
| `/` | Home (hero, highlight services, keunggulan, testimonials, FAQ, **kontak section**) | `Page` (slug `home`) blocks + `SiteSettings` |
| `/layanan` | Layanan & Daftar Harga, all categories with prices | `ServiceCategory` + `Service` + `PriceItem` |
| `/layanan/{category-slug}` | One category, e.g. tenda roder, tenda sarnafil, kursi & meja | `ServiceCategory` |
| `/layanan/{category-slug}/{service-slug}` | Service detail: photos, specs, price table, CTA | `Service` |
| `/tentang-kami` | About, company history, area layanan | `Page` (slug `tentang-kami`) blocks |
| `/artikel` · `/artikel/{slug}` | Blog / tips (optional, but strongly recommended for SEO) | `Post` |
| `/{slug}` | Any extra page the client creates (e.g. syarat & ketentuan) | `Page` |
| `/sitemap.xml` | Auto-generated sitemap | generated |
| `/robots.txt` | Dynamic robots file | generated from settings |

**URL rules**
- Lowercase, hyphenated, Indonesian keywords (`/layanan/tenda-sarnafil`).
- No trailing slash. One canonical version per URL. Force HTTPS and non-www (or www, pick one) with a 301.
- When a slug changes, a **301 redirect is created automatically** (see §5.4).

---

## 3. Data model (MySQL)

### 3.1 Content tables

```
pages
  id, title, slug (unique), blocks (json), status (draft|published),
  published_at, sort_order, timestamps

service_categories
  id, name, slug (unique), short_description, description (longtext),
  icon, sort_order, is_active, timestamps

services
  id, service_category_id (fk), name, slug (unique per category),
  excerpt, description (longtext), specifications (json: [{label, value}]),
  is_featured, is_active, sort_order, timestamps

price_items
  id, service_id (fk), label (e.g. "Ukuran 5x5 m"), price (unsigned bigint, rupiah),
  unit (e.g. "/hari", "/unit"), price_note (e.g. "belum termasuk ongkir"),
  is_negotiable, sort_order, timestamps

testimonials
  id, name, role_or_event, quote, rating (1-5), is_active, sort_order, timestamps

faqs
  id, question, answer, faqable_type, faqable_id (nullable: global or per service),
  sort_order, is_active, timestamps

posts            (optional blog)
  id, title, slug, excerpt, body (longtext), author_id, status,
  published_at, timestamps

post_categories / post_tags + pivots   (optional)
```

### 3.2 SEO & system tables

```
seo_meta                          (polymorphic, one row per page/service/category/post)
  id, seoable_type, seoable_id,
  meta_title, meta_description, focus_keyword,
  canonical_url (nullable), robots (index,follow | noindex,...),
  og_title, og_description, (og image via media library),
  schema_type (nullable override), timestamps

redirects
  id, from_path (unique), to_path, status_code (301|302), hits, last_hit_at, timestamps

media                             (spatie/laravel-medialibrary)
settings                          (spatie/laravel-settings)
users, roles, permissions         (filament-shield / spatie/laravel-permission)
activity_log                      (who changed what, optional)
```

**Indexes:** unique on every `slug` (scoped where relevant), `status + published_at`, `is_active + sort_order`, `redirects.from_path`.

### 3.3 Settings groups (`spatie/laravel-settings`)

| Group | Fields |
|---|---|
| `GeneralSettings` | site name, tagline, logo, favicon, primary colour |
| `ContactSettings` | phone, **WhatsApp number + default message**, email, full address, Google Maps embed URL, opening hours, service area (kota/kabupaten list) |
| `SocialSettings` | Instagram, Facebook, TikTok, YouTube, Google Business Profile URL |
| `SeoSettings` | default title pattern (`%title% — Pratama Jaya Teknik`), default description, default OG image, Google Search Console verification, GA4 / GTM ID, `robots.txt` extra lines, global noindex toggle (for staging) |
| `BusinessSchemaSettings` | business type (`LocalBusiness`), legal name, geo lat/lng, price range, area served |

---

## 4. Dynamic content: everything editable in Filament

### 4.1 Page builder (Filament `Builder` field)

`pages.blocks` stores an ordered JSON list of blocks. Each block has its own Blade component in `resources/views/components/blocks/`.

| Block | Fields |
|---|---|
| `hero` | heading, subheading, background image, primary CTA (label + link/WhatsApp), secondary CTA |
| `rich_text` | heading, body (RichEditor) |
| `image_text` | image, heading, body, image position (left/right) |
| `featured_services` | heading, pick services (or "auto: featured") |
| `usp_grid` (keunggulan) | items: icon, title, text |
| `stats` | items: number, label (e.g. "500+ acara") |
| `testimonials` | heading, pick testimonials or "show all active" |
| `faq` | heading, pick FAQs (FAQPage schema is output automatically) |
| `cta_banner` | heading, text, button, background |
| `contact` | heading, show map? show form? (data comes from `ContactSettings`) |
| `price_table` | pick service category (renders the live price list) |

The client can add, remove, reorder and hide blocks. Each block has an "is visible" toggle.

### 4.2 Filament resources & pages

```
app/Filament/
├── Resources/
│   ├── PageResource            (Builder + SEO tab + preview)
│   ├── ServiceCategoryResource
│   ├── ServiceResource         (tabs: Info · Foto · Spesifikasi · Harga (repeater) · FAQ · SEO)
│   ├── TestimonialResource
│   ├── FaqResource
│   ├── PostResource            (optional)
│   ├── RedirectResource
│   └── UserResource            (admin only)
├── Pages/Settings/
│   ├── ManageGeneral
│   ├── ManageContact
│   ├── ManageSocial
│   └── ManageSeo
└── Widgets/
    ├── QuickStats              (services, active prices, posts)
    ├── SeoHealthWidget         (items missing meta description / alt text / OG image)
    └── LatestChangesWidget
```

### 4.3 Admin UX rules (good UI for a non-technical client)

- **Labels and help text in Bahasa Indonesia.** Every field has a hint, e.g. "Judul yang muncul di Google, maks. 60 karakter".
- **Tabs instead of long forms.** Each edit screen is split into Konten, Media, Harga and SEO tabs.
- **Live character counters** on meta title (≈60) and meta description (≈155), with a coloured indicator.
- **Google preview snippet** in the SEO tab: a live preview of how the page will look in search results.
- **Slug auto-generated from the title**, editable, with a warning that changing it creates a redirect.
- **Image fields require alt text** (validation), with a hint explaining why.
- **Drag-and-drop reorder** for services, prices, FAQs and testimonials (`reorderable('sort_order')`).
- **Draft / Published** status plus a "Lihat di website" button that opens the live page in a new tab.
- **Rupiah input mask** for prices (`Rp 1.500.000`), stored as an integer.
- Custom Filament theme that uses the brand colours and logo, with dark mode supported.
- Navigation groups: **Konten** (Halaman, Artikel), **Layanan & Harga**, **Lainnya** (Testimoni, FAQ), **Pengaturan** (Umum, Kontak, SEO, Redirect, Pengguna).

### 4.4 Roles

| Role | Access |
|---|---|
| `super_admin` (developer) | everything, including users, redirects and raw settings |
| `editor` (client) | all content, prices, media, SEO fields, contact settings. **No** users, no code-level settings |

Implemented with `bezhansalleh/filament-shield` (spatie/laravel-permission underneath).

---

## 5. SEO architecture

### 5.1 Technical SEO

| Area | Implementation |
|---|---|
| Rendering | Full HTML from Blade. No content loaded by JS. |
| `<html lang="id">` | Set in the layout. |
| Title & meta | One `SeoData` object per request, built by `SeoService` from the model's `seo_meta`, falling back to auto-generated values, then to `SeoSettings` defaults. |
| Canonical | Always output. Self-referencing by default, overridable per item. Query strings are stripped. |
| Robots | Per-item `robots` field. Global `noindex` switch for staging. Draft content returns 404. |
| Open Graph / Twitter | `og:title`, `og:description`, `og:image` (1200×630 conversion), `og:type`, `og:url`, `og:locale=id_ID`. |
| Sitemap | `spatie/laravel-sitemap`, built from published pages, categories, services and posts with `lastmod` from `updated_at`. Regenerated by a model observer and a daily scheduled job. Linked in `robots.txt`. |
| `robots.txt` | Dynamic route. Disallows `/admin` and `/livewire`. Points to the sitemap. |
| Redirects | `redirects` table plus middleware that checks it before the 404 handler. Slug changes create a 301 automatically. |
| 404 page | Branded, helpful (links to Layanan and WhatsApp), returns a real 404 status. |
| Pagination | Clean `?page=2` with a self canonical and unique titles ("— Halaman 2"). |
| HTTPS & host | Force HTTPS and one host with a 301. HSTS header. |
| Trailing slash | Normalised with a 301. |

### 5.2 Structured data (JSON-LD)

Generated with `spatie/schema-org` and output in `<head>`:

| Page | Schema |
|---|---|
| All pages | `Organization` / `LocalBusiness` (name, logo, address, geo, phone, opening hours, `areaServed`, `sameAs` social links), `WebSite` |
| All non-home pages | `BreadcrumbList` |
| Service detail | `Service` (with `provider` → LocalBusiness) + `Offer`/`AggregateOffer` from `price_items` (priceCurrency `IDR`) |
| Pages with a FAQ block / service FAQs | `FAQPage` |
| Blog posts | `Article` (author, datePublished, dateModified, image) |
| Testimonials | Shown as on-page content only. Self-serving review markup is **not** used, because Google ignores it for LocalBusiness. |

Every schema type is checked with Google's Rich Results Test before launch.

### 5.3 Local SEO (the biggest lever for a rental business)

- Consistent **NAP** (name, address, phone) taken from `ContactSettings` everywhere: footer, contact block, schema.
- Embedded Google Map plus a link to the **Google Business Profile**. Ask the client to keep the GBP updated with the same NAP and the website URL.
- `areaServed` lists every kota/kabupaten served. Optional per-area landing pages (`/sewa-tenda-purwokerto`), only if each has genuinely unique content.
- Click-to-call (`tel:`) and **WhatsApp CTA** (`wa.me/<number>?text=<prefilled>`) on every service page. Clicks are tracked as GA4 events.

### 5.4 On-page content rules (enforced by the admin)

- One `<h1>` per page (the title). Blocks use `<h2>`/`<h3>` in order.
- Meta title ≤ 60 characters, meta description ≤ 155. Warn in the admin if empty or duplicated.
- Every image needs alt text. Filenames are slugified from the alt text on upload.
- Internal links: service pages link to their category and related services. The breadcrumb is always shown.
- The `SeoHealthWidget` on the dashboard lists anything missing a meta description, alt text or OG image.

### 5.5 Performance / Core Web Vitals

Targets on mobile: **LCP < 2.5 s, INP < 200 ms, CLS < 0.1**, Lighthouse SEO = 100, Performance ≥ 90.

| Technique | How |
|---|---|
| Images | Media library conversions: WebP in `thumb` (400w), `card` (800w), `hero` (1600w), `og` (1200×630). Responsive `srcset` + `sizes`. `width`/`height` always set (no CLS). `loading="lazy"` except the hero image, which uses `fetchpriority="high"`. |
| CSS/JS | Vite build, Tailwind purge, Alpine only. No jQuery, no heavy sliders. |
| Fonts | Self-hosted WOFF2, max 2 weights, `font-display: swap`, preload the main font. |
| Caching | `spatie/laravel-responsecache` for public GET pages. Observers clear the cache when any content model or setting is saved. `php artisan optimize` on deploy (config, route, view, event cache). |
| DB | Eager-load relations (`with()`), indexes from §3, no N+1 (`Model::preventLazyLoading()` in local). |
| HTTP | Gzip/Brotli, long cache headers for hashed assets, HTTP/2. Optional Cloudflare in front. |
| Third-party | GA4/GTM loaded after interaction or with `defer`. Maps embed lazy-loaded (click-to-load facade). |

### 5.6 Measurement

- Google Search Console (verified via the meta tag from `SeoSettings`) with the sitemap submitted.
- GA4 events: `whatsapp_click`, `phone_click`, `price_view`, `contact_submit`.
- Monthly check: coverage errors, Core Web Vitals report, top queries.

---

## 6. Application structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── PageController.php
│   │   ├── ServiceController.php        (index, category, show)
│   │   ├── PostController.php
│   │   ├── SitemapController.php
│   │   └── RobotsController.php
│   └── Middleware/
│       ├── HandleRedirects.php
│       └── NormalizeUrl.php             (https, host, trailing slash)
├── Models/                              (Page, ServiceCategory, Service, PriceItem,
│                                         Testimonial, Faq, Post, SeoMeta, Redirect)
├── Models/Concerns/
│   ├── HasSeo.php                       (morphOne seo_meta + fallbacks)
│   └── HasSlugRedirects.php             (creates 301 when slug changes)
├── Observers/ContentObserver.php        (clear response cache, rebuild sitemap)
├── Services/
│   ├── Seo/SeoService.php               (builds SeoData for the current page)
│   ├── Seo/SchemaBuilder.php            (JSON-LD per page type)
│   └── SitemapGenerator.php
├── Settings/                            (GeneralSettings, ContactSettings, SeoSettings, ...)
└── Filament/                            (see §4.2)

resources/views/
├── layouts/app.blade.php                (head: <x-seo />, schema, fonts; header; footer)
├── components/
│   ├── seo.blade.php                    (title, meta, canonical, OG, JSON-LD)
│   ├── breadcrumb.blade.php
│   ├── picture.blade.php                (responsive WebP image)
│   ├── whatsapp-button.blade.php
│   └── blocks/*.blade.php               (one per page-builder block)
├── pages/  services/  posts/
└── errors/404.blade.php
```

**Conventions**
- Controllers stay thin. They load the model (published only), call `SeoService`, and return a view.
- Blade never contains hard-coded business text. Text comes from models or settings. The only exceptions are UI microcopy like "Lihat detail", which lives in `lang/id/`.
- Every public model uses `HasSeo` and a `published()` scope.

---

## 7. Packages

| Package | Purpose |
|---|---|
| `filament/filament` ^5 | Admin panel |
| `filament/spatie-laravel-media-library-plugin` | Image uploads with conversions in Filament |
| `filament/spatie-laravel-settings-plugin` | Settings pages in Filament |
| `spatie/laravel-medialibrary` | Media + WebP/responsive conversions |
| `spatie/laravel-settings` | Typed site settings |
| `spatie/laravel-sitemap` | sitemap.xml |
| `spatie/schema-org` | JSON-LD builders |
| `spatie/laravel-responsecache` | Full-page cache |
| `spatie/laravel-sluggable` | Slugs |
| `bezhansalleh/filament-shield` | Roles & permissions UI |
| `spatie/laravel-activitylog` (optional) | Audit trail of content changes |
| Dev: `pestphp/pest`, `larastan/larastan`, `laravel/pint`, `barryvdh/laravel-debugbar` | Tests, static analysis, formatting, debugging |

Check each package's Laravel 13 / Filament v5 compatibility at install time and pin the versions in `composer.json`.

---

## 8. Security

- `/admin` behind Filament auth with strong passwords. Optional 2FA (Filament has built-in MFA).
- Rate limit login and the contact form. Honeypot on the contact form.
- Uploaded files: image MIME validation, max size, stored on the `public` disk. No SVG uploads from the client (XSS risk).
- RichEditor output is sanitised before rendering.
- `.env` never committed. `APP_DEBUG=false` in production.
- Security headers: HSTS, `X-Content-Type-Options`, `Referrer-Policy`, a basic CSP.
- Daily database + `storage/app/public` backups (`spatie/laravel-backup`), kept off-server.

---

## 9. Environments & deployment

| Env | Notes |
|---|---|
| Local | Laravel Herd / Sail, MySQL, `npm run dev` |
| Staging | `staging.` subdomain, **global noindex on** + basic auth |
| Production | PHP 8.3+, MySQL 8, queue worker (or `sync` on shared hosting), scheduler cron |

**Deploy steps**
```bash
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize           # config/route/view/event cache
php artisan filament:optimize  # cache Filament components & icons
php artisan responsecache:clear
php artisan sitemap:generate
```

**Scheduler:** daily sitemap regenerate, daily backup, weekly backup cleanup.

---

## 10. Testing

- **Feature tests (Pest):** every public route returns 200, draft content returns 404, redirects return 301, `sitemap.xml` contains published URLs only, `robots.txt` blocks `/admin`.
- **SEO tests:** each page type renders exactly one `<h1>`, a canonical, a meta description, OG tags and valid JSON-LD (decode and assert `@type`).
- **Filament tests:** the editor can create and edit services/prices. The editor cannot open Users/Redirects.
- **Pre-launch checklist:** Lighthouse (mobile), Rich Results Test, PageSpeed Insights, mobile-friendliness, broken-link scan, 301 map from the old site's URLs.

---

## 11. Launch & migration from the old site

1. Crawl the current pratamajayateknik.com and list every indexed URL (Search Console → Pages, or a crawler).
2. Map each old URL to its new URL in the `redirects` table (301). This keeps existing rankings.
3. Move the content and prices into Filament, with every image re-uploaded with alt text.
4. Launch, then submit the new sitemap in Search Console and use URL Inspection on the key pages.
5. Watch the Coverage and 404 reports for 2–4 weeks and add redirects for anything missed.

---

## 12. Out of scope (v1) / future

- Online booking & availability calendar
- Multi-language (EN)
- Customer accounts / automatic quotation generator
- Per-area landing pages at scale (only with unique content)

---

## 13. Implemented v1: fixed-layout CMS (supersedes the §4.1 block builder)

The public design is bespoke and must stay pixel-identical, so pages are **not** built from blocks.
Instead every page keeps its Blade layout, and **every piece of text, image, link and list inside it
comes from the database**. Nothing the client might want to change is hard-coded in Blade.
`config/site.php` is removed; its data lives in seeders that produce today's exact content.

### 13.1 Storage

| Store | Table / model | Holds |
|---|---|---|
| Settings | `settings` (`key` unique = group name, `value` json object) · `App\Models\Setting` | Global groups: `site` (name, legal_name, tagline, meta_description), `contact` (phone, whatsapp, email, address, hours, whatsapp_message_consult, whatsapp_message_quote), `social` (links: [{label, url}]) |
| Page content | `pages` (`slug` unique, `title`, `content` json, `meta_title`, `meta_description`) · `App\Models\Page` | One row per fixed page: `home`, `services`, `about`, `service-detail` (labels shared by every service detail page), `global` (navigation, footer, global CTA section). `content` is a nested object keyed by section (e.g. `content.hero.title`). |
| Collections | `projects` · `App\Models\Project` | Dokumentasi proyek: title, meta, year, image, image_alt, is_active, sort_order |
| | `service_categories` · `ServiceCategory` | slug (e.g. `tenda`), name, short_description, is_active, sort_order |
| | `services` · `Service` | slug, name, short_name (tab/footer label), kicker, badge, image, image_alt, gallery (json list of paths), starting_price (int rupiah), unit, show_price, summary, teaser, description, tags (json list), stats (json list), specifications (json [{label,value}]), price_columns (json list of 3), price_filters (json [{key,label}]), addons (json [{name,note,price,unit}]), is_featured, is_active, sort_order, meta_title, meta_description |
| | `price_items` · `PriceItem` | service_id, label, area, capacity, group, price (daily, nullable = "hubungi kami"), package_price (nullable), unit, price_note, is_popular, is_negotiable, sort_order |
| | `coverage_locations` · `CoverageLocation` | name, zone (hub key, e.g. `tangerang`), is_hub, pin_x, pin_y (1280×560 map design space), label_position (above/below/left/right), is_active, sort_order |
| Analytics | `page_views` · `PageView` | path, route_name, referrer_host, device (desktop/mobile/tablet), visitor_hash, created_at. **No raw IP stored.** `visitor_hash` = sha256(ip · user-agent · date · app key), so it rotates daily. Prunable after 365 days. |
| | `click_events` · `ClickEvent` | type (`App\Enums\ClickType`: Whatsapp, Phone, Email, Cta, Service, Social), label, target, path, visitor_hash, created_at. Prunable after 365 days. |

Testimonials, FAQs and the page-block builder are removed. They are not shown on the site, and an
admin screen that changes nothing visible confuses the client.

### 13.2 Reading content in Blade — `App\Services\SiteContent`

Singleton, shared to every view as `$site` by a view composer. Settings and pages are cached
forever and flushed when a `Setting` or `Page` is saved.

- `$site->setting('contact.phone', $default = null)` — dot path into the settings groups.
- `$site->page('home')` → content array; `$site->content('home', 'hero.title', $default = null)`.
- `$site->image(?string $path)` → `Storage::disk('public')->url($path)`, or `null` when empty.
- `$site->rich(?string $text)` → `HtmlString`. Escapes everything, then: newline → `<br>`,
  `[[text]]` → `<span class="text-brand">text</span>`, `**text**` → `<span class="text-ink">text</span>`.
  This is how the client colours words inside headings without writing HTML.
- `$site->whatsappUrl(?string $message = null)` → `https://wa.me/{contact.whatsapp}?text=…`.

Images are uploaded to the `public` disk under `uploads/`. The seeder copies `public/images/*` to
`uploads/` so seeded and uploaded images behave the same (requires `php artisan storage:link`).

Purely decorative markup (SVG paths, map dot matrix, animation delays, card size patterns) stays in
Blade: it is layout, not content.

### 13.3 Admin (Filament, `/admin`)

| Group | Item | Edits |
|---|---|---|
| — | Dashboard | Quick stats + traffic chart |
| Laporan | Statistik | Visits, unique visitors, clicks by type, top pages, top clicked buttons; period filter 7/30/90 days |
| Konten Halaman | Halaman | Fixed list of the 5 page rows (no create/delete). Each edit screen has one tab per visible section, in the same order as on the website, with a "Lihat di website" button |
| Layanan & Harga | Kategori Layanan, Layanan | Service form tabs: Info · Media · Harga · Spesifikasi & Add-on · SEO |
| Portofolio | Dokumentasi Proyek, Area Layanan | Projects scroller; coverage map pins |
| Pengaturan | Pengaturan Situs | Tabs: Identitas · Kontak & WhatsApp · Media Sosial |

All labels and helper text are in Bahasa Indonesia. Every heading field explains the `[[ ]]` / `**  **`
colouring syntax.

### 13.4 Analytics

- Middleware `App\Http\Middleware\TrackPageView` on public `web` routes: records only `GET`,
  2xx HTML responses. It skips `/admin*`, `/livewire*`, logged-in admins, known bots (user-agent
  regex) and `DNT: 1`.
- `POST /t/klik` (`analytics.click`), CSRF-exempt, throttled 60/min, returns 204. Body:
  `type, label?, target?, path`.
- `resources/js/analytics.js` (its own Vite entry) delegates clicks: `wa.me` → whatsapp,
  `tel:` → phone, `mailto:` → email, `[data-track="cta|service|social"]` otherwise. It sends with
  `navigator.sendBeacon`.
