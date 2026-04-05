<?php
/**
 * AB Studio - Delete Portfolio API
 * 
 * Deletes a portfolio item from the database and filesystem.
 * Admin only endpoint.
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

// Set headers
header('Content-Type: application/json');

// Require admin access
requireAdmin();

// Only accept POST or DELETE requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get input
$input = json_decode(file_get_contents('php://input'), true);
$portfolioId = $input['portfolio_id'] ?? $_POST['portfolio_id'] ?? null;

if (!$portfolioId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Portfolio ID is required']);
    exit;
}

try {
    // Get portfolio item
    $item = fetchOne("SELECT * FROM portfolio WHERE portfolio_id = ?", [$portfolioId]);
    
    if (!$item) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Portfolio item not found']);
        exit;
    }
    
    // Delete files
    $basePath = __DIR__ . '/../';
    
    if ($item['file_path'] && file_exists($basePath . $item['file_path'])) {
        unlink($basePath . $item['file_path']);
    }
    
    if ($item['thumbnail_url']) {
        $thumbPath = str_replace('/uploads/', 'uploads/', $item['thumbnail_url']);
        if (file_exists($basePath . $thumbPath)) {
            unlink($basePath . $thumbPath);
        }
    }
    
    // Delete from database
    $deleted = delete('portfolio', 'portfolio_id', $portfolioId);
    
    if ($deleted) {
        // Log the deletion
        logAdminActivity(getCurrentUserId(), 'PORTFOLIO_DELETED', "Portfolio item {$portfolioId} deleted");
        
        echo json_encode([
            'success' => true,
            'message' => 'Portfolio item deleted successfully',
            'portfolio_id' => $portfolioId
        ]);
    } else {
        throw new Exception('Failed to delete portfolio item');
    }
    
} catch (Exception $e) {
    error_log("Delete portfolio error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while deleting the portfolio item.'
    ]);
}
