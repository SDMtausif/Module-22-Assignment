# MyShop: Laravel E-Commerce Application

## Presentation video

Video link: ADD_YOUR_VIDEO_LINK_HERE

## Features

- Home page with hero slider, brands, categories, latest and featured products
- Product list and details, filtering by brand and category
- OTP login (Laravel Sanctum, session based), profile and logout
- Shopping cart and wishlist
- Checkout with the SSLCommerz sandbox
- Order history and order details

## Requirements

PHP 8.3 or newer, Composer and MySQL.

## Setup

1. Create a MySQL database named `ecommerce`.
2. Run:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

3. Open http://localhost:8000

## Login OTP

Mail is written to the log by default. After requesting an OTP, read it in `storage/logs/laravel.log`.

## Payment

Set `SSLCZ_STORE_ID` and `SSLCZ_STORE_PASSWORD` in `.env` to your SSLCommerz sandbox credentials.
Use the test payment options shown on the sandbox page. An internet connection is required.
# Module-22-Assignment
