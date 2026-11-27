<?php
declare(strict_types=1);
define('APP_NAME', 'Loyalty Rewards');
define('BASE_URL', '/customer-loyalty-rewards');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'customer_loyalty');
define('DB_USER', 'root');
define('DB_PASS', '');
define('QR_POINTS_DEFAULT', 10);
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}
