<?php
/**
 * Session Management
 * Handles session initialization and security
 * Requires config/config.php to be included first
 */

// Ensure config.php is loaded (for env() function and SESSION_NAME constant)
if (!function_exists('env')) {
    require_once __DIR__ . '/../config/config.php';
}

// Start session with secure settings (only if not already started)
if (session_status() === PHP_SESSION_NONE) {
    $sessionName = defined('SESSION_NAME') ? SESSION_NAME : 'blog_session';
    session_name($sessionName);
    
    // Secure session configuration
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
    
    session_start();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Get current username
 */
function getCurrentUsername() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : null;
}

/**
 * Get current user's full name
 */
function getCurrentUserFullName() {
    if (isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
        $name = $_SESSION['first_name'];
        if (!empty($_SESSION['middle_name'])) {
            $name .= ' ' . $_SESSION['middle_name'];
        }
        $name .= ' ' . $_SESSION['last_name'];
        return trim($name);
    }
    return isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require user to be logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /blog_site/index.php?action=login');
        exit();
    }
}

