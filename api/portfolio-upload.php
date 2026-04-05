<?php
/**
 * AB Studio - Portfolio Upload API
 * 
 * Handles uploading portfolio images.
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

// Get form data
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$category = $_POST['category'] ?? 'other';
$displayOrder = intval($_POST['display_order'] ?? 0);

// Validation
if (empty($title)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Title is required']);
    exit;
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Image is required']);
    exit;
}

$file = $_FILES['image'];

// Check for upload errors
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Upload failed']);
    exit;
}

// Validate file type
$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/jpg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif'
];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!array_key_exists($mimeType, $allowedTypes)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid file type. Only JPG, PNG, WebP, and GIF files are allowed.'
    ]);
    exit;
}

// Validate file size (max 10MB)
$maxSize = 10 * 1024 * 1024; // 10MB
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'File size exceeds 10MB limit.'
    ]);
    exit;
}

// Validate category
$validCategories = ['logo', 'social', 'print', 'web', 'other'];
if (!in_array($category, $validCategories)) {
    $category = 'other';
}

try {
    // Create upload directory if not exists
    $uploadDir = __DIR__ . '/../uploads/portfolio/' . date('Y/m');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate unique filename
    $extension = $allowedTypes[$mimeType];
    $filename = 'portfolio_' . time() . '_' . uniqid() . '.' . $extension;
    $filepath = $uploadDir . '/' . $filename;
    
    // Process and resize image
    if (!processImage($file['tmp_name'], $filepath, $mimeType, 1200, 800)) {
        // Fallback to simple move
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new Exception('Failed to save image');
        }
    }
    
    // Generate thumbnail
    $thumbFilename = 'thumb_' . $filename;
    $thumbPath = $uploadDir . '/' . $thumbFilename;
    createThumbnail($filepath, $thumbPath, $extension, 400, 300);
    
    // Generate portfolio ID
    $portfolioId = 'PORT-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    
    // Generate URLs
    $imageUrl = '/uploads/portfolio/' . date('Y/m') . '/' . $filename;
    $thumbUrl = '/uploads/portfolio/' . date('Y/m') . '/' . $thumbFilename;
    
    // Save to database
    $portfolioData = [
        'portfolio_id' => $portfolioId,
        'title' => sanitizeInput($title),
        'description' => sanitizeInput($description),
        'category' => $category,
        'image_url' => $imageUrl,
        'thumbnail_url' => $thumbUrl,
        'file_path' => str_replace(__DIR__ . '/../', '', $filepath),
        'display_order' => $displayOrder,
        'is_active' => 1,
        'created_by' => getCurrentUserId()
    ];
    
    $insertId = insert('portfolio', $portfolioData);
    
    if ($insertId) {
        // Log the upload
        logAdminActivity(getCurrentUserId(), 'PORTFOLIO_UPLOADED', "Portfolio item {$portfolioId} uploaded");
        
        echo json_encode([
            'success' => true,
            'message' => 'Portfolio item uploaded successfully',
            'portfolio_id' => $portfolioId,
            'image_url' => $imageUrl,
            'thumbnail_url' => $thumbUrl
        ]);
    } else {
        // Clean up uploaded files
        unlink($filepath);
        if (file_exists($thumbPath)) unlink($thumbPath);
        throw new Exception('Failed to save to database');
    }
    
} catch (Exception $e) {
    error_log("Portfolio upload error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while uploading the portfolio item.'
    ]);
}

function sanitizeInput($input) {
    if (is_null($input)) return '';
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function processImage($sourcePath, $destPath, $mimeType, $maxWidth, $maxHeight) {
    // Get image dimensions
    list($width, $height) = getimagesize($sourcePath);
    
    // Calculate new dimensions
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    $newWidth = intval($width * $ratio);
    $newHeight = intval($height * $ratio);
    
    // Create image from source
    switch ($mimeType) {
        case 'image/jpeg':
        case 'image/jpg':
            $source = imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $source = imagecreatefrompng($sourcePath);
            imagealphablending($source, true);
            imagesavealpha($source, true);
            break;
        case 'image/webp':
            $source = imagecreatefromwebp($sourcePath);
            break;
        case 'image/gif':
            $source = imagecreatefromgif($sourcePath);
            break;
        default:
            return false;
    }
    
    if (!$source) return false;
    
    // Create resized image
    $resized = imagecreatetruecolor($newWidth, $newHeight);
    
    // Preserve transparency for PNG
    if ($mimeType === 'image/png') {
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
        imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    // Resize
    imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    // Save image
    $result = false;
    switch ($mimeType) {
        case 'image/jpeg':
        case 'image/jpg':
            $result = imagejpeg($resized, $destPath, 85);
            break;
        case 'image/png':
            $result = imagepng($resized, $destPath, 6);
            break;
        case 'image/webp':
            $result = imagewebp($resized, $destPath, 85);
            break;
        case 'image/gif':
            $result = imagegif($resized, $destPath);
            break;
    }
    
    // Clean up
    imagedestroy($source);
    imagedestroy($resized);
    
    return $result;
}

function createThumbnail($sourcePath, $destPath, $extension, $width, $height) {
    $mimeType = 'image/' . $extension;
    return processImage($sourcePath, $destPath, $mimeType, $width, $height);
}
