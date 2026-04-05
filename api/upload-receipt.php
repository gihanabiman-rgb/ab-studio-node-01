<?php
/**
 * AB Studio - Upload Receipt API
 *
 * Handles payment receipt uploads (JPG, PNG, WebP, PDF).
 */

define('AB_STUDIO', true);

require_once __DIR__ . '/../db-config.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$orderId = $_POST['order_id'] ?? null;
if (!$orderId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Order ID is required']);
    exit;
}

if (!isset($_FILES['receipt']) || $_FILES['receipt']['error'] === UPLOAD_ERR_NO_FILE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Receipt file is required']);
    exit;
}

$file = $_FILES['receipt'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Upload failed']);
    exit;
}

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'application/pdf' => 'pdf',
];

$maxSize = 5 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'File size exceeds 5MB limit']);
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!isset($allowedTypes[$mimeType])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid file type']);
    exit;
}

try {
    $order = fetchOne("SELECT order_id FROM orders WHERE order_id = ? LIMIT 1", [trim($orderId)]);
    if (!$order) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }

    $uploadDir = __DIR__ . '/../uploads/receipts/' . date('Y/m');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = $allowedTypes[$mimeType];
    $storedFilename = 'receipt_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $fullPath = $uploadDir . '/' . $storedFilename;

    if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
        throw new Exception('Failed to move uploaded file');
    }

    $receiptUrl = '/uploads/receipts/' . date('Y/m') . '/' . $storedFilename;
    $receiptId = 'REC-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

    insert('receipts', [
        'receipt_id' => $receiptId,
        'order_id' => trim($orderId),
        'payment_id' => null,
        'original_filename' => $file['name'],
        'stored_filename' => $storedFilename,
        'file_path' => str_replace(__DIR__ . '/../', '', $fullPath),
        'file_size' => intval($file['size']),
        'file_type' => $mimeType,
        'uploaded_by' => getCurrentUserId()
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Receipt uploaded successfully',
        'receipt_url' => $receiptUrl
    ]);
} catch (Exception $e) {
    error_log("Upload receipt error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'An error occurred while uploading receipt']);
}

