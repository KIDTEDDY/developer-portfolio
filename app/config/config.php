
<?php

// Buffer output to prevent accidental output from interfering with headers.
if (!ob_get_level()) {
    ob_start();
}

// Application configuration
define('APP_NAME', 'DevPortfolio');

define('APP_URL', rtrim(getenv('APP_URL') ?: 'http://localhost', '/'));

define('ROOT_PATH', dirname(__DIR__, 2));

define('PUBLIC_PATH', ROOT_PATH . '/public');

define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// Set timezone
date_default_timezone_set('Africa/Addis_Ababa');


// Diagnose output before session startup
if (session_status() === PHP_SESSION_NONE) {
    if (headers_sent($file, $line)) {
        error_log("SESSION DEBUG: Output started in {$file} at line {$line}");
    } else {
        session_start();
    }
}
