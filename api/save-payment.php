<?php
/**
 * AB Studio - Save Payment API
 * 
 * Handles saving payment information to the database.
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
$orderId = $input['order_id'] ?? null;
$amount = $input['amount'] ?? null;
$method = $input['method'] ?? null;

if (!$orderId || !$amount || !$method) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Order ID, amount, and payment method are required']);
    exit;
}

try {
    // Generate payment ID
    $paymentId = 'PAY-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    
    // Check if order exists
    $order = fetchOne("SELECT * FROM orders WHERE order_id = ?", [$orderId]);
    
    if (!$order) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }
    
    // Prepare payment data
    $paymentData = [
        'payment_id' => $paymentId,
        'order_id' => $orderId,
        'amount' => floatval($amount),
        'method' => sanitizeInput($method),
        'status' => 'pending',
        'receipt_url' => $input['receipt_url'] ?? null,
        'notes' => sanitizeInput($input['notes'] ?? '')
    ];
    
    // Insert payment
    $insertId = insert('payments', $paymentData);
    
    if ($insertId) {
        // Update order payment method
        executeQuery("UPDATE orders SET payment_method = ? WHERE order_id = ?", [$method, $orderId]);
        
        // Log the payment
        if (isLoggedIn()) {
            logAdminActivity(getCurrentUserId(), 'PAYMENT_CREATED', "Payment {$paymentId} created for order {$orderId}");
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Payment recorded successfully',
            'payment_id' => $paymentId
        ]);
    } else {
        throw new Exception('Failed to save payment');
    }
    
} catch (Exception $e) {
    error_log("Save payment error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while saving the payment.'
    ]);
}

function sanitizeInput($input) {
    if (is_null($input)) return '';
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
