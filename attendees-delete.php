<?php
require_once __DIR__ . '/init.php';

$connection = db();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $connection->prepare("SELECT qr_code_id FROM attendees WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    flash('Attendee not found.', 'danger');
    header('Location: ' . url('attendees.php'));
    exit;
}

$delete = $connection->prepare("DELETE FROM attendees WHERE id = ?");
$delete->bind_param('i', $id);
$delete->execute();
$delete->close();

$connection->query("UPDATE qr_codes SET status = 'unused' WHERE id = " . (int) $record['qr_code_id']);

flash('Attendee removed.', 'success');
header('Location: ' . url('attendees.php'));
exit;


