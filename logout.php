<?php
/**
 * AB Studio - Logout Handler
 * 
 * Handles user logout and session destruction.
 */

define('AB_STUDIO', true);

require_once 'includes/auth.php';

// Logout user
logoutUser();

// Redirect to home page
header('Location: index.php');
exit;


