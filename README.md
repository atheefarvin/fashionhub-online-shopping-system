# FashionHub – Online Fashion Shopping Management System

FashionHub is a PHP and MySQL-based online fashion shopping system developed as an academic project. It demonstrates core e-commerce workflows, database interaction, and a layered application structure.

## Features

- Customer registration, login, and logout
- Product catalogue with category browsing and keyword search
- Individual product details and stock display
- Shopping cart with quantity updates and item removal
- Checkout and order placement
- Customer order history
- Admin dashboard for adding and deleting products
- Cash on Delivery and a demonstration-only card payment option

## Technology Stack

- PHP 8 or later
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP (local development environment)

## Architecture and Design Patterns

- **Three-Tier Architecture:** Presentation, business logic, and data access responsibilities are separated across the project.
- **Factory Method Pattern:** `business/PaymentFactory.php` creates the selected payment method.
- **Repository Pattern:** `data/ProductRepository.php` provides product data-access operations.

## Project Structure

```text
FashionHub/
├── admin/
│   └── index.php
├── business/
│   └── PaymentFactory.php
├── config/
│   └── database.php
├── css/
│   └── style.css
├── data/
│   └── ProductRepository.php
├── js/
│   └── app.js
├── partials/
│   ├── footer.php
│   └── header.php
├── database.sql
├── index.php
├── products.php
├── product.php
├── register.php
├── login.php
├── logout.php
├── cart.php
├── checkout.php
└── orders.php
```

## Run Locally

1. Install XAMPP with Apache and MySQL.
2. Extract the project folder into `C:\xampp\htdocs\`.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import the included `database.sql` file.
6. Check the database credentials in `config/database.php` and update them if your local setup differs.
7. Open `http://localhost/FashionHub/` in a browser.
8. Register a customer account to test the shopping workflow.

### Enable the demo admin account

After registering an account, run the following SQL in phpMyAdmin, replacing the email with the registered account email:

```sql
UPDATE users SET is_admin = 1 WHERE email = 'your-email@example.com';
```

Then sign in and visit `http://localhost/FashionHub/admin/`.

## Important Notes

- The card payment option is for demonstration only. It does not collect card details or process real payments.
- This project is intended for academic and local learning use, not production deployment.
- Before any public deployment, add appropriate security protections, including CSRF protection, stronger input and upload validation, secure session handling, and a real payment provider.
- Replace demo product image URLs with images you have permission to use.

## Project Context

This repository contains the source files for the FashionHub academic project.
