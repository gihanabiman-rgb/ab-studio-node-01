<?php
define('AB_STUDIO', true);

header('Content-Type: application/json');

$settingsFile = __DIR__ . '/../data/service-settings.json';

if (!file_exists($settingsFile)) {
    echo json_encode(['success' => true, 'data' => []]);
    exit;
}

$raw = file_get_contents($settingsFile);
$decoded = json_decode($raw, true);

if (!is_array($decoded)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Invalid service settings format.']);
    exit;
}

echo json_encode([
    'success' => true,
    'data' => $decoded
]);
