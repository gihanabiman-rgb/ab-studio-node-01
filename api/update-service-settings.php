<?php
define('AB_STUDIO', true);

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input) || !isset($input['services']) || !is_array($input['services'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid payload']);
    exit;
}

$cleaned = [];
foreach ($input['services'] as $service) {
    $name = trim((string)($service['name'] ?? ''));
    if ($name === '') {
        continue;
    }

    $cleaned[] = [
        'name' => $name,
        'base_price' => max(0, floatval($service['base_price'] ?? 0)),
        'image_url' => trim((string)($service['image_url'] ?? '')),
        'updated_at' => date('c')
    ];
}

$settingsFile = __DIR__ . '/../data/service-settings.json';
$saved = file_put_contents($settingsFile, json_encode($cleaned, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

if ($saved === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save service settings']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Service settings updated', 'data' => $cleaned]);
