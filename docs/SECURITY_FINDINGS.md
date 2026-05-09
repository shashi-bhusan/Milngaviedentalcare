# Security & Cleanup Findings on the Live Server

Items spotted while taking the local copy. **None of them are introduced
by the local mirror** – they all already exist on the live Hostinger site
and are listed here so they can be addressed separately.

> The local mirror **excludes** the items flagged ⚠ below so we don’t copy
> them onto your laptop.

---

## ⚠ 1. `wp-cache.php` is actually a file-manager backdoor

Path on server:
```
~/domains/milngaviedentalcare.com/public_html/wp-cache.php
```

The file is **215 KB** and named to look like the LiteSpeed Cache plugin.
Its first lines reveal it’s actually
[**Tiny File Manager**](https://github.com/prasathmani/tinyfilemanager)
v2.6 – a single-file PHP web file browser. Anyone who guesses the URL
`https://milngaviedentalcare.com/wp-cache.php` can browse, upload,
download, edit and delete every file in `public_html`. It is not part of
WordPress and has no business being there.

**Action:** delete it from production.

```bash
ssh hostinger-sankalp "rm -v ~/domains/milngaviedentalcare.com/public_html/wp-cache.php"
```

---

## ⚠ 2. Stale Wordfence database tables

The DB has 24 `wp_wf*` tables (~most of the dump volume) but the
Wordfence plugin folder is **not installed**. These tables are dead weight.

**Action:** drop them after taking a backup.

```bash
./scripts/wp.sh db query "SELECT TABLE_NAME FROM information_schema.tables WHERE TABLE_NAME LIKE 'wp_wf%'"
# review, then drop each
```

---

## ⚠ 3. Unprotected mail form in `page-home.php`

```php
$test = mail($to, $sub, $message, $headers);
```

The form accepts arbitrary user input (`patientname`, `submitby`,
`patienttel`, `patientmessage`) and concatenates them into the email body
without escaping. There is **no CSRF token, no captcha, no rate-limiting**.
Spammers will (and probably already do) abuse this.

The site already has Contact Form 7 installed but the theme bypasses it
entirely. Migrating the form to CF7 would close most issues for free.

---

## ⚠ 4. Hard-coded production URLs in theme PHP

`page-home.php` hard-codes:

```php
header("Location:https://milngaviedentalcare.com/thanks/");
header("Location:https://milngaviedentalcare.com/sorry/");
```

These break in any non-production environment (including the local
mirror). Replace with `home_url('/thanks/')` and `home_url('/sorry/')`
when you next touch the file.

---

## ⚠ 5. Mixed-content asset loads in `header.php`

```html
<link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/...">
<link href="http://fonts.googleapis.com/css?family=...">
<script src="http://code.jquery.com/jquery-1.10.1.js"></script>
```

All three load over plain HTTP from a page served over HTTPS. Modern
browsers either upgrade silently or block them. Switch all to `https://`,
or better yet enqueue them properly via `wp_enqueue_script` /
`wp_enqueue_style`.

Bonus: jQuery 1.10.1 is from 2013 and has known XSS issues – upgrade to
WordPress’s bundled jQuery (`wp_enqueue_script('jquery')`).

---

## ⚠ 6. Old leftover migration archives

Excluded from the local sync, still on the server:

| Path | Approx size |
|------|-------------|
| `public_html/www-milngaviedentalcare-com-20250303-...wpress` | 77 MB |
| `public_html/dentalcare-com-20250303-...-EXTRACTED-ARCHIVE/` | unknown |
| `public_html/wp-snapshots/` | unknown |
| `public_html/.htaccess.bk`, `.htaccess.old-1741042221` | small |

These are All-In-One-WP-Migration leftovers from an import. They contain
a full snapshot of the site (potentially with admin password hashes etc.)
and are publicly downloadable if anyone guesses the path.

**Action:** delete from the server once verified you have a known-good
backup.

---

## ⚠ 7. Tracking / SEO

- Universal Analytics property `UA-89045710-1` is hard-coded in `header.php`.
  Universal Analytics **stopped processing data on 1 July 2023**. Replace
  with GA4 (or remove if not needed).
- Yoast and AIOSEO are both present (AIOSEO only in DB residue).
  Standardise on one.

---

## ✅ What the local mirror does NOT contain

- `wp-cache.php` (the Tiny Manager backdoor)
- All `*.wpress` archives
- The extracted-archive folder
- `wp-snapshots/`
- `wflogs/`
- All `*.log` and `error_log` files
- `ai1wm-backups/`
- `upgrade*/` working folders
- `.private/`
- `.htaccess.bk` and `.htaccess.old-*`
- The production `wp-config.php` is renamed to `wp-config.php.production-backup`
  and is gitignored.

---

When you’re ready to act on any of these, ask and I’ll sequence the
clean-up safely (backup → fix → verify on staging → deploy).
