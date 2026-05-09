# Staging Environment

A live staging mirror of the production site, fully isolated from prod.

| | URL | Files | Database | Tables |
|---|---|---|---|---|
| **Production** | <https://milngaviedentalcare.com> | `~/domains/milngaviedentalcare.com/public_html/` | `u972471760_trNjz` | `wp_*` |
| **Staging** | <https://staging.milngaviedentalcare.com> | `~/domains/milngaviedentalcare.com/public_html/staging/` | `u972471760_trNjz` (same) | `stg_*` |

> Staging shares the **same MySQL database** as production but uses the
> table prefix `stg_` instead of `wp_`. WordPress treats them as
> completely independent sites — touching `stg_*` cannot affect `wp_*`
> data.

---

## How staging was built

1. **Subdomain** `staging.milngaviedentalcare.com` was created in
   Hostinger hPanel, pointing at `public_html/staging/`.
2. **Files**: server-side `rsync` copied everything from `public_html/`
   into `public_html/staging/`, with the same exclusions as the local
   sync (no `wp-cache.php` backdoor, no `*.wpress` archives, no logs).
3. **DB**: `mysqldump` produced a SQL dump of the prod DB. A `sed`
   pipeline rewrote every backtick-quoted `` `wp_<table>` `` to
   `` `stg_<table>` ``, plus the prefix-bound usermeta keys
   (`wp_capabilities` → `stg_capabilities`, etc.). The rewritten dump
   was loaded into the same DB → **53 new tables** named `stg_*`.
4. **wp-config.php** for staging was generated with:
   - same DB credentials, but `$table_prefix = 'stg_'`
   - **fresh** AUTH/NONCE salts (no cookie collision with prod)
   - `WP_HOME` / `WP_SITEURL` forced to `https://staging.milngaviedentalcare.com`
   - `WP_ENVIRONMENT_TYPE = 'staging'`, `WP_CACHE = false`,
     `DISALLOW_FILE_EDIT = true`
5. **URL search-replace**: `wp search-replace` (serialized-array safe)
   rewrote every `https://milngaviedentalcare.com` → staging URL inside
   the `stg_*` tables only — 3,182 replacements across 11 columns.
6. **Plugin disabled**: `http-to-https-forced-url` was renamed to
   `_disabled_http-to-https-forced-url` because it broke WP-CLI by
   redirecting on every request.
7. **Search engine blocking**:
   - `Settings → Reading → Discourage search engines` ticked
     (`blog_public = 0`)
   - `staging/robots.txt` written with `Disallow: /`
   - `staging/.htaccess` prepended with
     `Header set X-Robots-Tag "noindex, nofollow, noarchive, nosnippet"`

The whole sequence is reproducible from
`scripts/_remote_setup_staging_db.sh` and
`scripts/_remote_staging_wp_config.php`.

---

## Day-to-day workflow

```text
   ┌──────────────┐    deploy-to-staging.sh    ┌──────────────┐
   │  LOCAL       │ ─────────────────────────▶ │  STAGING     │
   │  wordpress/  │                            │  /staging/   │
   └──────────────┘ ◀───── pull-from-staging.sh────────────────┘
                                                       │
                                  validate manually    │
                                                       ▼
                                                ┌──────────────┐
                                                │  PROD        │
                                                │  public_html │
                                                └──────────────┘
                                       deploy-to-prod.sh
                                       (with explicit "PROD" confirm)
```

### Make a code change

```bash
# Edit a theme file
$EDITOR wordpress/wp-content/themes/milgavie/style.css

# Push to staging (does a dry-run first, then asks for confirmation)
./scripts/deploy-to-staging.sh

# Open https://staging.milngaviedentalcare.com to validate

# Once happy, push to prod (asks you to type "PROD" to confirm)
./scripts/deploy-to-prod.sh
```

### Run a WP-CLI command on staging or prod

```bash
./scripts/wp-staging.sh option get siteurl
./scripts/wp-staging.sh user list

./scripts/wp-prod.sh post list --post_type=page --fields=ID,post_title
```

The wrappers SSH into Hostinger and execute `wp` under PHP 8.2
(Hostinger's default CLI PHP is 7.2, which can't load WP 6.7).

### Refresh staging from prod

If prod has been updated and you want the new content/files in staging:

```bash
# 1. Re-copy the files (server-side)
ssh hostinger-sankalp 'cd ~/domains/milngaviedentalcare.com/public_html && \
  rsync -a --delete \
    --exclude="/staging/" --exclude="/default.php" \
    --exclude="*.wpress" --exclude="ai1wm-backups/" --exclude="wp-snapshots/" \
    --exclude="wflogs/" --exclude="upgrade/" --exclude="upgrade-temp-backup/" \
    --exclude="dentalcare-com-*-EXTRACTED-ARCHIVE/" --exclude="DO_NOT_UPLOAD_HERE" \
    --exclude="wp-cache.php" --exclude="*.log" --exclude="error_log" \
    --exclude="debug.log" --exclude=".htaccess.bk" --exclude=".htaccess.old-*" \
    --exclude=".private/" --exclude="wp-config.php" --exclude="robots.txt" \
    --exclude="/.htaccess" \
    ./ ./staging/'

# 2. Re-run the DB rebuild
scp scripts/_remote_setup_staging_db.sh hostinger-sankalp:/tmp/
ssh hostinger-sankalp 'bash /tmp/setup_staging_db.sh && rm /tmp/setup_staging_db.sh'

# 3. Re-run search-replace + the plugin disable
./scripts/wp-staging.sh search-replace 'https://milngaviedentalcare.com' \
  'https://staging.milngaviedentalcare.com' --all-tables-with-prefix \
  --skip-columns=guid --report-changed-only
```

---

## Logging in to staging wp-admin

You don’t know any prod password by heart. Reset a password on staging
without affecting prod:

```bash
./scripts/wp-staging.sh user list --role=administrator --fields=ID,user_login,user_email
./scripts/wp-staging.sh user update <login> --user_pass='YourTempPass!'
```

Then visit <https://staging.milngaviedentalcare.com/wp-admin/>.

---

## Safety rails on staging

| Setting | Effect |
|---------|--------|
| `WP_ENVIRONMENT_TYPE = 'staging'` | WordPress shows a "Staging Site" admin notice; some plugins suppress emails. |
| `WP_CACHE = false` | LiteSpeed cache plugin won’t cache staging output. |
| `DISALLOW_FILE_EDIT = true` | Theme/plugin editor in `wp-admin` is disabled. |
| `AUTOMATIC_UPDATER_DISABLED = true` | No surprise auto-updates. |
| `blog_public = 0` | "Discourage search engines" enabled. |
| `robots.txt` `Disallow: /` | Crawlers told not to index. |
| `X-Robots-Tag` HTTP header | Same instruction at HTTP layer. |
| Disabled plugin `_disabled_http-to-https-forced-url` | Was crashing WP-CLI by redirecting on every request. |

---

## Verifying staging anytime

```bash
curl -sI https://staging.milngaviedentalcare.com/ | head -5
curl -sI https://staging.milngaviedentalcare.com/about-us/ | head -3
./scripts/wp-staging.sh post list --post_type=page --post_status=publish --format=count
./scripts/wp-staging.sh option get siteurl
```

Last verified state:
- Homepage 200 OK, title `Dentist Milngavie | Facial Aesthetics Bearsden | Dental Implants Glasgow`
- `/about-us/`, `/dental-implants-glasgow/`, `/blog/` all return 200
- 48 published pages
- 15 active plugins
- `X-Robots-Tag: noindex, nofollow, noarchive, nosnippet` present
