# Rosa Bloom | Flower Shop

A web programming project by **Jana Tahayni and Yamama Sawalha**, 2024–2025. This local demo restores the PHP storefront from the original project files and a reconstructed database.

## Features

- Browse flowers by type and color, occasion collections, event decorations and vases.
- Register, sign in, save favorites, change bag quantities and schedule a delivery.
- Review orders, update their status, list customers and add or remove products from the admin dashboard.

## Run locally on Windows

1. Install XAMPP with PHP 8.2 or newer. Put this folder at C:\xampp\htdocs\rosa-bloom so index.php is directly inside it.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin/ and use Import at server level. Select database/rosa_bloom.sql and run it once. It creates rosa_bloom, six tables and 98 sample products. If you already have a database called rosa_bloom, back it up and use a separate instance or change the database name in both SQL and configuration before importing.
4. Open http://localhost/rosa-bloom/ and use the profile icon to register. Use an internet connection for CDN resources. The PHP dependencies are included. Composer can restore them with composer install if vendor is missing.

### Admin access

Register a second demo account. In phpMyAdmin select rosa_bloom, open SQL and run the following after substituting the email of that account.

```sql
UPDATE customers SET is_admin = 1 WHERE email = 'admin@example.com';
```

Sign out, then sign in again with the promoted account. No accounts or fixed passwords are shipped.

### Configuration

PHP uses mysqli with mysqlnd. Local defaults are 127.0.0.1, port 3306, database rosa_bloom, user root and an empty password for a default local XAMPP install. Override with DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASSWORD in the server environment. Use a dedicated database user outside local testing. Email recovery needs SMTP_USER and SMTP_PASSWORD for Gmail SMTP. Never commit credentials or real database exports.

## What was restored

The original SQL dump was unavailable. The schema follows the relationships on page 7 of the project report and the PHP queries. The catalog uses project photos paired with sample names, descriptions, prices and stock. No historical customers, favorites or orders were recovered.

The demo standardizes image_url, customer_favorites and created_at, adds is_admin and protects admin routes. It reconnects favorites and bag updates, removes duplicate flower click handlers and calculates order totals from stored prices inside a database transaction.

## Limitations

This is a local portfolio demo. Sales charts are illustrative. Customer records are read-only. Product editing is unavailable. Products with orders are protected against deletion. Cancelling changes the status only and does not replenish stock. Checkout records orders without processing payments. Use fictional customer details. Before public deployment review access controls, CSRF protection, session settings, output escaping, uploads, rate limits and mail recovery. GitHub Pages cannot run the PHP backend.

## Quick check

Register and sign in, add one flower to favorites, add it to the bag, change its quantity and refresh. Choose a future delivery date and submit. Verify the order with the admin account. A blank catalog usually means the SQL import was skipped or the database settings differ.
