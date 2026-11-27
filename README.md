# Customer Loyalty Rewards System

A Core PHP + MySQL college project demonstrating product QR verification, one-time QR redemption, points transactions, reward redemption and admin monitoring.

## Features included
- Customer registration/login with password hashing and PDO.
- Customer dashboard, points history, profile, QR scanning/manual token entry.
- Admin dashboard, customer listing, product creation, random QR token generation, reward management, redemption listing, fraud logs, basic monthly chart and audit log.
- QR tokens are generated using `random_bytes(24)`; only SHA-256 hashes are stored.
- QR redemption locks the row with `SELECT ... FOR UPDATE` and records points in a database transaction.
- CSRF tokens on POST forms and output escaping.

## Requirements
- XAMPP with PHP 8.1+ and MySQL/MariaDB.
- Internet connection for Bootstrap, QR scanner, QR generator and Chart.js CDN assets.

## Installation (Windows/XAMPP)
1. Extract the `customer-loyalty-rewards` folder into `C:\\xampp\\htdocs\\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/customer_loyalty.sql`.
5. Check `config/config.php`. Default local XAMPP values are database `customer_loyalty`, user `root`, empty password, host `127.0.0.1`.
6. Open `http://localhost/customer-loyalty-rewards/setup_admin.php` once. This creates/updates the admin login shown below.
7. Admin login: username `riddhi` / password `riddhi one two three` (email: `riddhi@example.com`)..
8. Immediately delete `setup_admin.php` and change the admin password hash in the database before using this outside a local demo.
9. Open `http://localhost/customer-loyalty-rewards/`.

## Demo flow
1. Register a customer.
2. Login as admin in a separate browser/incognito session.
3. Add a product and generate one or more QR codes.
4. Copy the displayed QR token or scan its QR image as the customer.
5. Verify that points are credited once; a second attempt is rejected and logged.
6. Add a reward and redeem it from the customer portal when the points balance is sufficient.

## Important limitations / security review required
This is a functional college-project starter, not a production-certified rewards platform. Before public deployment add login rate limiting, password-change flow, admin account provisioning, secure HTTPS cookie configuration, full account status controls, product batch UI, QR disable/expiry UI, stronger authorization and audit coverage, image upload validation, email verification, and automated concurrency/security tests. The initial admin setup uses a temporary demo password and must be removed immediately after setup. CDN libraries require internet access. Camera scanning requires localhost or HTTPS.

## Project Screenshots

### Home Page
![Home Page](ScreenShot/Home_page.png)

### Registration Page
![Registration Page](ScreenShot/Registration_page.png)

### Admin Login Page
![Admin Login Page](ScreenShot/Admin_page.png)

### Admin Dashboard
![Admin Dashboard](ScreenShot/Admin_dashboard.png)

### Product & QR Generation
![Product & QR Generation](ScreenShot/product_&_QR_generation.png)

### Customer Dashboard
![Customer Dashboard](ScreenShot/customer_dashboard.png)

### Customer Available Rewards
![Customer Available Rewards](ScreenShot/customer_avilable_reward.png)

### Customer Profile
![Customer Profile](ScreenShot/customer_profile.png)

### QR Scan
![QR Scan](ScreenShot/QR_scan.png)

## Documentation
See `ASSUMPTIONS.md`, `ARCHITECTURE.md`, `AI_LOG.md`, and `tests/test-plan.md`.
