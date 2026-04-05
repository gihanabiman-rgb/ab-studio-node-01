<?php
/**
 * AB Studio - Get Orders API
 * 
 * Retrieves orders from the database.
 * - Admin: full listing/filtering
 * - Public: exact order_id tracking lookup
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

// Set headers
header('Content-Type: application/json');

// Get query parameters
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$status = isset($_GET['status']) ? $_GET['status'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : null;
$isAdminRequest = isAdmin();

try {
    // Public tracking mode: allow only exact order-id search
    if (!$isAdminRequest) {
        if (!$search) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $order = fetchOne(
            "SELECT 
                o.order_id,
                o.customer_name,
                o.email,
                o.phone,
                o.service,
                o.design_size,
                o.design_details,
                o.print_mood,
                o.file_format,
                o.delivery_method,
                o.price,
                o.payment_method,
                o.status,
                o.created_at,
                (
                    SELECT p.receipt_url
                    FROM payments p
                    WHERE p.order_id = o.order_id
                      AND p.receipt_url IS NOT NULL
                      AND p.receipt_url <> ''
                    ORDER BY p.created_at DESC
                    LIMIT 1
                ) AS receipt_url
            FROM orders o
            WHERE o.order_id = ?
            LIMIT 1",
            [trim($search)]
        );

        echo json_encode([
            'success' => true,
            'data' => $order ? [$order] : [],
            'total' => $order ? 1 : 0,
            'limit' => 1,
            'offset' => 0
        ]);
        exit;
    }

    // Build query
    $whereConditions = [];
    $params = [];
    
    if ($status) {
        $whereConditions[] = 'o.status = ?';
        $params[] = $status;
    }
    
    if ($search) {
        $whereConditions[] = '(o.order_id LIKE ? OR o.customer_name LIKE ? OR o.email LIKE ?)';
        $searchTerm = '%' . $search . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM orders o {$whereClause}";
    $countResult = fetchOne($countSql, $params);
    $total = $countResult['total'] ?? 0;
    
    // Get orders
    $sql = "SELECT
                o.*,
                (
                    SELECT p.receipt_url
                    FROM payments p
                    WHERE p.order_id = o.order_id
                      AND p.receipt_url IS NOT NULL
                      AND p.receipt_url <> ''
                    ORDER BY p.created_at DESC
                    LIMIT 1
                ) AS receipt_url
            FROM orders o
            {$whereClause}
            ORDER BY o.created_at DESC
            LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $orders = fetchAll($sql, $params);
    
    // Format orders for response
    $formattedOrders = array_map(function($order) {
        return [
            'id' => $order['id'],
            'order_id' => $order['order_id'],
            'customer_name' => $order['customer_name'],
            'email' => $order['email'],
            'phone' => $order['phone'],
            'service' => $order['service'],
            'design_size' => $order['design_size'],
            'design_details' => $order['design_details'],
            'print_mood' => $order['print_mood'],
            'file_format' => $order['file_format'],
            'delivery_method' => $order['delivery_method'],
            'price' => floatval($order['price']),
            'payment_method' => $order['payment_method'],
            'status' => $order['status'],
            'receipt_url' => $order['receipt_url'] ?? null,
            'created_at' => $order['created_at'],
            'updated_at' => $order['updated_at']
        ];
    }, $orders);
    
    echo json_encode([
        'success' => true,
        'data' => $formattedOrders,
        'total' => intval($total),
        'limit' => $limit,
        'offset' => $offset
    ]);
    
} catch (Exception $e) {
    error_log("Get orders error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while fetching orders.'
    ]);
}
