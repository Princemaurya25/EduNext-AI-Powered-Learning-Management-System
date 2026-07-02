<?php
// Prevent direct access
if (count(get_included_files()) === 1) {
    exit("Direct access not permitted.");
}

// Start Session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting settings
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Application Constants
define('APP_NAME', 'EduNext AI');
define('APP_URL', 'http://localhost:8080'); // Adjusted for local dev server

// Root Directories
define('ROOT_DIR', dirname(__DIR__));
define('UPLOAD_DIR', ROOT_DIR . '/public/uploads');

// Database Constants
define('DB_HOST', '127.0.0.1;port=3307');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'edunext_db');

// Utility Helper Functions

/**
 * Sanitize output (XSS Prevention)
 */
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect utility
 */
function redirect($path) {
    header("Location: " . APP_URL . $path);
    exit;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user role
 */
function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

/**
 * Require specific user role
 */
function requireRole($role) {
    if (!isLoggedIn()) {
        redirect('/login');
    }
    
    $userRole = getUserRole();
    if (is_array($role)) {
        if (!in_array($userRole, $role)) {
            redirect('/error?msg=Access Denied');
        }
    } else {
        if ($userRole !== $role) {
            redirect('/error?msg=Access Denied');
        }
    }
}

/**
 * Return asset path
 */
function asset($path) {
    return APP_URL . '/public/' . ltrim($path, '/');
}

/**
 * Set session flash message
 */
function setFlash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

/**
 * Get session flash message
 */
function getFlash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}
?>
