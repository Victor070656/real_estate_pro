<?php
// Application Configuration

// Site Settings
define('SITE_NAME', 'Real Estate Pro');
define('SITE_URL', 'http://localhost/real1');
define('ADMIN_EMAIL', 'admin@realestate.com');

// Path Settings
define('BASE_PATH', dirname(__DIR__));
define('UPLOADS_PATH', BASE_PATH . '/uploads');
define('PROPERTY_IMAGES_PATH', UPLOADS_PATH . '/properties');
define('PROFILE_IMAGES_PATH', UPLOADS_PATH . '/profiles');

// URL Settings
define('ASSETS_URL', SITE_URL . '/assets');
define('UPLOADS_URL', SITE_URL . '/uploads');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
session_start();

// Timezone
date_default_timezone_set('America/New_York');

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// File Upload Settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/jpg', 'image/gif']);

// Pagination
define('ITEMS_PER_PAGE', 12);

// Include database connection
require_once BASE_PATH . '/config/database.php';
?>
