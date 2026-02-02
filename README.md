# Restaurant Ordering & Management System (Core PHP + MySQL)

A simple, student-friendly Restaurant Ordering & Management System built using **PHP 8 + MySQL (PDO)** with **no frameworks**.

## Requirements
- XAMPP (Apache + MySQL) OR any Linux hosting with PHP 8 + MySQL
- PHP extensions: PDO, pdo_mysql

## Setup (XAMPP)
1. Copy folder **restaurant_app** to:
   - `C:\xampp\htdocs\restaurant_app\`

2. Start XAMPP
   - Start **Apache**
   - Start **MySQL**

3. Create DB + Import
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create database: `restaurant_db`
   - Import: `restaurant_app/database.sql`

4. Run
   - Open: `http://localhost/restaurant_app/public/`

> If your folder name is different (e.g. `my_restaurant`), it should still work because BASE_URL auto-detects.
> If needed, edit `config/config.php`.

## Default Accounts

### Admin
- Email: **admin@restaurant.test**
- Password: **Admin@12345**

### Sample Customer
- Email: **customer@test.com**
- Password: **Customer@123**

## Features

### Customer
- Public menu with categories
- Live search (AJAX Fetch)
- Register / login / logout (password_hash + password_verify)
- Session cart (add / update / remove)
- Checkout (creates order + order items)
- My Orders + Order Details with status badges

### Admin
- Admin dashboard (orders today, revenue, menu items)
- Menu item CRUD (add/edit/delete)
- Toggle availability (available/unavailable)
- Orders list + details
- Update order status via AJAX without page reload

## Security
- PDO prepared statements everywhere
- Output escaping helper `e()`
- Session cookie flags (httponly + samesite) and session ID regenerate after login
- Authorization checks for customer/admin
- CSRF protection on all POST forms (token in session)
- .htaccess blocks direct access to `/config`, `/app`, `/database.sql`

## Known Issues / Notes
- This is a simple student project (no payment gateway).
- If your hosting disables `.htaccess`, use server config to block `/config`, `/app`, and `database.sql`.
