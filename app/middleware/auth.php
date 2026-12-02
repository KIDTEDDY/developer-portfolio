
<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/functions.php';

// Protect admin pages
function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect(APP_URL . '/admin/login.php');
    }
}

// Prevent logged-in administrators from visiting login page
function guestOnly(): void
{
    if (isLoggedIn()) {
        redirect(APP_URL . '/admin/dashboard.php');
    }
}
