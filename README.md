# Rosa Bloom

A flower shop built with **PHP, MySQL, JavaScript and Bootstrap**. Customers can find a bouquet by color or occasion, save favorites and schedule delivery. Shop staff can review incoming orders and update their status.

[Storefront](#storefront) · [Admin dashboard](#admin-dashboard) · [Run locally](#run-locally) · [Database](#database)

![Rosa Bloom storefront featuring floral table arrangements](docs/screenshots/decorations.png)

## Storefront

| Filter by flower and color | Browse by occasion |
| --- | --- |
| [![Pink flowers filtered by color](docs/screenshots/flowers.png)](docs/screenshots/flowers.png) | [![Collections for weddings, birthdays and other occasions](docs/screenshots/occasions.png)](docs/screenshots/occasions.png) |
| **Sign in** | **Save favorites** |
| [![Customer sign-in form](docs/screenshots/signin.png)](docs/screenshots/signin.png) | [![Saved products with shopping bag actions](docs/screenshots/favorites.png)](docs/screenshots/favorites.png) |

Customers can add items to the bag, change quantities and select a delivery date. PHP reads current prices from the database at checkout. A single transaction records the order and its items, deducts stock and clears the purchased items from the bag.

## Admin dashboard

![Product form and inventory table](docs/screenshots/products.png)

Administrators can add products, remove products with no order history, view customers and mark orders as Pending, Completed or Cancelled.

> Screenshots come from the original 2024–2025 project report. The restored demo uses a sample catalog. Prices, inventory and some controls differ from the screenshots.

## Run locally

1. Start Apache and MySQL in XAMPP with PHP 8.2 or newer, mysqli and mysqlnd.
2. Place the project in `C:\xampp\htdocs\rosa-bloom`. Check that `index.php` sits directly inside that folder.
3. Open [phpMyAdmin](http://localhost/phpmyadmin/) at server level. Import [database/rosa_bloom.sql](database/rosa_bloom.sql) once on a fresh setup. Back up any existing database named `rosa_bloom` first.
4. Visit [localhost/rosa-bloom](http://localhost/rosa-bloom/) and create a test account. Internet access is needed for CDN assets. Run `composer install` if the vendor directory is missing.

**Try the order flow.** Save a flower, add it to the bag and change its quantity. Refresh to check that the change persisted. Select a future delivery date and place the order. Use a second account to review it in the dashboard.

<details>
<summary>Set up an administrator and configure the local environment</summary>

Register a second account. Select the `rosa_bloom` database and substitute the email of that account below.

```sql
UPDATE customers SET is_admin = 1 WHERE email = 'admin@example.com';
```

Sign out and sign in again with the promoted account. No administrator password is bundled.

The local connection defaults to `127.0.0.1:3306`, user `root` and an empty password. Override these defaults through `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and `DB_PASSWORD`. Email recovery requires `SMTP_USER` and `SMTP_PASSWORD` for Gmail SMTP. Keep credentials outside version control.

</details>

## Database

The schema was reconstructed from the report diagram and PHP queries. It includes **98 sample products** across flowers, occasions, decorations and vases, with no historical customer or order records.

| Tables | Purpose |
| --- | --- |
| `customers`, `products` | Accounts, roles, catalog and stock |
| `customer_favorites`, `customer_cart` | Saved products and quantities per account |
| `orders`, `order_items` | Delivery details, order status, quantities and prices at checkout |

## Demo scope

Checkout records orders without taking payments. Customer records are read-only, product editing is unavailable and charts use illustrative data. Cancellation changes the order status without restoring stock. Use fictional customer details for testing. This local build needs a security review before public deployment.

## Authors

**Jana Tahayni** and **Yamama Sawalha** · Web Programming · 2024–2025
