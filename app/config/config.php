<?php

// Application configuration

define('APP_NAME', 'DevPortfolio');

define('APP_URL', rtrim(getenv('APP_URL') ?: 'http://localhost', '/'));
define('ROOT_PATH', dirname(__DIR__, 2));

define('PUBLIC_PATH', ROOT_PATH . '/public');

define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// Set timezone
date_default_timezone_set('Africa/Addis_Ababa');

// Start session if one is not already active
// Diagnose output sent before session_start()
if (headers_sent($file, $line)) {
    error_log("OUTPUT STARTED BEFORE SESSION: {$file}:{$line}");
}

// Start session if one is not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
