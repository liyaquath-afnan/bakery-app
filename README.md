# 🍫 The Brownie Bar — PHP CRUD Application

A full-featured brownie e-commerce app with two user roles: **Seller** and **Buyer**.

---

## Tech Stack
- **Backend**: PHP 8+ (PDO)
- **Database**: MySQL / MariaDB
- **Frontend**: Vanilla HTML/CSS (no framework needed)
- **Session-based auth** with password hashing (bcrypt)

---

## Features

### Seller
- Register / Login
- **Create** brownie listings (name, description, price, stock)
- **Read** — dashboard with stats (listings, orders, revenue)
- **Update** — edit any brownie listing
- **Delete** — remove listings
- View all customer orders and **update order status** (pending → confirmed → delivered / cancelled)

### Buyer
- Register / Login
- Browse available brownies
- Add to cart (session-based), update quantities, remove items
- **Checkout** → creates order, decrements stock atomically
- View personal order history
- **Cancel** pending orders (stock is restored automatically)

---

## Setup Instructions

### 1. Requirements
- PHP 8.0+
- MySQL 5.7+ or MariaDB
- A web server: Apache with mod_rewrite / Nginx / PHP built-in server

### 2. Database
```bash
mysql -u root -p < database.sql
```
This creates the `brownie_shop` database, all tables, and sample data.

### 3. Configure DB credentials
Edit `includes/config.php`:
```php
define('DB_USER', 'your_mysql_username');
define('DB_PASS', 'your_mysql_password');
```

### 4. Run locally with PHP built-in server
```bash
cd brownie-shop
php -S localhost:8000
```
Then visit: http://localhost:8000

### 5. Apache / Nginx
Point your document root to the `brownie-shop/` folder. No `.htaccess` required — all routing uses direct PHP file links.

---

## Demo Accounts
*(Password for both: `password`)*

| Role   | Email                  |
|--------|------------------------|
| Seller | betty@brownies.com     |
| Buyer  | john@example.com       |

---

## File Structure
```
brownie-shop/
├── index.php               # Login page
├── register.php            # Registration page
├── logout.php              # Logout handler
├── database.sql            # DB schema + seed data
├── includes/
│   ├── config.php          # DB connection (PDO)
│   ├── auth.php            # Login, register, session helpers
│   └── layout.php          # Shared header/footer HTML
├── assets/
│   └── css/style.css       # All styles
├── seller/
│   ├── dashboard.php       # Seller stats overview
│   ├── brownies.php        # List + delete brownies
│   ├── brownie_form.php    # Add / edit brownie (single form)
│   └── orders.php          # View + update order status
└── buyer/
    ├── dashboard.php       # Buyer overview
    ├── shop.php            # Browse + add to cart
    ├── cart.php            # Cart + checkout
    └── orders.php          # Order history + cancel
```

---

## CRUD Summary

| Entity   | Create             | Read                  | Update               | Delete              |
|----------|--------------------|-----------------------|----------------------|---------------------|
| Brownie  | brownie_form.php   | brownies.php          | brownie_form.php     | brownies.php        |
| Order    | cart.php (checkout)| orders.php (both roles)| seller/orders.php   | buyer/orders.php (cancel) |
| User     | register.php       | dashboard.php         | —                    | —                   |
