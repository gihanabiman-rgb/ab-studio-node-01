<?php
/**
 * AB Studio - Customer Register API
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
if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
    exit;
}

$fullName = trim($input['full_name'] ?? '');
$phone = trim($input['phone'] ?? '');
$email = filter_var($input['email'] ?? '', FILTER_SANITIZE_EMAIL);
$password = $input['password'] ?? '';

if (!$fullName || !$email || !$password) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name, email, and password are required']);
    exit;
}

$result = registerUser($fullName, $email, $password, $phone, 'customer');

if (!$result['success']) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $result['message']]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Registration successful. Please login.',
    'redirect' => 'login.php'
]);

