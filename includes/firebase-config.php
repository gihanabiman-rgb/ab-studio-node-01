<?php
/**
 * Firebase Configuration
 * 
 * This file contains Firebase configuration and helper functions.
 * It outputs Firebase SDK scripts and initialization code.
 */

// Prevent direct access to this file
if (!defined('AB_STUDIO')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

/**
 * Output Firebase SDK scripts
 * 
 * @param bool $defer Whether to defer script loading
 * @return void
 */
function outputFirebaseScripts($defer = true) {
    $deferAttr = $defer ? ' defer' : '';
    ?>
    <!-- Firebase App (the core Firebase SDK) -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"<?php echo $deferAttr; ?>></script>
    
    <!-- Firebase Authentication -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"<?php echo $deferAttr; ?>></script>
    
    <!-- Firebase Firestore -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"<?php echo $deferAttr; ?>></script>
    
    <!-- Firebase Storage -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-storage-compat.js"<?php echo $deferAttr; ?>></script>
    
    <!-- Firebase Analytics (optional) -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-analytics-compat.js"<?php echo $deferAttr; ?>></script>
    <?php
}

/**
 * Output Firebase initialization code
 * 
 * @return void
 */
function outputFirebaseInit() {
    ?>
    <script>
        // Firebase Configuration
        const firebaseConfig = {
            apiKey: "AIzaSyDzX0h3qZ3v8xR9yK2mN4pQ5sT7uV9wX0y",
            authDomain: "ab-studio-2024.firebaseapp.com",
            projectId: "ab-studio-2024",
            storageBucket: "ab-studio-2024.appspot.com",
            messagingSenderId: "123456789012",
            appId: "1:123456789012:web:abcdef1234567890abcdef",
            measurementId: "G-XXXXXXXXXX"
        };
    </script>
    <?php
}

/**
 * Check if user is logged in
 * 
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * 
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Get current user ID
 * 
 * @return string|null
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Require authentication
 * Redirects to login page if not authenticated
 * 
 * @return void
 */
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Require admin role
 * Redirects to home page if not admin
 * 
 * @return void
 */
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /');
        exit;
    }
}
