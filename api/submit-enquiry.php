<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Invalid request']);
    exit;
}

$name = trim((string)($input['customer_name'] ?? ''));
$location = trim((string)($input['location'] ?? ''));
$type = trim((string)($input['enquiry_type'] ?? 'Enquiry'));
$representative = trim((string)($input['representative'] ?? ''));
$message = trim((string)($input['message'] ?? ''));

if ($name === '' || $location === '' || $representative === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please complete the required fields']);
    exit;
}

$allowed = ['Busi', 'Kekaone', 'William'];
if (!in_array($representative, $allowed, true)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Invalid representative']);
    exit;
}

$record = [
    'submitted_at' => date(DATE_ATOM),
    'customer_name' => mb_substr($name, 0, 100),
    'location' => mb_substr($location, 0, 120),
    'enquiry_type' => mb_substr($type, 0, 80),
    'representative' => $representative,
    'assigned_to' => $representative,
    'status' => 'New',
    'message' => mb_substr($message, 0, 1000),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
];

$logFile = dirname(__DIR__) . '/data/enquiries.json';
$records = [];
if (is_file($logFile)) {
    $existing = json_decode((string)file_get_contents($logFile), true);
    if (is_array($existing)) $records = $existing;
}
$records[] = $record;

if (file_put_contents($logFile, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Could not save enquiry']);
    exit;
}

echo json_encode(['ok' => true]);
