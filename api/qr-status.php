<?php

require_once __DIR__ . '/../init.php';

header('Content-Type: application/json');

$code = $_GET['code'] ?? '';

if (!$code) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing QR code.',
    ]);
    exit;
}

$connection = db();

$stmt = $connection->prepare("
    SELECT q.id, q.code, q.status, q.label, q.created_at,
           a.full_name, a.course, a.year_level, a.email, a.contact_number,
           a.remarks, a.created_at AS registered_at
    FROM qr_codes q
    LEFT JOIN attendees a ON a.qr_code_id = q.id
    WHERE q.code = ?
    LIMIT 1
");
$stmt->bind_param('s', $code);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    echo json_encode([
        'success' => false,
        'message' => 'QR code not found.',
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'qr' => [
        'code' => $record['code'],
        'status' => $record['status'],
        'label' => $record['label'],
        'created_at' => $record['created_at'],
    ],
    'attendee' => $record['full_name'] ? [
        'full_name' => $record['full_name'],
        'course' => $record['course'],
        'year_level' => $record['year_level'],
        'email' => $record['email'],
        'contact_number' => $record['contact_number'],
        'remarks' => $record['remarks'],
        'registered_at' => $record['registered_at'],
    ] : null,
]);

exit;


