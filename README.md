# Warah Store

Laravel 13 storefront and admin application for Warah. The old static HTML pages are kept in `legacy-html/` as a reference; the application itself is served from Laravel's `public/` directory.

## Requirements

- PHP 8.3 or newer with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, and `gd`
- Composer
- MySQL 8 or MariaDB

## Local setup

1. Create a MySQL database named `warah_store`.
2. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` for your local MySQL account.
3. Install packages with `composer install` if needed.
4. Run `php artisan key:generate` only if `APP_KEY` is empty.
5. Run `php artisan migrate --seed` to create tables and the initial Warah collections and editable sample catalog.
6. Run `php artisan storage:link` so product and collection uploads can be served.
7. Start the site with `php artisan serve` and open the shown local URL.

## First admin account

Register a normal account at `/register`, then promote that account from the project directory:

```sh
php artisan admin:make your-email@example.com
```

Confirm the prompt, then sign in at `/login` and visit `/admin`.

## Store behavior

- Store pages: `/`, `/shop`, `/shop/{product-slug}`, `/cart`, `/checkout`, `/account/orders`
- Admin: `/admin` with product and collection management, inventory, order status, and appointment requests
- Checkout currently accepts cash on delivery. Online payment credentials were not provided.
- Shipping is ৳80 under ৳3,000 and free from ৳3,000; change `STORE_SHIPPING_FEE` and `STORE_FREE_SHIPPING_THRESHOLD` in `.env` to adjust it.
- Seeded product names, prices, sizes, and stock are sample data. Replace them in Admin before taking live orders.
- Product/category uploads are stored on Laravel's public disk. Current collection photography references the source Warah portfolio site.
