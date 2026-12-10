# Tasty Ice-Cream Shop
<img width="1913" height="906" alt="image" src="https://github.com/user-attachments/assets/8743bd2f-b56e-4dc9-9de3-9349fbada819" />

Tasty Ice-Cream is a PHP and MySQL storefront for browsing and ordering ice cream. Customers can create accounts, browse active products, add items to a cart or wishlist, place orders, manage their profile, and send messages. Sellers can sign in to manage products and orders through the dashboard.

## Features

- Home, About, Menu, and Contact pages
- Customer registration, login, profile, cart, wishlist, and order history
- Product browsing, search, and checkout
- Seller registration and dashboard
- Seller product and order management
- Contact messages
- Responsive styling and interactive navigation

## Technology

- PHP with PDO for database access
- MySQL or MariaDB
- HTML, CSS, and JavaScript
- Font Awesome, Boxicons, and SweetAlert for interface icons and alerts

## Project layout

The PHP pages, CSS files, and JavaScript files are currently at the project root. Images and uploaded product/profile images are stored in `image/` and `upload_file/` respectively.

Key pages include:

- `index.php` — redirects to the storefront at `home.php`
- `menu.php` — lists products whose database status is `active`
- `login.php` and `register.php` — customer sign-in and registration; seller credentials can also sign in through `login.php`
- `admin_login.php` and `dashboard.php` — seller/admin sign-in and dashboard
- `checkout.php` and `order.php` — checkout and customer order history

## Setup

1. Deploy the project to a PHP-enabled web server. PHP files must be served by PHP; opening them directly from the filesystem will not run them.
2. Configure the database host, port, database name, username, and password in `connect.php`. Keep real credentials private and out of public repositories.
3. Import the standalone `icecream_shop_tables.sql` migration into the database used by the app. The migration adds the shop tables and starter product rows. Keep this SQL file outside the public web root after importing it.
4. Ensure PHP can write uploaded images into `upload_file/`.
5. Deploy the project files and open the site root. The menu displays only products with `status = 'active'`.

The older `icecream.sql` includes a database dump for a different project. For an existing database, use the standalone shop migration rather than re-importing that full dump.

## Notes

- Starter menu prices and stock counts are sample values; review them before accepting orders.
- The seller/admin account is seeded by the migration. Keep its initial credentials private and change them after first sign-in.
- Product, cart, wishlist, order, and message pages require the corresponding shop tables to exist in the connected database.
