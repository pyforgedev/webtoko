# AGENTS.md

Toko Kesehatan — legacy plain-PHP (no framework) web store. UI copy is Indonesian. HTML is inline in `.php` files at the repo root; there is no template engine, router, or MVC layer.

## Run & setup

- Requires PHP with `mysqli` and a MySQL server (local) **or** Docker.
- **Docker (recommended)**: `docker compose up -d --build` → app at http://localhost:8080, DB at 127.0.0.1:3306 (loopback-only). Dev root password: `toko_dev_password` (defined in `docker-compose.yml`). `toko_kesehatan.sql` is auto-imported on first DB volume init; DB data persists in the `db_data` volume. Re-import after SQL changes with `docker compose down -v && docker compose up -d` (destructive — wipes the DB volume).
- **Local**: import `toko_kesehatan.sql` (tables: `admin`, `produk`, `users`) into a DB named `toko_kesehatan`, then run `php -S localhost:8000` from the repo root. No CI, tests, or lint tooling exists.
- DB connection defaults (localhost / root / empty password) live in `service/database.php`, overridable via `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` env vars (compose sets them for the `web` container).
- Composer is the only tooling: `composer install` / `composer update`. Deps: `phpmailer/phpmailer`, `tecnickcom/tcpdf` (used only in `struk.php`).
- Admin product uploads land in `upload/`, persisted via the `upload_data` volume when running under Docker.

## Architecture notes

- Every page includes `service/database.php` and calls `session_start()` itself. `$db` is a global mysqli connection.
- Two independent logins: customer (`login.php` → `$_SESSION['is_login']` + `username`) and admin (`login_admin.php` → `$_SESSION['is_login_admin']` + `username_admin`). Session keys differ per role — check the right one. Note: `index.php` still gates on `$_SESSION['is_masukkan']`, a stale key never set by `login.php`.
- All SQL is built by string interpolation directly from `$_POST`/`$_GET` — there are no prepared statements anywhere and no query layer. Keep new queries in the same style; do not silently refactor to a framework.
- `struk.php` generates a TCPDF receipt PDF and emails it via PHPMailer using `vendor/autoload.php`; SMTP credentials are hardcoded in that file.
- `src/` and `PHPMailer-master/` are dead copies of the PHPMailer source, not used by the app (which uses `vendor/` via composer). Don't edit them.
