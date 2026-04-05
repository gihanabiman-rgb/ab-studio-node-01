<?php
/**
 * AB Studio - Social Register API
 *
 * Handles Firebase social registration and creates local account.
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || empty($input['token'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Token is required']);
    exit;
}

try {
    $tokenParts = explode('.', $input['token']);
    if (count($tokenParts) !== 3) {
        throw new Exception('Invalid token format');
    }

    $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $tokenParts[1])), true);
    if (!$payload || empty($payload['email'])) {
        throw new Exception('Invalid token payload');
    }

    $email = filter_var($payload['email'], FILTER_SANITIZE_EMAIL);
    $name = trim($payload['name'] ?? explode('@', $email)[0]);

    $existing = fetchOne("SELECT id FROM users WHERE email = ? LIMIT 1", [$email]);
    if ($existing) {
        echo json_encode([
            'success' => false,
            'message' => 'An account with this email already exists. Please login instead.'
        ]);
        exit;
    }

    $userId = insert('users', [
        'full_name' => $name,
        'email' => $email,
        'password_hash' => password_hash(uniqid((string) time(), true), PASSWORD_BCRYPT),
        'phone' => '',
        'role' => 'customer',
        'is_active' => 1
    ]);

    $_SESSION['user_id'] = intval($userId);
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role'] = 'customer';
    $_SESSION['login_time'] = time();

    echo json_encode([
        'success' => true,
        'message' => 'Registration successful',
        'redirect' => 'index.php'
    ]);
} catch (Exception $e) {
    error_log("Social register error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'An error occurred during social registration']);
}


