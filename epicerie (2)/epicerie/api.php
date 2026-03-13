<?php
// ═══════════════════════════════════════
//  La Liste — API Backend
//  Simple JSON file storage
// ═══════════════════════════════════════

header('Content-Type: application/json');
header('Cache-Control: no-cache');

$DATA_DIR = __DIR__ . '/data';
if (!is_dir($DATA_DIR)) { mkdir($DATA_DIR, 0755, true); }

$key = isset($_GET['key']) ? preg_replace('/[^a-z0-9_]/', '', $_GET['key']) : '';
if (!$key) { http_response_code(400); echo json_encode(['error' => 'Missing key']); exit; }

$file = $DATA_DIR . '/' . $key . '.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!file_exists($file)) {
        echo json_encode(['data' => [], 'version' => '0']);
        exit;
    }
    $version = (string) filemtime($file);
    // If client sends version, check if unchanged
    if (isset($_GET['version']) && $_GET['version'] === $version) {
        http_response_code(304);
        exit;
    }
    $data = json_decode(file_get_contents($file), true);
    echo json_encode(['data' => $data, 'version' => $version]);
}
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input === null && json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON']);
        exit;
    }
    file_put_contents($file, json_encode($input, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
    $version = (string) filemtime($file);
    echo json_encode(['ok' => true, 'version' => $version]);
}
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
