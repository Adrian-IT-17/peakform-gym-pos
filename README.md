# PeakForm Gym Gear POS

PeakForm Gym Gear is a complete, authenticated point-of-sale system for a gym equipment and supplements shop. It combines inventory, customers, staff accounts, stock-safe checkout, sales reporting, and secure image handling in a responsive original interface.

## Team

**Course:** IT0049 Web System Technologies
**Section:** TC35
**Professor:** Prof. Roman Villones

| Name | Role |
|---|---|
| Patrick Miguel S. Louis | UI/UX Designer / Frontend Developer  |
| Louis Mari R. Demata | Database Administrator / QA Tester |
| John Adrian Reforsado | Project Lead / Full-Stack Developer|

## Features

- Username-based staff authentication with login throttling and no public registration
- Dashboard with today's revenue, product count, stock warnings, and recent sales
- Searchable, paginated product, customer, and staff management
- Secure product and avatar uploads, re-encoded as WebP and cover-cropped
- Transactional checkout with row locking, server-calculated totals, and oversell prevention
- Filterable sales history with eager-loaded relations and filtered revenue total
- Friendly protected-delete rules that preserve transaction history
- Responsive Blade/Tailwind interface with Alpine-powered live sale totals
- Royal-blue `#3643BA` PeakForm visual system with white cards and a light-gray workspace
- Seed data, automated feature tests, and a standalone MySQL schema export

## Tech stack

Laravel 13, PHP 8.3+, SQLite or MySQL 8+, Blade, Tailwind CSS 4 via Vite, Alpine.js, Intervention Image (GD), and PHPUnit.

## Requirements

- PHP 8.3+ with `pdo_sqlite`, `gd`, and standard Laravel extensions (`pdo_mysql` when using MySQL)
- Composer 2
- SQLite 3, or MySQL 8+/MariaDB 10.6+
- Node.js 20+ and npm

## Local setup

```bash
git clone https://github.com/YOUR-USERNAME/peakform-gym-pos.git
cd peakform-gym-pos
composer install
npm install
npm run build
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Visit `http://127.0.0.1:8000`.

The default `.env.example` uses SQLite so the commands above work without a database server.

### Using MySQL instead (as in the course schema)

Create the database first:

```sql
CREATE DATABASE peakform_gym_pos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then set `DB_CONNECTION=mysql` and uncomment the `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values in `.env` before running `php artisan migrate:fresh --seed`. The equivalent standalone MySQL schema is available at `database/sql/peakform_gym_pos.sql`.

The image workflow requires PHP GD. On Ubuntu with PHP 8.3, install it with `sudo apt-get install php8.3-gd`; use the equivalent GD package for your operating system and PHP version.

### Default accounts

| Role | Username | Password |
|---|---|---|
| Administrator | `admin` | `Admin@12345` |
| Staff | `marco` | `Staff@12345` |
| Staff | `lea` | `Staff@12345` |

Change seeded passwords before using the application outside a classroom/demo environment.

## How to use

1. **Log in** at `/login` with a staff username and password (for example `admin` / `Admin@12345`).
2. **Dashboard** shows today's revenue, product count, low-stock items, and the latest sales.
3. **Products:** add items with a price, stock quantity, and optional image. Edit or delete them from the list.
4. **Customers:** add regular customers with a name, email, and optional phone number.
5. **Staff:** add staff accounts with an optional avatar. New accounts need a password of at least 8 characters.
6. **Record Sale:** choose a product, optionally choose a customer (the default is "Walk-in customer"), enter a quantity, and submit. The live total updates as you type. If the quantity exceeds available stock, the sale is rejected with a clear message and stock is left unchanged.
7. **Sales History:** review past transactions and filter them by date range to see the filtered total.
8. **Log out** from the navigation menu when finished.

## Screenshots

| | |
|---|---|
| ![Login](docs/screenshots/01-login.png) | ![Dashboard](docs/screenshots/02-dashboard.png) |
| ![Products](docs/screenshots/03-products.png) | ![Product form](docs/screenshots/04-product-form.png) |
| ![Customers](docs/screenshots/05-customers.png) | ![Staff](docs/screenshots/06-staff.png) |
| ![Record sale](docs/screenshots/07-record-sale.png) | ![Sale success](docs/screenshots/08-sale-success.png) |
| ![Oversell rejected](docs/screenshots/09-oversell-rejected.png) | ![Sales history](docs/screenshots/10-sales-history.png) |
| ![Guest redirect](docs/screenshots/11-guest-redirect.png) | |

