<?php
/**
 * AB Studio - Get Users API
 * 
 * Retrieves users from the database.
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
$role = isset($_GET['role']) ? $_GET['role'] : null;

try {
    // Build query
    $whereConditions = [];
    $params = [];
    
    if ($role) {
        $whereConditions[] = 'role = ?';
        $params[] = $role;
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM users {$whereClause}";
    $countResult = fetchOne($countSql, $params);
    $total = $countResult['total'] ?? 0;
    
    // Get users
    $sql = "SELECT id, full_name, email, phone, role, created_at, last_login FROM users {$whereClause} ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $users = fetchAll($sql, $params);
    
    // Format users for response
    $formattedUsers = array_map(function($user) {
        return [
            'id' => $user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'role' => $user['role'],
            'created_at' => $user['created_at'],
            'last_login' => $user['last_login']
        ];
    }, $users);
    
    echo json_encode([
        'success' => true,
        'data' => $formattedUsers,
        'total' => intval($total),
        'limit' => $limit,
        'offset' => $offset
    ]);
    
} catch (Exception $e) {
    error_log("Get users error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while fetching users.'
    ]);
}
