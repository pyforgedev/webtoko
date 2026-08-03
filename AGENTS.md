# AGENTS.md

MedShop — Toko Alat Kesehatan: a legacy plain-PHP (no framework) web store for health equipment. UI copy is Indonesian (`lang="id"`, `Rp` with `id-ID` grouping). HTML is inline in `.php` files at the repo root; there is no template engine, router, or MVC layer.

## Tech stack

- PHP 8.x + `mysqli` (no PDO, no ORM), vanilla HTML/CSS/JS
- MySQL/MariaDB — tables: `admin`, `produk`, `users` (seed: `toko_kesehatan.sql`)
- Composer deps: `phpmailer/phpmailer`, `tecnickcom/tcpdf` (TCPDF used only in `struk.php`)
- Docker compose: `mariadb:11.4` + `php:apache`
- Design system: "Apothecary modern" (warm paper, pine green, terracotta) — spec in `DESIGN.md`

## Run & setup

- **Docker (recommended)**: `docker compose up -d --build` → app at http://localhost:8080, DB at 127.0.0.1:3306 (loopback-only). Dev root password: `toko_dev_password` (defined in `docker-compose.yml`). `toko_kesehatan.sql` is auto-imported on first DB volume init; DB data persists in the `db_data` volume. Re-import after SQL changes with `docker compose down -v && docker compose up -d` (destructive — wipes the DB volume).
- **Local**: import `toko_kesehatan.sql` into a DB named `toko_kesehatan`, then run `php -S localhost:8000` from the repo root.
- No CI, tests, or lint tooling exists. Composer is the only tooling: `composer install` / `composer update`.
- DB connection defaults (localhost / root / empty password) live in `service/database.php`, overridable via `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` env vars (compose sets them for the `web` container).
- Dev login seeds: customer and admin accounts are created via the registration pages; the seed DB has admin `a` / `a` — dev-only credentials.

## Architecture notes

- Every page includes `service/database.php` and calls `session_start()` itself. `$db` is a global mysqli connection.
- Two independent logins: customer (`login.php` → `$_SESSION['is_login']` + `username`) and admin (`login_admin.php` → `$_SESSION['is_login_admin']` + `username_admin`). Session keys differ per role — check the right one.
- All SQL is built by string interpolation directly from `$_POST`/`$_GET` — there are no prepared statements anywhere and no query layer. Keep new queries in the same style; do not silently refactor to a framework.
- `struk.php` generates a TCPDF receipt PDF and emails it via PHPMailer using `vendor/autoload.php`; SMTP credentials are hardcoded in that file.
- Admin product uploads land in `upload/`, persisted via the `upload_data` volume when running under Docker.
- `service/icons.php` provides the icon helpers (Material Symbols Rounded) used across pages.

## File map

| File | Purpose |
|---|---|
| `index.php` | Customer catalog + search (`?q=`) + hero |
| `login.php` / `registrasi.php` | Customer auth |
| `login_admin.php` / `registrasi_admin.php` | Admin auth |
| `keranjang.php` | Cart + checkout (`payment_method`, stock decrement) |
| `struk.php` | Receipt PDF (TCPDF) + email (PHPMailer) |
| `dashboard.php` / `admin.php` | Admin dashboard + product CRUD |
| `lihat_users.php` / `edit_user.php` | Admin user management |
| `navbar.php` / `navbar_admin.php` | Layout partials |
| `service/database.php` / `service/icons.php` | DB connection / icon helpers |
| `css/` + `login.css` | Styles (design-system.css is the shared foundation) |
| `upload/` | Product images (DB stores filenames) |
| `toko_kesehatan.sql` | DB seed (auto-imported by Docker on fresh volume) |

## Conventions

- **UI copy is Indonesian** — keep it that way in new UI strings; no exclamation marks (per `DESIGN.md`).
- Follow the design system in `DESIGN.md` (colors, type: Fraunces + Plus Jakarta Sans, Material Symbols Rounded icons) rather than ad-hoc styles.
- Keep new SQL in the existing interpolation style (see Architecture notes) — no framework/ORM introduction.
- Follow Conventional Commits for git history (`feat:`, `fix:`, `chore:`, `docs:`, ...).
- Never commit `vendor/`, `PHPMailer-master/`, or `docs/audit/` (gitignored).

## Known risks (do not silently fix, flag first)

- SQL injection everywhere (no prepared statements) — don't deploy publicly without hardening.
- SMTP credentials hardcoded in `struk.php`.
- No CSRF protection on forms; passwords in `users`/`admin` seeds are plaintext (`a`/`a`).
- `docs/audit/` holds review outputs from subagent audits — overwritten in place, current-state only.
