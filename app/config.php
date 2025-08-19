<?php
// Application configuration
define('APP_NAME', 'Ticket Support System');
define('APP_DEBUG', true);

// Database configuration
define('DB_HOST', 'localhost:3307');
define('DB_NAME', 'ticket_system');
define('DB_USER', 'root');
define('DB_PASS', '');

// Security
//define('SECRET_KEY', 'your-secret-key-here');

// Paths
define('BASE_PATH', '/ticket-system/public');
define('APP_PATH', '/ticket-system');

define('VIEW_PATH', __DIR__ . '/../templates');
define('LOG_PATH', __DIR__ . '/../logs/app.log');

// Default timezone
date_default_timezone_set('UTC');