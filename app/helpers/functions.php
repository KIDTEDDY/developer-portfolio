
<?php

// Escape output to prevent HTML injection (XSS)
function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Redirect users to another page
function redirect(string $url): never
{
    header("Location: " . $url);
    exit;
}

// Check whether an administrator is logged in
function isLoggedIn(): bool
{
    return isset($_SESSION['admin_id']);
}

// Display a formatted date
function formatDate(?string $date): string
{
    if (empty($date)) {
        return '';
    }

    return date('M d, Y', strtotime($date));
}

// Generate a CSRF token
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Verify a CSRF token
function verifyCsrfToken(?string $token): bool
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}
