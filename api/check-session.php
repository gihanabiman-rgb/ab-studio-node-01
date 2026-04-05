<?php
/**
 * AB Studio - Check Session API
 * 
 * Returns the current session status.
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

// Set headers
header('Content-Type: application/json');

// Return session status
echo json_encode([
    'success' => true,
    'is_logged_in' => isLoggedIn(),
    'is_admin' => isAdmin(),
    'user_id' => getCurrentUserId(),
    'user_name' => $_SESSION['user_name'] ?? null,
    'user_email' => $_SESSION['user_email'] ?? null,
    'user_role' => $_SESSION['user_role'] ?? null
]);
