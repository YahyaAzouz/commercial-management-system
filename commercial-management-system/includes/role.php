<?php
// Role-based permission logic
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if the current user has the required role or roles.
 * @param string|array $allowed_roles Single role or array of allowed roles
 * @return bool
 */
function has_permission($allowed_roles) {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], (array)$allowed_roles);
}

// Example usage:
// if (!has_permission('admin')) {
//     die('Access denied.');
// }
//
// if (!has_permission(['admin', 'manager'])) {
//     die('Access denied.');
// }

// To set the role in session after login:
// $_SESSION['role'] = $user['role']; 
