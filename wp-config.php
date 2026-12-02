<?php

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
}

if (class_exists(\Dotenv\Dotenv::class) && file_exists(__DIR__ . '/.env')) {
    \Dotenv\Dotenv::createImmutable(__DIR__)->safeLoad();
}

$table_prefix = $_ENV['DB_PREFIX'] ?? 'wp_';

define('DB_NAME', $_ENV['DB_NAME'] ?? 'wordpress');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASSWORD', $_ENV['DB_PASSWORD'] ?? '');
define('DB_HOST', $_ENV['DB_HOST'] ?? '127.0.0.1');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');

define('WP_HOME', $_ENV['WP_HOME'] ?? 'http://localhost');
define('WP_SITEURL', $_ENV['WP_SITEURL'] ?? WP_HOME);

define('WP_CONTENT_DIR', __DIR__ . '/wp-content');
define('WP_CONTENT_URL', WP_HOME . '/wp-content');

define('AUTH_KEY', $_ENV['AUTH_KEY'] ?? 'put-unique-phrase-here');
define('SECURE_AUTH_KEY', $_ENV['SECURE_AUTH_KEY'] ?? 'put-unique-phrase-here');
define('LOGGED_IN_KEY', $_ENV['LOGGED_IN_KEY'] ?? 'put-unique-phrase-here');
define('NONCE_KEY', $_ENV['NONCE_KEY'] ?? 'put-unique-phrase-here');
define('AUTH_SALT', $_ENV['AUTH_SALT'] ?? 'put-unique-phrase-here');
define('SECURE_AUTH_SALT', $_ENV['SECURE_AUTH_SALT'] ?? 'put-unique-phrase-here');
define('LOGGED_IN_SALT', $_ENV['LOGGED_IN_SALT'] ?? 'put-unique-phrase-here');
define('NONCE_SALT', $_ENV['NONCE_SALT'] ?? 'put-unique-phrase-here');

define('ABSPATH', __DIR__ . '/wordpress/');

if (! empty($_ENV['WP_DEBUG'])) {
    define('WP_DEBUG', filter_var($_ENV['WP_DEBUG'], FILTER_VALIDATE_BOOLEAN));
}

require_once ABSPATH . 'wp-settings.php';