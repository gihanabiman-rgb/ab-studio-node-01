<?php
/**
 * AB Studio - Get Portfolio API
 * 
 * Retrieves portfolio items from the database.
 * Can be used by both admin and frontend.
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';

// Set headers
header('Content-Type: application/json');

// Get query parameters
$category = isset($_GET['category']) ? $_GET['category'] : null;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$admin = isset($_GET['admin']) && $_GET['admin'] === '1';

try {
    // Build query
    $whereConditions = [];
    $params = [];
    
    // Only show active items for non-admin requests
    if (!$admin) {
        $whereConditions[] = 'is_active = 1';
    }
    
    if ($category && $category !== 'all') {
        $whereConditions[] = 'category = ?';
        $params[] = $category;
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM portfolio {$whereClause}";
    $countResult = fetchOne($countSql, $params);
    $total = $countResult['total'] ?? 0;
    
    // Get portfolio items
    $sql = "SELECT * FROM portfolio {$whereClause} ORDER BY display_order ASC, created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $items = fetchAll($sql, $params);
    
    // Format items for response
    $formattedItems = array_map(function($item) {
        return [
            'id' => $item['id'],
            'portfolio_id' => $item['portfolio_id'],
            'title' => $item['title'],
            'description' => $item['description'],
            'category' => $item['category'],
            'image_url' => $item['image_url'],
            'thumbnail_url' => $item['thumbnail_url'],
            'is_active' => (bool)$item['is_active'],
            'display_order' => intval($item['display_order']),
            'created_at' => $item['created_at']
        ];
    }, $items);
    
    echo json_encode([
        'success' => true,
        'data' => $formattedItems,
        'total' => intval($total),
        'limit' => $limit,
        'offset' => $offset
    ]);
    
} catch (Exception $e) {
    error_log("Get portfolio error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while fetching portfolio items.'
    ]);
}
