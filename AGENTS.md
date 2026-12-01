# AGENTS.md

## Overview
HasilTani Digital is an agricultural e-commerce web platform for Kecamatan Bupon, Luwu Regency. Features market price boundaries (`harga_min`, `harga_max`, `harga_rekomendasi`, `toleransi`), multi-role portals (`admin`, `petani`, `pembeli`), cart/checkout, payment verification, and sentiment-based price adjustments.

## Dev Commands
- **Dev Server:** `php -S localhost:8000` (run from project root)
- **Lint Single File:** `php -l path/to/file.php`
- **Lint Entire Codebase (PowerShell):** `Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }`
- **Database Import / Seed:** `mysql -u root hasil_tani < database/hasil_tani.sql`

## Architecture & Conventions
- **Runtime:** Procedural PHP 8.x + MySQL/MariaDB (`mysqli`).
- **Database (`config/database.php`):**
  - Global connection: `$conn`.
  - Helpers: `query($sql)`, `getRow($sql)`, `getRows($sql)`, `escape($str)`.
- **Auth Guard (`includes/auth_check.php`):**
  - Roles: `admin`, `petani`, `pembeli`.
  - Functions: `cekLogin()`, `cekRole($role)`, `isLoggedIn()`, `isRole($role)`, `getRoleBadge($role)`.
- **UI & Layout:**
  - Injected via `includes/header.php` and `includes/footer.php`.
  - TailwindCSS via CDN with custom color palette (`brand`, `sand`, `ink`), FontAwesome 6, Google Fonts (`Plus Jakarta Sans`, `Space Grotesk`).
- **Directory Layout:**
  - `admin/` - Portal for user, komoditas, market price management, and reporting.
  - `petani/` - Farmer operations: stock/product listing, order management, payment methods.
  - `pembeli/` - Buyer operations: catalog, cart, checkout, payment proof upload, reviews.
  - `api/` - JSON API endpoints (`api/harga.php`).
  - `config/`, `includes/`, `database/`, `uploads/`.

## Key Gotchas & Rules
- **Input Sanitization:** Sanitize inputs via `escape()` or prepared statements on every query.
- **Upload Paths:** Handlers save files to `uploads/produk/` or `uploads/komoditas/` with `uniqid()` prefixes; subdirectories resolve file system operations using `../` prefix relative to execution scripts.
- **Dynamic Price Bounding:** Centralized in `includes/functions.php` (`calculatePriceAdjustment()`). When farmers list products, seller price is bounded to `harga_rekomendasi ± toleransi%`.
- **Auth Redirection:** Subdirectory scripts (`admin/*`, `petani/*`, `pembeli/*`) redirect relative to parent (`../login.php`, `../index.php`). Keep path context intact when adding new routes.
