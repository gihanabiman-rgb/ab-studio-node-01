<?php
/**
 * AB Studio - Save Order API
 * 
 * Handles saving orders to the database.
 * Returns JSON response.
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

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
    exit;
}

// Validate required fields
$requiredFields = ['fullName', 'email', 'phone', 'designSize'];
foreach ($requiredFields as $field) {
    if (empty($input[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Missing required field: {$field}"]);
        exit;
    }
}

try {
    // Server-controlled tracking ID generation:
    // if a known orderId is provided, return that existing order;
    // otherwise always generate a new unique order ID.
    $requestedOrderId = sanitizeInput($input['orderId'] ?? '');
    if ($requestedOrderId !== '' && isValidOrderId($requestedOrderId)) {
        $existingOrder = fetchOne("SELECT id, order_id FROM orders WHERE order_id = ? LIMIT 1", [$requestedOrderId]);

        if ($existingOrder) {
            echo json_encode([
                'success' => true,
                'message' => 'Order already exists',
                'order_id' => $existingOrder['order_id'],
                'existing' => true,
                'redirect_url' => '/payment.php?order=' . $existingOrder['order_id']
            ]);
            exit;
        }
    }

    $orderId = generateUniqueOrderId();
    
    // Prepare order data
    $orderData = [
        'order_id' => $orderId,
        'customer_name' => sanitizeInput($input['fullName']),
        'email' => sanitizeInput($input['email']),
        'phone' => sanitizeInput($input['phone']),
        'service' => sanitizeInput($input['service'] ?? 'Custom Design'),
        'design_size' => sanitizeInput($input['designSize']),
        'design_details' => sanitizeInput($input['coverDetails'] ?? ''),
        'print_mood' => sanitizeInput($input['printMood'] ?? ''),
        'file_format' => sanitizeInput($input['fileFormat'] ?? 'PNG'),
        'delivery_method' => sanitizeInput($input['deliveryMethod'] ?? 'WhatsApp'),
        'price' => floatval($input['price'] ?? 1000),
        'payment_method' => sanitizeInput($input['paymentMethod'] ?? 'pending'),
        'status' => 'Pending',
        'user_id' => getCurrentUserId()
    ];
    
    // Insert order into database
    $insertId = insert('orders', $orderData);
    
    if ($insertId) {
        // Log the order creation
        if (isLoggedIn()) {
            logAdminActivity(getCurrentUserId(), 'ORDER_CREATED', "Order {$orderId} created");
        }
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Order created successfully',
            'order_id' => $orderId,
            'redirect_url' => '/payment.php?order=' . $orderId
        ]);
    } else {
        throw new Exception('Failed to insert order');
    }
    
} catch (Exception $e) {
    error_log("Save order error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while saving the order. Please try again.'
    ]);
}

/**
 * Sanitize input string
 */
function sanitizeInput($input) {
    if (is_null($input)) return '';
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function isValidOrderId($orderId) {
    return (bool) preg_match('/^AB-\d{8}-[A-Z0-9]{6}$/', $orderId);
}

function generateUniqueOrderId() {
    do {
        $candidate = 'AB-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        $exists = fetchOne("SELECT id FROM orders WHERE order_id = ? LIMIT 1", [$candidate]);
    } while ($exists);

    return $candidate;
}
