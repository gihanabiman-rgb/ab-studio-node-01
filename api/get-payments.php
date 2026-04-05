<?php
/**
 * AB Studio - Get Payments API
 * 
 * Retrieves payment records from the database.
 * Admin only endpoint.
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

// Set headers
header('Content-Type: application/json');

// Require admin access
requireAdmin();

// Get query parameters
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$status = isset($_GET['status']) ? $_GET['status'] : null;
$orderId = isset($_GET['order_id']) ? $_GET['order_id'] : null;

try {
    // Build query
    $whereConditions = [];
    $params = [];
    
    if ($status) {
        $whereConditions[] = 'p.status = ?';
        $params[] = $status;
    }
    
    if ($orderId) {
        $whereConditions[] = 'p.order_id = ?';
        $params[] = $orderId;
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM payments p {$whereClause}";
    $countResult = fetchOne($countSql, $params);
    $total = $countResult['total'] ?? 0;
    
    // Get payments with order details
    $sql = "SELECT p.*, o.customer_name, o.email, o.phone, o.service, o.design_size 
            FROM payments p 
            LEFT JOIN orders o ON p.order_id = o.order_id 
            {$whereClause} 
            ORDER BY p.created_at DESC 
            LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $payments = fetchAll($sql, $params);
    
    // Format payments for response
    $formattedPayments = array_map(function($payment) {
        return [
            'id' => $payment['id'],
            'payment_id' => $payment['payment_id'],
            'order_id' => $payment['order_id'],
            'customer_name' => $payment['customer_name'],
            'email' => $payment['email'],
            'phone' => $payment['phone'],
            'service' => $payment['service'],
            'design_size' => $payment['design_size'],
            'amount' => floatval($payment['amount']),
            'method' => $payment['method'],
            'status' => $payment['status'],
            'receipt_url' => $payment['receipt_url'],
            'notes' => $payment['notes'],
            'created_at' => $payment['created_at'],
            'approved_at' => $payment['approved_at']
        ];
    }, $payments);
    
    echo json_encode([
        'success' => true,
        'data' => $formattedPayments,
        'total' => intval($total),
        'limit' => $limit,
        'offset' => $offset
    ]);
    
} catch (Exception $e) {
    error_log("Get payments error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while fetching payments.'
    ]);
}
