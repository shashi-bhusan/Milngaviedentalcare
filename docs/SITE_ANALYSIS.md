# Site Analysis – Milngavie Dental Care

A complete walk-through of the live site at <https://milngaviedentalcare.com>,
built directly from the source files and the database dump pulled on the
day this document was written.

---

## 1. High-level overview

| Item | Value |
|------|-------|
| Site title | **Milngavie Dental Care** |
| Tagline | *(empty)* |
| Address | Suite 6, Douglas House, 42 Main Street, Milngavie, Glasgow G62 6BU |
| Phone | 0141 956 6278 |
| Email (public) | info@milngaviedentalcare.com |
| Admin email (DB) | nic.beech@mercury-marketing.co.uk |
| Permalink structure | `/%postname%/` |
| WordPress version | 6.7.5 |
| Theme | `milgavie` (child of `twentyeleven`) |
| Theme author | Mercury Marketing (<http://mercury-marketing.co.uk/>) |
| Live booking provider | <https://pps.sfd.co/rNZC> (3rd-party) |
| Form-submission provider (page.php) | `https://www.securedent.net/submit.ashx` |
| Google Analytics | UA-89045710-1 (Universal Analytics — **deprecated July 2023**) |

---

## 2. Content inventory (from the DB)

| Type | Count | Notes |
|------|-------|-------|
| `page`            | 54  | 51 published, 3 drafts |
| `post` (blog)     | 126 | published in `/blog/` |
| `attachment`      | 48  | media library entries |
| `nav_menu_item`   | 43  | top navigation |
| `testimonial`     | 5   | from Testimonial Rotator plugin |
| `ml-slider`       | 4   | from MetaSlider plugin |
| `revision`        | 382 | post revisions |

### Page hierarchy (top nav)

The published page tree mirrors the menu seen on the live site:

- **Home** – page-id 1201, slug `best-dentistsdental-implants-glasgow`
- **Dental treatment** (parent: 5)
  - General dental care (8)
    - Amalgam and white fillings (10)
    - Extractions and oral surgery (12)
    - Dentures (15)
    - Crown and bridges (19)
    - Root canal therapy (21)
    - Inlays and onlays (23)
  - Cosmetic dentistry (25)
    - Smile assessment and makeover (27)
    - Teeth whitening (29) – slug `teeth-whitening-glasgow`
    - Full mouth rehabilitation (31)
    - Orthodontics (34)
    - Veneers (36)
  - Hygiene therapy (38)
    - Full mouth disinfection (40)
    - Preventative and maintainence therapy (42)
  - Emergency dental care (44)
  - Childrens dental care (46)
  - Home visits (48)
- **Dental Implants Glasgow** (50)
  - Single implants (52)
  - Implant retained bridge (54)
  - Implant retained dentures (56)
  - Same day implants (60)
- **Facial aesthetics** (62)
  - Dermal fillers (64)
  - Anti Wrinkle Treatment (66) – slug `botox`
  - Vampire Facelift Procedure from PRGF-Endoret (324)
- **About us** (74)
  - The team (76)
  - Why choose us (78)
  - Our clinic (80)
  - Testimonials (100)
  - Opening times (94)
  - Links (96)
  - Feedback and complaints (98)
  - Privacy Policy (516)
- **Fees / offers** (82)
  - Pay as you go (84)
  - Practice plan (86)
  - Special Offers (90)
- **Blog** (609) – posts archive
- **Contact us** (92) – `Thanks!` (389) and `Sorry` (513) used as form result pages

### Drafts (not visible on the live site)

- Implant retained full mouth bridge (58)
- 0% Interest free credit (88)
- Anxious patients / IV sedation / Oral Anxiety Medication (68/70/72)

---

## 3. Theme – `wp-content/themes/milgavie`

A small **child theme of Twenty Eleven** built by Mercury Marketing.

### Files

```
milgavie/
├── style.css                      # ~360 lines, full custom CSS (parent CSS NOT imported)
├── header.php                     # logo + top contact bar + slider include
├── footer.php                     # services slider + 4 footer boxes + footer
├── page-home.php                  # homepage template (custom contact form via mail())
├── page.php                       # default page template (form posts to securedent.net)
├── single.php                     # single blog post
├── 404.php                        # 404 page
├── images/                        # logo, slider backgrounds, arrow assets
├── BonvenoCF-Light-webfont.{eot,svg,ttf,woff}    # custom display font
├── jquery.bxslider.{js,min.js,css}               # service-row carousel
├── jquery.capSlide.js                            # caption-slide overlay effect
├── plugins/jquery.easing.1.3.js                  # easing helper
├── plugins/jquery.fitvids.js                     # responsive videos
├── PHPMailerAutoload.php + class.phpmailer.php   # bundled PHPMailer (legacy)
├── mailprocess.php                # standalone mail handler (uses bundled PHPMailer)
└── bower.json                     # leftover bower manifest (not used)
```

### Active hooks

- `header.php` registers a sticky top menu (`shailan-dropdown-menu-widget`)
  via the **Dropdown Menu Widget (Shailan)** plugin.
- A MetaSlider shortcode `[metaslider id=153]` is rendered just below the
  menu (the rotating hero on the homepage).
- `footer.php` queries category `4` (services) for the bxSlider service
  row and outputs four hard-coded post IDs (180, 184, 186, 189) as the
  four footer boxes (About / Address / Map / Newsletter).

### Typography

| Use | Font | Source |
|-----|------|--------|
| Body / default | `bonvenocflight, sans-serif` | local self-hosted (4 formats) |
| Buttons + form labels | `'Open Sans', sans-serif` | Google Fonts (HTTP) |
| Optional | `Roboto` (loaded but barely used) | Google Fonts (HTTP) |
| Icons | Font Awesome 4.1.0 | `maxcdn.bootstrapcdn.com` (HTTP) |

> ⚠ The Google Fonts and Font Awesome `<link>` tags in `header.php` use
> plain `http://`. On the live HTTPS site this either upgrades silently or
> triggers mixed-content warnings. See `docs/SECURITY_FINDINGS.md`.

### Color palette

| Token | Hex | Usage |
|-------|-----|-------|
| Brand cyan | `#46c5f1` | All headings, links, accent buttons, social pill background |
| Hover cyan | `#45c3f2` | Form submit button |
| Body text | `#5a5a5a` | Paragraphs, list items |
| Muted text | `#999999` | Default `body, td, th, a` color, footer secondary |
| Footer line | `#999` | 1px border above footer |
| Light bg | `#f5f5f5` | Footer-boxes section background |
| Form bg | `#bfbfbf` | Background of the right-hand contact form |
| Service title bg | `#999` (90 % opacity) | Service-card title strip |

### Layout / spacing

- Container width: **1170 px** (centered) for `.p_cont`, `.ourservices`, `.inner`.
- Two-column page split: left content `65.35 %`, right form `24 %`,
  4 % gutter (`margin-right: 4%`).
- Default line-height: **28 px**.
- Logo size: 400 × 91.
- Section margins: footer-boxes `30px 0 0`, padded `20px` bottom.
- Responsive breakpoints (`style.css`):
  - **≤ 1200 px** – containers become full-width.
  - **≤ 800 px** – left/right columns stack; footer boxes go 2-up at 46 % each.
  - **≤ 600 px** – top-right social pills move under header; footer boxes single column.
  - 860 / 450 px breakpoints exist but are empty (placeholders).

### Theme-level forms

Two **non-WordPress** form handlers live in the theme:

1. **`page-home.php`** – posts back to itself, then PHP `mail()` sends an
   email to `info@milngaviedentalcare.com` (CC `richasdentaldiary@gmail.com`)
   and redirects to `/thanks/` or `/sorry/`.
2. **`page.php`** – posts to a third-party endpoint
   `https://www.securedent.net/submit.ashx` with hidden field
   `form_uid=4c532a8a-ea7c-474c-9d67-6319fb0ce105`.

Both forms have **no CSRF protection, no spam protection (no captcha) and
no input validation**. See `docs/SECURITY_FINDINGS.md`.

---

## 4. Active plugins (16)

From `wp_options.active_plugins`:

| # | Plugin | Purpose | Notes |
|---|--------|---------|-------|
| 1 | all-in-one-schemaorg-rich-snippets | Schema.org JSON-LD | |
| 2 | all-in-one-wp-migration | Site export/import | |
| 3 | contact-form-7 | Form builder | not used by current theme forms |
| 4 | disable-comments | Disables comments globally | |
| 5 | disable-xml-rpc-pingback | Hardening | |
| 6 | dropdown-menu-widget (Shailan) | Renders the sticky top nav | tightly coupled to theme |
| 7 | duplicator | Backup / clone | |
| 8 | http-to-https-forced-url | Forces HTTPS via `.htaccess` | redundant with LiteSpeed config |
| 9 | insert-headers-and-footers | Inject snippets to head/body | |
| 10 | jquery-responsive-select-menu | Mobile menu fallback | |
| 11 | ml-slider (MetaSlider) | Hero slider on homepage | shortcode `[metaslider id=153]` |
| 12 | testimonial-rotator | Testimonials post type & widget | 5 entries |
| 13 | user-role-editor | Granular role permissions | |
| 14 | wordpress-seo (Yoast SEO) | SEO meta + sitemaps | |
| 15 | wp-mail-smtp | Outbound mail relay | |
| 16 | wpfront-scroll-top | "Back to top" floating button | |

Installed-but-inactive: `hostinger`, `hostinger-easy-onboarding`.

---

## 5. Database

Tables: **53** (standard WP + plugin tables).

Standout plugin tables:

- `wp_actionscheduler_*` (4 tables) – background tasks for Action Scheduler
- `wp_aioseo_cache` – left over from a previous AIOSEO install
- `wp_duplicator_packages` – Duplicator backups index
- `wp_masterslider_*` – MetaSlider data (sliders + slides)
- `wp_yoast_*` (5 tables) – Yoast indexable cache
- `wp_wpmailsmtp_*` – mail SMTP queue + logs
- `wp_wf*` (24 tables) – **Wordfence** logs/blocks/issues. The plugin folder
  is **NOT installed**, only its DB residue. These tables are dead weight.

The dump checked into `database/milngaviedentalcare-prod.sql.gz` is
~1.1 MB compressed (3.5 MB uncompressed).

---

## 6. Uploads (`wp-content/uploads`)

| Year | Size |
|------|------|
| 2014 | 11 MB |
| 2015 | 152 KB |
| 2017 | 6.1 MB |
| 2023 | 2.6 MB |
| 2025 | 44 KB |
| 2026 | 24 KB |
| `wpcf7_uploads` | 12 KB |
| `wpcode` | 12 KB |
| **Total** | **≈ 18 MB** |

Old assets dominate – the site was built in 2014 and most images haven’t
been refreshed since.

---

## 7. External services in use

| Service | Where |
|---------|-------|
| Google Fonts (Open Sans, Roboto) | `header.php` |
| Font Awesome 4 (CDN) | `header.php` |
| jQuery 1.10.1 (CDN) | `header.php` |
| Google Analytics (UA-89045710-1) | inline in `header.php` |
| 3rd-party booking | `https://pps.sfd.co/rNZC` |
| 3rd-party form handler | `https://www.securedent.net/submit.ashx` |
| Google review embed | linked in social bar |
| Facebook / Instagram | linked in social bar |

---

## 8. Things to know before editing

- The theme is **not Gutenberg-aware** – it’s a 2014-era theme using
  `the_content()` inside hand-rolled divs. Avoid block-only content unless
  you also restyle the theme.
- Many footer queries use **hard-coded post IDs** (180/184/186/189). Don’t
  delete those posts or the footer will break.
- The homepage template (`page-home.php`) is selected via the page editor
  ("Template: Home"). The site option `page_on_front` should point at the
  home page (id 1201).
- The site URLs in the database have been rewritten to `http://localhost:8080`
  by `scripts/post-import.sh` for local development. Do **not** copy that
  database back to production without rewriting them again.
