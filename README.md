# Milngavie Dental Care – Local + Staging Mirror

Local + staging mirrors of the live WordPress site at
<https://milngaviedentalcare.com> (hosted on Hostinger, account `u972471760`).

Three environments:

| Environment | URL | Where it lives |
|---|---|---|
| **Local** | <http://localhost:8080> | this repo, run via Docker |
| **Staging** | <https://staging.milngaviedentalcare.com> | Hostinger `public_html/staging/`, prefix `stg_` |
| **Production** | <https://milngaviedentalcare.com> | Hostinger `public_html/`, prefix `wp_` |

Staging shares the production MySQL database but uses table prefix
`stg_` so the two sites are completely isolated. See
[`docs/STAGING.md`](docs/STAGING.md).

---

## Tech stack at a glance

| Layer | Production | Local |
|-------|-----------|-------|
| Web server | Apache + LiteSpeed Cache | Apache (official `wordpress` Docker image) |
| PHP | 8.x | 8.2 |
| Database | MariaDB 11.8 | MariaDB 10.11 (Docker) |
| WordPress | 6.7.5 | 6.7.5 |
| Theme | `milgavie` (child of `twentyeleven`) | same |
| Active plugins | 16 (see `docs/SITE_ANALYSIS.md`) | same |

---

## Quick start

You only need **Docker Desktop** installed:
<https://www.docker.com/products/docker-desktop/>

```bash
./scripts/start.sh           # boots DB + WordPress + phpMyAdmin
./scripts/post-import.sh     # ONE-TIME: rewrites URLs to localhost
```

Open:

- **Site:**       <http://localhost:8080>
- **phpMyAdmin:** <http://localhost:8081>

To shut down: `./scripts/stop.sh`
To wipe & reimport DB:  `./scripts/reset.sh && ./scripts/start.sh && ./scripts/post-import.sh`

---

## Repository layout

```
.
├── docker-compose.yml          # WordPress + MariaDB + phpMyAdmin + WP-CLI
├── .env.example                # Local DB credentials (copy to .env)
├── wordpress/                  # WordPress installation (mirrors public_html)
│   ├── wp-admin/               # WP core
│   ├── wp-includes/            # WP core
│   ├── wp-content/
│   │   ├── themes/
│   │   │   ├── milgavie/       # << CUSTOM THEME (the only one we own)
│   │   │   └── twentyeleven/   # parent theme – do not modify
│   │   ├── plugins/            # all installed plugins (see docs)
│   │   ├── uploads/            # media library (≈18 MB)
│   │   ├── mu-plugins/         # must-use plugins (Hostinger ones)
│   │   └── languages/
│   └── wp-config.php.production-backup   # original prod config (DO NOT COMMIT)
├── database/
│   ├── init/01-prod-dump.sql.gz   # auto-imported by MariaDB on first boot
│   └── milngaviedentalcare-prod.sql # uncompressed for inspection
├── scripts/
│   ├── start.sh                # bring local stack up
│   ├── stop.sh                 # bring local stack down (data preserved)
│   ├── reset.sh                # delete local DB volume (forces re-import)
│   ├── post-import.sh          # local URL search-replace + flush rewrites
│   ├── wp.sh                   # WP-CLI wrapper for local
│   ├── wp-staging.sh           # WP-CLI on STAGING via SSH
│   ├── wp-prod.sh              # WP-CLI on PROD via SSH (read-only friendly)
│   ├── sync-from-prod.sh       # pull latest files+DB from Hostinger
│   ├── deploy-to-staging.sh    # local code -> staging (dry-run + confirm)
│   ├── deploy-to-prod.sh       # local code -> prod (requires typing "PROD")
│   ├── pull-from-staging.sh    # staging code -> local
│   └── _remote_*               # one-shot scripts used during initial setup
└── docs/
    ├── SITE_ANALYSIS.md        # deep-dive: pages, theme, plugins, fonts, colors
    ├── SETUP.md                # local stack walkthrough
    ├── STAGING.md              # how staging is built and how to use it
    └── SECURITY_FINDINGS.md    # ⚠ flagged items on the live server
```

---

## Important notes

- The production `wp-config.php` has been moved to
  `wordpress/wp-config.php.production-backup`. The Docker `wordpress` image
  generates a fresh `wp-config.php` at boot using values from `.env`.
- The `database/init/*.sql.gz` is loaded **only on the first start** of an
  empty MariaDB volume. To re-import a fresh dump, run `./scripts/reset.sh`.
- After import, run `./scripts/post-import.sh` to rewrite all
  `https://milngaviedentalcare.com` URLs to `http://localhost:8080`.
  This uses WP-CLI `search-replace` which is **serialised-array safe** —
  never run a plain SQL `UPDATE` for URL changes.

---

## Workflow at a glance

```text
   ┌──────────────┐    deploy-to-staging.sh    ┌──────────────┐
   │  LOCAL       │ ─────────────────────────▶ │  STAGING     │
   │  wordpress/  │                            │  /staging/   │
   └──────────────┘ ◀───── pull-from-staging.sh────────────────┘
                                                       │
                                  validate manually    │
                                                       ▼
                                                ┌──────────────┐
                                                │  PRODUCTION  │
                                                │  public_html │
                                                └──────────────┘
                                       deploy-to-prod.sh
                                       (must type "PROD" to confirm)
```

Edit `wordpress/wp-content/themes/milgavie/...` (or any theme/plugin
file), then:

```bash
./scripts/deploy-to-staging.sh    # push to https://staging.milngaviedentalcare.com
# verify in browser
./scripts/deploy-to-prod.sh       # push to https://milngaviedentalcare.com
```

---

## Reading order for a new developer

1. `docs/SITE_ANALYSIS.md` – understand the site’s structure first.
2. `docs/SETUP.md` – walk through the local Docker stack.
3. `docs/STAGING.md` – how staging is built and the deploy workflow.
4. `docs/SECURITY_FINDINGS.md` – read before pushing anything back to prod.
