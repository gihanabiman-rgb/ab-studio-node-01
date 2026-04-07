<?php
/**
 * AB Studio - Get Stats API
 * 
 * Returns dashboard statistics.
 * Admin only endpoint.
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

// Set headers
header('Content-Type: application/json');

// Require admin access
requireAdmin();

try {
    // Get total orders
    $ordersResult = fetchOne("SELECT COUNT(*) as total FROM orders");
    $totalOrders = $ordersResult['total'] ?? 0;
    
    // Get total revenue from completed orders only
    $revenueResult = fetchOne("SELECT SUM(price) as total FROM orders WHERE status = 'Completed'");
    $totalRevenue = floatval($revenueResult['total'] ?? 0);
    
    // Get pending payments
    $pendingResult = fetchOne("SELECT COUNT(*) as total FROM payments WHERE status = 'pending'");
    $pendingPayments = $pendingResult['total'] ?? 0;
    
    // Get total users
    $usersResult = fetchOne("SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
    $totalUsers = $usersResult['total'] ?? 0;
    
    echo json_encode([
        'success' => true,
        'data' => [
            'total_orders' => intval($totalOrders),
            'total_revenue' => $totalRevenue,
            'pending_payments' => intval($pendingPayments),
            'total_users' => intval($totalUsers)
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Get stats error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while fetching statistics.'
    ]);
}
