<div align="center">

# MedShop — Toko Alat Kesehatan

**Legacy plain-PHP online store for health equipment — catalog, cart, PDF receipt, and admin panel.**

[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.2-8892BF?logo=php&logoColor=white)](https://www.php.net/)
[![MariaDB](https://img.shields.io/badge/MariaDB-11.4-003545?logo=mariadb&logoColor=white)](https://mariadb.org/)
[![Docker](https://img.shields.io/badge/Docker-compose-2496ED?logo=docker&logoColor=white)](https://docs.docker.com/compose/)

</div>

MedShop is a no-framework PHP web store for medical equipment (Indonesian: *Toko Alat Kesehatan*). It ships with a customer storefront, cart and checkout, PDF receipt generation with email delivery, and a full admin panel for product and user management. UI copy is Indonesian, styled with an "Apothecary modern" design system (see [`DESIGN.md`](DESIGN.md)).

> **Production readiness:** this is a legacy codebase — all SQL is built by string interpolation, with no prepared statements. See [Security & known limitations](#security--known-limitations) before deploying publicly.

## Screenshots

![MedShop storefront](docs/preview.png)

## Features

**Customer**
- Product catalog with search (`?q=`) and category filtering
- Customer registration / login (session-based)
- Shopping cart with stock validation, quantity adjustments, and out-of-stock handling
- Checkout with payment method selection and stock decrement
- PDF receipt generated server-side (TCPDF) and emailed (PHPMailer)

**Admin**
- Separate admin login / registration
- Dashboard hub to product and user panels
- Product CRUD with image upload (`upload/`)
- User management (list, edit)

## Tech stack

| Layer | Choice |
|---|---|
| Language | PHP 8.2 (no framework, `mysqli`) |
| Database | MySQL / MariaDB 11.4 |
| PDF | [TCPDF](https://github.com/tecnickcom/TCPDF) |
| Email | [PHPMailer](https://github.com/PHPMailer/PHPMailer) |
| Frontend | Vanilla HTML/CSS/JS, Material Symbols Rounded |
| Dev infra | Docker Compose (php:8.2-apache + MariaDB) |

## Getting started

### Prerequisites

- [Docker](https://docs.docker.com/get-docker/) + Compose plugin (recommended), **or**
- PHP 8.2 with `mysqli`, a MySQL/MariaDB server, and [Composer](https://getcomposer.org/)

### Docker (recommended)

```bash
docker compose up -d --build
```

- App: <http://localhost:8080>
- Database: `127.0.0.1:3306` (loopback-only), root password `toko_dev_password`
- `toko_kesehatan.sql` is auto-imported on first volume init; data persists in the `db_data` and `upload_data` volumes

To re-import the seed after SQL changes:

```bash
docker compose down -v && docker compose up -d
```

> ⚠️ Destructive: `-v` wipes the database and upload volumes.

### Local setup

```bash
composer install
mysql -u root -p -e "CREATE DATABASE toko_kesehatan"
mysql -u root -p toko_kesehatan < toko_kesehatan.sql
php -S localhost:8000
```

Then open <http://localhost:8000>.

### Default credentials

| Role | Username | Password | Notes |
|---|---|---|---|
| Admin | `a` | `a` | From the seed DB — dev only, change before anything real |

Customer accounts are created via `registrasi.php`; admin accounts via `registrasi_admin.php`.

## Environment variables

Connection defaults live in `service/database.php` and can be overridden:

| Variable | Default | Description |
|---|---|---|
| `DB_HOST` | `localhost` | Database host |
| `DB_USER` | `root` | Database user |
| `DB_PASS` | *(empty)* | Database password |
| `DB_NAME` | `toko_kesehatan` | Database name |

## Project structure

```
├── index.php            # Customer catalog + search
├── login.php / registrasi.php           # Customer auth
├── login_admin.php / registrasi_admin.php  # Admin auth
├── keranjang.php        # Cart + checkout
├── struk.php            # Receipt PDF (TCPDF) + email (PHPMailer)
├── dashboard.php        # Admin dashboard
├── admin.php            # Product CRUD + uploads
├── lihat_users.php / edit_user.php   # Admin user management
├── navbar.php / navbar_admin.php     # Layout partials
├── service/
│   ├── database.php     # mysqli connection ($db)
│   └── icons.php        # Icon helpers
├── css/  login.css      # Styles (design-system.css = shared foundation)
├── upload/              # Product images
├── toko_kesehatan.sql   # DB seed (tables: admin, produk, users)
├── DESIGN.md            # "Apothecary modern" design system spec
├── docs/preview.png     # README preview screenshot
└── docker-compose.yml / Dockerfile   # Dev stack
```

## Security & known limitations

Be aware before deploying anywhere public:

- **SQL injection** — all queries are string-interpolated from `$_POST`/`$_GET`; no prepared statements anywhere. Do not expose publicly without migrating to parameterized queries or a query layer.
- **Hardcoded SMTP credentials** in `struk.php` — move to environment variables.
- **No CSRF protection** on forms; sessions without hardening.
- **Plaintext seed credentials** (`admin`: `a`/`a`) — dev only.
- **No tests, CI, or linting** — contributions should at least keep pages working under both Docker and local setups.

## Contributing

Contributions are welcome. Please keep changes small and follow [Conventional Commits](https://www.conventionalcommits.org/) (e.g. `feat:`, `fix:`, `docs:`). Match the existing legacy style — this repo deliberately does not introduce a framework or query layer.

1. Fork the repo and create a feature branch
2. Make your change (keep UI copy in Indonesian, follow `DESIGN.md`)
3. Test with Docker Compose and locally
4. Open a pull request

## License

[MIT](LICENSE) © 2026 Masyura Fanni Ramadhan (pyforgedev)
