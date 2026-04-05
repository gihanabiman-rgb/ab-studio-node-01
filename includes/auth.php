<?php
/**
 * AB Studio - Authentication Helper
 * 
 * This file contains authentication and session management functions.
 */

// Prevent direct access
if (!defined('AB_STUDIO')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

// Ensure DB helper functions are available when auth functions
// (e.g. loginUser, registerUser, logAdminActivity) are used.
if (!function_exists('insert') || !function_exists('fetchOne') || !function_exists('executeQuery')) {
    require_once __DIR__ . '/db-config.php';
}

// Session security settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.cookie_samesite', 'Lax');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * 
 * @return bool
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * 
 * @return bool
 */
function isAdmin(): bool {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Resolve application base path for redirects (works in subfolders too)
 */
function appBasePath(): string {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    if (preg_match('#/(api|includes)$#', $scriptDir)) {
        $scriptDir = dirname($scriptDir);
    }
    $scriptDir = rtrim($scriptDir, '/');
    return $scriptDir === '' ? '/' : $scriptDir;
}

function appUrl(string $path = ''): string {
    $base = appBasePath();
    $path = ltrim($path, '/');
    return $path === '' ? $base : $base . '/' . $path;
}

/**
 * Get current user ID
 * 
 * @return int|null
 */
function getCurrentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user data
 * 
 * @return array|null
 */
function getCurrentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }
    
    try {
        $user = fetchOne("SELECT id, full_name, email, phone, role, created_at FROM users WHERE id = ?", [$_SESSION['user_id']]);
        return $user;
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Require authentication - redirect to login if not logged in
 * 
 * @param string $redirectUrl URL to redirect after login
 * @return void
 */
function requireAuth(string $redirectUrl = ''): void {
    if (!isLoggedIn()) {
        $redirect = $redirectUrl ? '?redirect=' . urlencode($redirectUrl) : '';
        header('Location: ' . appUrl('login.php') . $redirect);
        exit;
    }
}

/**
 * Require admin role - redirect to home if not admin
 * 
 * @return void
 */
function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: ' . appUrl('index.php'));
        exit;
    }
}

/**
 * Login user and create session
 * 
 * @param string $email User email
 * @param string $password User password
 * @return array ['success' => bool, 'message' => string, 'user' => array|null]
 */
function loginUser(string $email, string $password): array {
    try {
        // Get user by email
        $user = fetchOne("SELECT * FROM users WHERE email = ? AND is_active = 1", [$email]);
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.',
                'user' => null
            ];
        }
        
        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            return [
                'success' => false,
                'message' => 'Invalid email or password.',
                'user' => null
            ];
        }
        
        // Create session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['login_time'] = time();
        
        // Update last login
        executeQuery("UPDATE users SET last_login = NOW() WHERE id = ?", [$user['id']]);
        
        // Log admin activity
        if ($user['role'] === 'admin') {
            logAdminActivity($user['id'], 'LOGIN', 'Admin logged in successfully');
        }
        
        return [
            'success' => true,
            'message' => 'Login successful.',
            'user' => [
                'id' => $user['id'],
                'name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ];
        
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'An error occurred during login. Please try again.',
            'user' => null
        ];
    }
}

/**
 * Register a new user
 * 
 * @param string $fullName User full name
 * @param string $email User email
 * @param string $password User password
 * @param string $phone User phone (optional)
 * @param string $role User role (default: customer)
 * @return array ['success' => bool, 'message' => string, 'user_id' => int|null]
 */
function registerUser(string $fullName, string $email, string $password, string $phone = '', string $role = 'customer'): array {
    try {
        // Check if email already exists
        $existing = fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
        if ($existing) {
            return [
                'success' => false,
                'message' => 'Email address is already registered.',
                'user_id' => null
            ];
        }
        
        // Validate password strength
        if (strlen($password) < 6) {
            return [
                'success' => false,
                'message' => 'Password must be at least 6 characters long.',
                'user_id' => null
            ];
        }
        
        // Hash password
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        // Insert user
        $userId = insert('users', [
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => $passwordHash,
            'phone' => $phone,
            'role' => $role,
            'is_active' => 1
        ]);
        
        return [
            'success' => true,
            'message' => 'Registration successful! You can now log in.',
            'user_id' => $userId
        ];
        
    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'An error occurred during registration. Please try again.',
            'user_id' => null
        ];
    }
}

/**
 * Logout user and destroy session
 * 
 * @return void
 */
function logoutUser(): void {
    // Log admin logout
    if (isAdmin() && isset($_SESSION['user_id'])) {
        logAdminActivity($_SESSION['user_id'], 'LOGOUT', 'Admin logged out');
    }
    
    // Clear session data
    $_SESSION = [];
    
    // Destroy session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
    }
    
    // Destroy session
    session_destroy();
}

/**
 * Log admin activity
 * 
 * @param int $userId Admin user ID
 * @param string $action Action performed
 * @param string $details Additional details
 * @return void
 */
function logAdminActivity(int $userId, string $action, string $details = ''): void {
    try {
        insert('admin_logs', [
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    } catch (Exception $e) {
        error_log("Failed to log admin activity: " . $e->getMessage());
    }
}

/**
 * Generate CSRF token
 * 
 * @return string
 */
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * 
 * @param string $token Token to verify
 * @return bool
 */
function verifyCsrfToken(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Send JSON response
 * 
 * @param array $data Response data
 * @param int $statusCode HTTP status code
 * @return void
 */
function jsonResponse(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
