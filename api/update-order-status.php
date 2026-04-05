<?php
/**
 * AB Studio - Update Order Status API
 * 
 * Updates the status of an order.
 * Admin only endpoint.
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

// Set headers
header('Content-Type: application/json');

// Require admin access
requireAdmin();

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
$newStatus = $input['status'] ?? null;

if (!$orderId || !$newStatus) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Order ID and status are required']);
    exit;
}

// Validate status
$validStatuses = ['Pending', 'Designing', 'Review', 'Completed', 'Delivered', 'Cancelled'];
if (!in_array($newStatus, $validStatuses)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid status value']);
    exit;
}

try {
    // Check if order exists
    $order = fetchOne("SELECT * FROM orders WHERE order_id = ?", [$orderId]);
    
    if (!$order) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }
    
    // Update order status
    $updated = update('orders', ['status' => $newStatus], 'order_id', $orderId);
    
    if ($updated !== false) {
        // Log the status change
        logAdminActivity(getCurrentUserId(), 'ORDER_STATUS_UPDATED', "Order {$orderId} status changed to {$newStatus}");
        
        echo json_encode([
            'success' => true,
            'message' => 'Order status updated successfully',
            'order_id' => $orderId,
            'status' => $newStatus
        ]);
    } else {
        throw new Exception('Failed to update order status');
    }
    
} catch (Exception $e) {
    error_log("Update order status error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while updating the order status.'
    ]);
}
