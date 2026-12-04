# Nico Fashion — Editorial Fashion and Apparel Storefront

A full-stack fashion and apparel web platform built with PHP and MySQL, featuring seasonal lookbooks, product catalog filtering, shopping cart and order checkout, customer account access, and an administration panel.

## Live Demo

https://eman-pro.alwaysdata.net/nico-fashion/

## Key Features and Pages

- index.php: Editorial landing page showcasing featured collections, seasonal lookbooks, and quick links to shopping categories.
- shop.php / collection.php: Product catalog with category and size filtering, item details, and quick add-to-cart actions.
- cart.php and checkout.php: Shopping bag management and order placement backed by MySQL.
- account.php and login.php: Customer account portal with order history and a ready-to-use demo account.
- admin/login.php: Private administration panel for managing apparel items, collections, and customer orders.

## Local Setup (XAMPP)

1. Move the nico-fashion folder into C:\xampp\htdocs\nico-fashion.
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/nico-fashion/ in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- Demo Customer Account: Use the demo login option on the sign-in page or sign in with client@nico-fashion.io / demo1234.
- Admin Panel: Open http://localhost/nico-fashion/admin/login.php and sign in with admin / admin123.

## Deployment on AlwaysData

- Live URL: https://eman-pro.alwaysdata.net/nico-fashion/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.
