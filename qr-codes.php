<?php
$pageTitle = 'QR Code Inventory';
require_once __DIR__ . '/partials/header.php';

$connection = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];

    $inUse = $connection->prepare("SELECT id FROM attendees WHERE qr_code_id = ?");
    $inUse->bind_param('i', $deleteId);
    $inUse->execute();
    $hasAttendee = $inUse->get_result()->num_rows > 0;
    $inUse->close();

    if ($hasAttendee) {
        flash('Cannot delete a QR that already has attendee data.', 'danger');
    } else {
        $deleteStmt = $connection->prepare("DELETE FROM qr_codes WHERE id = ?");
        $deleteStmt->bind_param('i', $deleteId);
        $deleteStmt->execute();
        $deleteStmt->close();
        flash('QR code removed from inventory.', 'success');
    }

    header('Location: ' . url('qr-codes.php'));
    exit;
}

// Handle delete all unused QR codes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all_unused'])) {
    // Get IDs of unused QR codes that don't have attendees
    $unusedQrIds = $connection->query("
        SELECT q.id 
        FROM qr_codes q
        LEFT JOIN attendees a ON a.qr_code_id = q.id
        WHERE q.status = 'unused' AND a.id IS NULL
    ");
    
    $idsToDelete = [];
    while ($row = $unusedQrIds->fetch_assoc()) {
        $idsToDelete[] = (int) $row['id'];
    }
    
    $count = count($idsToDelete);
    
    if ($count > 0) {
        // Delete all unused QR codes that don't have attendees
        $placeholders = str_repeat('?,', count($idsToDelete) - 1) . '?';
        $deleteStmt = $connection->prepare("DELETE FROM qr_codes WHERE id IN ($placeholders)");
        $deleteStmt->bind_param(str_repeat('i', count($idsToDelete)), ...$idsToDelete);
        $deleteStmt->execute();
        $deleted = $deleteStmt->affected_rows;
        $deleteStmt->close();
        
        if ($deleted > 0) {
            flash("Successfully deleted {$deleted} unused QR code(s).", 'success');
        } else {
            flash('Failed to delete QR codes.', 'danger');
        }
    } else {
        flash('No unused QR codes to delete.', 'info');
    }
    
    header('Location: ' . url('qr-codes.php'));
    exit;
}

$status = $_GET['status'] ?? '';

$sql = "
    SELECT q.*, a.full_name, a.course
    FROM qr_codes q
    LEFT JOIN attendees a ON a.qr_code_id = q.id
";
$where = [];
$params = [];

if ($status && in_array($status, ['unused', 'registered', 'archived'], true)) {
    $where[] = "q.status = ?";
    $params[] = $status;
}

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY q.created_at DESC';

if ($params) {
    $stmt = $connection->prepare($sql);
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    $stmt->execute();
    $qrCodes = $stmt->get_result();
} else {
    $qrCodes = $connection->query($sql);
}
?>

<div class="glass-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="mb-1">QR Code Inventory</h4>
            <p class="mb-0 text-muted">Track every generated QR and its assignment.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-outline-light" href="<?php echo url('qr-generator.php'); ?>">Generate QR</a>
            <a class="btn btn-primary" href="<?php echo url('qr-pdf-all.php'); ?>">Download All as PDF</a>
            <a class="btn btn-outline-light" href="<?php echo url('reports.php'); ?>">Download report</a>
            <?php
            // Count unused QR codes that don't have attendees
            $unusedCount = $connection->query("
                SELECT COUNT(*) as total 
                FROM qr_codes q
                LEFT JOIN attendees a ON a.qr_code_id = q.id
                WHERE q.status = 'unused' AND a.id IS NULL
            ");
            $unusedTotal = $unusedCount->fetch_assoc()['total'] ?? 0;
            if ($unusedTotal > 0):
            ?>
            <form method="post" onsubmit="return confirm('Are you sure you want to delete ALL <?php echo $unusedTotal; ?> unused QR code(s)? This action cannot be undone!');" class="d-inline">
                <input type="hidden" name="delete_all_unused" value="1">
                <button type="submit" class="btn btn-outline-danger">Delete All Unused</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    <form method="get" class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="unused" <?php echo $status === 'unused' ? 'selected' : ''; ?>>Unused</option>
                <option value="registered" <?php echo $status === 'registered' ? 'selected' : ''; ?>>Registered</option>
                <option value="archived" <?php echo $status === 'archived' ? 'selected' : ''; ?>>Archived</option>
            </select>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-glass align-middle">
            <thead>
            <tr>
                <th>Code</th>
                <th>Batch</th>
                <th>Status</th>
                <th>Assigned To</th>
                <th>Generated</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php if ($qrCodes && $qrCodes->num_rows): ?>
                <?php while ($row = $qrCodes->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-semibold"><?php echo e($row['code']); ?></td>
                        <td><?php echo e($row['label'] ?: '—'); ?></td>
                        <td>
                            <span class="badge badge-soft <?php echo $row['status'] === 'registered' ? 'badge-success-soft' : 'badge-warning-soft'; ?>">
                                <?php echo e(ucfirst($row['status'])); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['full_name']): ?>
                                <div class="fw-semibold"><?php echo e($row['full_name']); ?></div>
                                <small class="text-muted"><?php echo e($row['course']); ?></small>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e(format_date($row['created_at'])); ?></td>
                        <td class="text-end">
                            <?php
                            $registrationUrl = url('register.php?code=' . urlencode($row['code']));
                            $downloadUrl = url('qr-download.php?code=' . urlencode($row['code']));
                            ?>
                            <div class="btn-group flex-wrap">
                                <a class="btn btn-sm btn-outline-light" href="<?php echo $registrationUrl; ?>" target="_blank">Open form</a>
                                <a class="btn btn-sm btn-outline-light" href="<?php echo $downloadUrl; ?>">Download QR</a>
                                <?php if ($row['status'] !== 'registered'): ?>
                                    <form method="post" onsubmit="return confirm('Delete this QR code?');">
                                        <input type="hidden" name="delete_id" value="<?php echo (int) $row['id']; ?>">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No QR codes yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

