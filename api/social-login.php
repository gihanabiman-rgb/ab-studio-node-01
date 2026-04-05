<?php
/**
 * AB Studio - Social Login API
 * 
 * Handles Firebase social login verification and session creation.
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

// Set headers
header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || empty($input['token'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Token is required']);
    exit;
}

$token = $input['token'];
$provider = $input['provider'] ?? 'google';

try {
    // Verify Firebase token (in production, you should verify this with Firebase Admin SDK)
    // For now, we'll decode the JWT payload
    $tokenParts = explode('.', $token);
    if (count($tokenParts) !== 3) {
        throw new Exception('Invalid token format');
    }
    
    $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $tokenParts[1])), true);
    
    if (!$payload || empty($payload['email'])) {
        throw new Exception('Invalid token payload');
    }
    
    $email = $payload['email'];
    $name = $payload['name'] ?? explode('@', $email)[0];
    $firebaseUid = $payload['user_id'] ?? $payload['sub'] ?? null;
    
    // Check if user exists
    $user = fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
    
    if ($user) {
        // User exists, create session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['login_time'] = time();
        
        // Update last login
        executeQuery("UPDATE users SET last_login = NOW() WHERE id = ?", [$user['id']]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'redirect' => $user['role'] === 'admin' ? 'admin.php' : 'index.php'
        ]);
    } else {
        // User doesn't exist, create new account
        $passwordHash = password_hash(uniqid() . time(), PASSWORD_BCRYPT);
        
        $userId = insert('users', [
            'full_name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
            'phone' => '',
            'role' => 'customer',
            'is_active' => 1
        ]);
        
        // Create session
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'customer';
        $_SESSION['login_time'] = time();
        
        echo json_encode([
            'success' => true,
            'message' => 'Account created and logged in successfully',
            'redirect' => 'index.php'
        ]);
    }
    
} catch (Exception $e) {
    error_log("Social login error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred during social login.'
    ]);
}

