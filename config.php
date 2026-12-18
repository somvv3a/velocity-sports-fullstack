<?php
/**
 * Velocity Sports — configuration.
 *
 * Local values live in config.local.php (created by install.php, or by hand).
 * The defaults below are the XAMPP defaults, so a fresh copy runs with no edits.
 *
 * No real secret belongs in this file. Your database password and your admin
 * password are written to config.local.php, which .gitignore keeps out of git.
 */

if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

// Database. These are the XAMPP defaults; a live host's values go in config.local.php.
defined('DB_HOST')        or define('DB_HOST', 'localhost');
defined('DB_NAME')        or define('DB_NAME', 'velocity_sports');
defined('DB_USER')        or define('DB_USER', 'root');
defined('DB_PASS')        or define('DB_PASS', ''); // XAMPP root has no password. Never put a real one here.
defined('DB_PORT')        or define('DB_PORT', '3306');

// Store details
defined('STORE_NAME')     or define('STORE_NAME', 'Velocity Sports');
defined('STORE_EMAIL')    or define('STORE_EMAIL', 'hello@velocitysports.example');
defined('CURRENCY')       or define('CURRENCY', '$');
defined('FREE_SHIP_OVER') or define('FREE_SHIP_OVER', 75.00);
defined('SHIPPING_FEE')   or define('SHIPPING_FEE', 6.00);

// First admin account. install.php asks for these and saves them in config.local.php.
// The empty password below means "not chosen yet": the installer refuses to run
// until you enter one, and nothing here is a working login.
defined('ADMIN_NAME')     or define('ADMIN_NAME', 'Store owner');
defined('ADMIN_EMAIL')    or define('ADMIN_EMAIL', 'admin@velocitysports.local');
defined('ADMIN_PASSWORD') or define('ADMIN_PASSWORD', '');

// Key required by install.php (?key=...). Change it before you put this on a host, or delete install.php after setup.
defined('SETUP_KEY')      or define('SETUP_KEY', 'velocity-setup');

// Set to true only while debugging on your own machine.
defined('DEBUG')          or define('DEBUG', false);

// Bump this after changing CSS or JS so browsers fetch the new files.
defined('ASSET_VERSION')  or define('ASSET_VERSION', '4');