**Setup and verification**

![Migrate and seed](docs/screenshots/12-migrate-seed.png)
![Tests passing](docs/screenshots/13-tests-passing.png)
![Database tables](docs/screenshots/14-db-tables.png)
![Foreign keys](docs/screenshots/15-foreign-keys.png)
![Hashed passwords](docs/screenshots/16-hashed-passwords.png)

## Database design

The assignment's four-table schema is kept: each domain table has `created_at` only and models disable `updated_at`.

```mermaid
erDiagram
    PRODUCTS ||--o{ SALES : contains
    CUSTOMERS o|--o{ SALES : makes
    USERS ||--o{ SALES : records
    PRODUCTS {
        bigint id PK
        varchar name
        decimal price
        int stock_quantity
        varchar image
        datetime created_at
    }
    CUSTOMERS {
        bigint id PK
        varchar full_name
        varchar email
        varchar phone
        datetime created_at
    }
    USERS {
        bigint id PK
        varchar username UK
        varchar full_name
        varchar password
        varchar avatar
        datetime created_at
    }
    SALES {
        bigint id PK
        bigint product_id FK
        bigint customer_id FK
        bigint sold_by FK
        int quantity
        decimal total_price
        datetime created_at
    }
```

The SQL export is at [`database/sql/peakform_gym_pos.sql`](database/sql/peakform_gym_pos.sql). Migrations are the canonical source of truth.

## Routes

| Method | URI | Purpose |
|---|---|---|
| GET, POST | `/login` | Show/process username login |
| POST | `/logout` | End the current session |
| GET | `/dashboard` | Store overview |
| Resource | `/products` | Product CRUD |
| Resource | `/customers` | Customer CRUD |
| Resource | `/staff` | Staff CRUD |
| GET | `/sales/create` | Checkout form |
| POST | `/sales` | Record a sale |
| GET | `/sales` | Filterable sales history |

All routes except login require authentication. Every mutating form uses CSRF protection.

## Stock and oversell protection

`SaleService::record()` starts a database transaction and re-fetches the product using `lockForUpdate()`. It verifies available stock after acquiring the lock, rejects an excessive quantity, calculates the total from the database price, decrements stock, and inserts the sale atomically. The submitted browser total is never trusted. Seeded sales also pass through this service so seeded stock remains consistent.

## Security measures

- Form Request validation for every create/update action
- Hashed password model cast; minimum eight characters and confirmation for new staff
- Login session regeneration, logout invalidation, and five-attempt-per-minute throttle
- Restricted image MIME, size, and dimensions; random names; WebP re-encoding strips metadata and embedded payloads
- Escaped Blade output, guarded mass assignment, CSRF tokens, and ORM queries
- Auth middleware around every management route
- Eager loading in reporting to prevent N+1 queries

## Delete decisions

- Products and staff referenced by sales are retained (`RESTRICT`) to preserve an auditable history.
- Customers may be deleted; their sales remain and become walk-in records (`SET NULL`).
- A signed-in user cannot delete their own account.
- Stored images are removed when an unreferenced record is deleted or its image is replaced.

## Project structure

```text
app/Http/Controllers     Thin HTTP/controller layer
app/Http/Requests        Validation and friendly messages
app/Models               Eloquent entities and relationships
app/Services             Transactional sale and image workflows
database/migrations      Four-table relational schema
database/seeders         Realistic demo dataset
database/sql             Portable MySQL schema export
resources/views          Layout, components, and feature pages
tests/Feature            Authentication, sale, upload, and delete tests
```

## Tests and quality checks

Tests use an in-memory SQLite database. The image-processing cases require the documented GD extension and verify WebP output dimensions as well as file cleanup.

```bash
php artisan test
vendor/bin/pint --test
npm run build
```

To reset a local development database and reload demo data:

```bash
php artisan migrate:fresh --seed
```

## Design assumptions

- Prices are Philippine pesos and are stored to two decimal places.
- Primary and foreign keys use `BIGINT UNSIGNED` (the Laravel default) instead of `INT`; all required relationships are unchanged.
- Customer emails identify contact details but are not login credentials and are not required to be unique by the supplied schema.
- Any authenticated staff account may manage other staff, matching the assignment's single-role schema.
- Dates are displayed in the configured `Asia/Manila` timezone by default.
- Hosting was waived by the professor, so the repository is the deliverable and the app is run locally using the setup steps above.
