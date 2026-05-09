# Local Setup – Step by Step

Everything below assumes you’re running on macOS (the Cursor host) and
have **Docker Desktop** installed and running.

---

## 1. Prerequisites

```bash
# Verify Docker is installed and the engine is running
docker --version
docker info | head -5
```

If `docker` is not installed → install Docker Desktop from
<https://www.docker.com/products/docker-desktop/>, launch it once, then
return here.

No PHP / MySQL / Apache need to be installed on your Mac – everything runs
inside containers.

---

## 2. First-time boot

```bash
cd "/Users/beenaitsolutions/Documents/Cursor projects/Milngaviedental"

# 2a. (auto) creates .env from .env.example, then starts the stack
./scripts/start.sh

# Wait until the script prints:
#   Local site:    http://localhost:8080
#   phpMyAdmin:    http://localhost:8081

# 2b. Rewrite production URLs -> localhost (serialised-array safe)
./scripts/post-import.sh
```

Open <http://localhost:8080>. You should see the Milngavie Dental Care
homepage rendered locally with the slider, services row and four footer
boxes.

---

## 3. What just happened

| Step | Container | Action |
|------|-----------|--------|
| 1 | `mdc_db` (MariaDB) | Empty volume detected → MariaDB ran every file in `database/init/` → the production dump was imported into the `milngavie_local` database. |
| 2 | `mdc_wp` (WordPress) | No `wp-config.php` present → official entrypoint generated a new one using the env vars in `.env` + the `WORDPRESS_CONFIG_EXTRA` block from `docker-compose.yml`. |
| 3 | `mdc_wp` | Apache started, mounted `./wordpress/` as `/var/www/html`. |
| 4 | `mdc_pma` (phpMyAdmin) | Auto-logged-in to the local DB. |
| 5 | `post-import.sh` | Used WP-CLI to run `search-replace` on every table to swap `https://milngaviedentalcare.com` for `http://localhost:8080`. |

---

## 4. Logging in to wp-admin locally

The production user accounts are intact in the imported DB but you don’t
know their passwords. Reset one with:

```bash
# List admins
./scripts/wp.sh user list --role=administrator --fields=ID,user_login,user_email

# Reset (replace <login> with a value from the list above)
./scripts/wp.sh user update <login> --user_pass='LocalDev123!'
```

Then log in at <http://localhost:8080/wp-admin>.

---

## 5. Day-to-day commands

```bash
./scripts/start.sh           # bring stack up
./scripts/stop.sh            # bring stack down (DB volume preserved)
./scripts/reset.sh           # nuke DB volume → next start re-imports the dump
./scripts/sync-from-prod.sh  # pull fresh files + DB from Hostinger
./scripts/wp.sh <command>    # any WP-CLI command, e.g.:
./scripts/wp.sh option get siteurl
./scripts/wp.sh plugin list
./scripts/wp.sh post list --post_type=page --fields=ID,post_title,post_status
```

---

## 6. Editing files

Anything you change inside `wordpress/` is reflected immediately in the
running site (the folder is bind-mounted into the container).

Recommended workflow:

1. Edit `wordpress/wp-content/themes/milgavie/style.css` (or any theme file).
2. Refresh <http://localhost:8080>.
3. When happy, commit the change to git (the production wp-config and
   the database dumps are already excluded by `.gitignore`).
4. Deploy to production via:
   - the `scripts/sync-from-prod.sh` script in **reverse** (an `rsync`
     in the opposite direction – build one when needed), or
   - drag-and-drop in Hostinger File Manager, or
   - SCP, e.g.
     ```bash
     scp wordpress/wp-content/themes/milgavie/style.css \
       hostinger-sankalp:'~/domains/milngaviedentalcare.com/public_html/wp-content/themes/milgavie/style.css'
     ```

---

## 7. Where each piece of state lives

| Concern | Location |
|---------|----------|
| WordPress files | `./wordpress/` (host) ↔ `/var/www/html` (container) |
| Database data | Docker named volume `db_data` (persists across `stop.sh`) |
| Production DB dump | `database/init/01-prod-dump.sql.gz` (auto-import on first boot) |
| Production wp-config (reference) | `wordpress/wp-config.php.production-backup` |
| Local credentials | `.env` (untracked) |

---

## 8. Common pitfalls

- **Site looks unstyled / images are 404** → URLs not rewritten.
  Re-run `./scripts/post-import.sh`.
- **404 on every link except home** → flush rewrite rules:
  `./scripts/wp.sh rewrite flush --hard`
- **DB looks empty** → the dump only auto-imports on a fresh volume. Run
  `./scripts/reset.sh && ./scripts/start.sh`.
- **Port 8080 already in use** → edit the `ports:` mapping in
  `docker-compose.yml` (e.g. `8090:80`) and update `WP_HOME`/`WP_SITEURL`
  in `.env` to match, then `./scripts/reset.sh && ./scripts/start.sh && ./scripts/post-import.sh`.
