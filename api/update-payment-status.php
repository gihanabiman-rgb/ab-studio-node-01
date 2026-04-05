<?php
/**
 * AB Studio - Update Payment Status API
 * 
 * Updates the status of a payment (approve/reject).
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
$paymentId = $input['payment_id'] ?? null;
$newStatus = $input['status'] ?? null;

if (!$paymentId || !$newStatus) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Payment ID and status are required']);
    exit;
}

// Validate status
$validStatuses = ['pending', 'approved', 'rejected'];
if (!in_array($newStatus, $validStatuses)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid status value']);
    exit;
}

try {
    // Check if payment exists
    $payment = fetchOne("SELECT * FROM payments WHERE payment_id = ?", [$paymentId]);
    
    if (!$payment) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Payment not found']);
        exit;
    }
    
    // Prepare update data
    $updateData = ['status' => $newStatus];
    
    if ($newStatus === 'approved') {
        $updateData['approved_at'] = date('Y-m-d H:i:s');
        $updateData['approved_by'] = getCurrentUserId();
    }
    
    // Update payment status
    $updated = update('payments', $updateData, 'payment_id', $paymentId);
    
    if ($updated !== false) {
        // If approved, update order status too
        if ($newStatus === 'approved') {
            executeQuery("UPDATE orders SET status = 'Designing' WHERE order_id = ?", [$payment['order_id']]);
        }
        
        // Log the status change
        logAdminActivity(getCurrentUserId(), 'PAYMENT_STATUS_UPDATED', "Payment {$paymentId} status changed to {$newStatus}");
        
        echo json_encode([
            'success' => true,
            'message' => 'Payment status updated successfully',
            'payment_id' => $paymentId,
            'status' => $newStatus
        ]);
    } else {
        throw new Exception('Failed to update payment status');
    }
    
} catch (Exception $e) {
    error_log("Update payment status error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while updating the payment status.'
    ]);
}
