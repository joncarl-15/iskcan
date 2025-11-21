<?php
require_once __DIR__ . '/init.php';

$from = $_GET['from'] ?? '2000-01-01';
$to = $_GET['to'] ?? date('Y-m-d');

$connection = db();
$stmt = $connection->prepare("
    SELECT a.full_name, a.student_number, a.course, a.year_level, a.email, a.contact_number,
           a.remarks, q.code, a.created_at
    FROM attendees a
    JOIN qr_codes q ON q.id = a.qr_code_id
    WHERE DATE(a.created_at) BETWEEN ? AND ?
    ORDER BY a.created_at DESC
");
$stmt->bind_param('ss', $from, $to);
$stmt->execute();
$result = $stmt->get_result();

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="attendance-report-' . $from . '-to-' . $to . '.xls"');

echo "Full Name\tStudent #\tCourse\tYear Level\tEmail\tContact\tQR Code\tRegistered At\tRemarks\n";
while ($row = $result->fetch_assoc()) {
    echo sprintf(
        "%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\n",
        $row['full_name'],
        $row['student_number'],
        $row['course'],
        $row['year_level'],
        $row['email'],
        $row['contact_number'],
        $row['code'],
        $row['created_at'],
        preg_replace("/\s+/", ' ', $row['remarks'] ?? '')
    );
}

exit;


