# Trio Stationery

A responsive PHP + MySQL stationery shop with a product catalogue, session-based cart, checkout, and protected admin dashboard.

## Features

- Responsive storefront with product search and category filtering
- Product cards with image upload or built-in emoji placeholders
- Session-based shopping cart and quantity updates
- Checkout creates customer orders and deducts stock inside a database transaction
- Admin login with password hashing, password change and session regeneration
- Admin dashboard, product CRUD, category overview and order-status management
- PDO prepared statements, output escaping and CSRF tokens on POST forms
- Upload validation (JPG, PNG, WEBP, GIF; max 2 MB)

## Requirements

- PHP 8.1+ (PHP 8.2+ recommended)
- MySQL 5.7+ or MariaDB 10.4+
- PHP extensions: `pdo_mysql`, `fileinfo`
- Apache or another PHP-capable web server

> GitHub Pages cannot run PHP or MySQL. Use a PHP host, or run locally with XAMPP/WAMP/MAMP.

## Run locally with XAMPP

1. Install and start **Apache** and **MySQL** from XAMPP.
2. Copy this project folder into `C:\xampp\htdocs\trio-stationery` (Windows) or the equivalent document root.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose a separately managed database schema, and import it.
5. Check the database connection defaults in `config/database.php`:
   - host: `127.0.0.1`
   - database: `trio_stationery`
   - username: `root`
   - password: blank (typical local XAMPP default; use your actual MySQL password)
6. In `config/config.php`, set `BASE_URL` to `/trio-stationery` for this XAMPP subfolder install (leave it blank when installed at the domain root).
6. Open `http://localhost/trio-stationery/`.

## Admin login

- URL: `http://localhost/trio-stationery/login.php`
- Username: `admin`
- Starter password: `ChangeMe123!`

**Immediately change the starter password after first login** using Admin → Change password. Use a unique password of at least 12 characters. The database stores a PHP password hash, not the plain-text password.

## Configuration

Set environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` on your server if your credentials differ. Do not commit real production credentials to GitHub. `.env.example` is a template only; the application reads environment variables and does not parse `.env` files.

Make sure `uploads/products/` is writable by the PHP process (typically 755/775 depending on your host). Uploaded files are restricted by extension/MIME validation and PHP execution is denied in that directory.

## GitHub upload

1. Extract the ZIP.
2. Create a new GitHub repository.
3. Upload the contents of this folder (not the ZIP file) or use Git:

```bash
git init
git add .
git commit -m "Initial Trio Stationery project"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
git push -u origin main
```

Replace the remote URL with your own repository URL. Do not commit database backups, production passwords, customer data, or real uploaded customer files.

## Important scope notes

- Checkout currently records orders for **offline / cash-on-delivery arrangement**. No payment gateway, SMS, email delivery, customer accounts, shipping integration or tax invoice integration is configured.
- The original ZIP referenced many local product images and a Windows-specific image path, but those image files were not included in the upload. This rebuilt project therefore uses clean product placeholders and lets the admin upload real images.
- Categories are created by assigning a category name to a product; the admin category page provides a category summary.
- Before production launch, configure HTTPS, backups, a strong unique admin password, server-side rate limiting, privacy/terms pages and your actual business contact details.

## Project structure

```text
trio-stationery/
├── admin/                 # Protected admin pages
├── assets/css/             # Site styles
├── assets/js/              # Small frontend behaviours
├── config/                 # Database and app configuration
├── database/               # SQL schema and starter data
├── includes/               # Shared helpers and layout
├── uploads/products/       # Product images uploaded by admin
├── index.php               # Storefront
├── cart.php                # Shopping cart
├── checkout.php            # Order placement
├── login.php               # Admin sign-in
├── logout.php
└── README.md
```
