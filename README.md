# Tijara DZ

A professional SaaS-style POS and inventory platform built with pure PHP, MySQL, HTML, CSS, and Vanilla JavaScript.

## Features
- Modern dashboard UI with sidebar, cards, and responsive layout
- POS cart system with barcode scan support, quantity controls, tax and discount
- Invoice generation and printable invoices
- Inventory management with product categories, image upload, low-stock alerts
- Customer management and sales analytics
- Secure auth with password hashing and prepared statements
- Modular file structure for `auth`, `dashboard`, `products`, `sales`, `customers`, `invoices`, `scanner`, `api`, `includes`

## Setup
1. Import the database schema from `sql/tijara_schema.sql` into MySQL.
2. Update database credentials in `includes/config.php` if needed.
3. Place the project in your MAMP `htdocs` folder and open `http://localhost/tijara_dz/`.
4. Register a new user, then access the dashboard and POS system.

## Entrypoints
- `/tijara_dz/auth/login.php`
- `/tijara_dz/dashboard/index.php`
- `/tijara_dz/products/index.php`
- `/tijara_dz/sales/pos.php`
- `/tijara_dz/customers/index.php`
- `/tijara_dz/invoices/list.php`
- `/tijara_dz/scanner/camera.php`

## Notes
- Root legacy files now redirect into the new structured modules.
- The app uses `api/cart.php`, `api/products.php`, `api/metrics.php`, and `api/customers.php` for AJAX support.
