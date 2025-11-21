<?php
$pageTitle = 'Attendee Directory';
require_once __DIR__ . '/partials/header.php';

$connection = db();
$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT a.*, q.code
    FROM attendees a
    JOIN qr_codes q ON q.id = a.qr_code_id
";
$params = [];
$types = '';

if ($search !== '') {
    $sql .= " WHERE a.full_name LIKE ? OR a.course LIKE ? OR q.code LIKE ?";
    $wild = '%' . $search . '%';
    $params = [$wild, $wild, $wild];
    $types = 'sss';
}

$sql .= " ORDER BY a.created_at DESC";

if ($params) {
    $stmt = $connection->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $attendees = $stmt->get_result();
} else {
    $attendees = $connection->query($sql);
}
?>

<div class="glass-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <h4 class="mb-1">Registered Attendees</h4>
            <p class="mb-0 text-muted">Search, update, or clean up the attendee list.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-light" href="<?php echo url('qr-generator.php'); ?>">Generate QR Codes</a>
            <a class="btn btn-primary" href="<?php echo url('reports.php'); ?>">Export to Excel</a>
        </div>
    </div>
    <form class="row g-3 mb-4" method="get">
        <div class="col-12 col-md-6">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Search name, course, QR..." name="q" value="<?php echo e($search); ?>">
                <button class="btn btn-outline-light" type="submit">Search</button>
            </div>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-glass align-middle">
            <thead>
            <tr>
                <th>Name</th>
                <th>Course / Year</th>
                <th>QR Code</th>
                <th>Contact</th>
                <th>Registered</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php if ($attendees && $attendees->num_rows): ?>
                <?php while ($row = $attendees->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-semibold">
                            <?php echo e($row['full_name']); ?><br>
                            <small class="text-muted"><?php echo e($row['student_number'] ?: '—'); ?></small>
                        </td>
                        <td><?php echo e($row['course'] . ' ' . $row['year_level']); ?></td>
                        <td><span class="badge badge-success-soft"><?php echo e($row['code']); ?></span></td>
                        <td>
                            <div><?php echo e($row['email'] ?: '—'); ?></div>
                            <small class="text-muted"><?php echo e($row['contact_number'] ?: ''); ?></small>
                        </td>
                        <td><?php echo e(format_date($row['created_at'])); ?></td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a class="btn btn-sm btn-outline-light" href="<?php echo url('attendees-edit.php?id=' . (int) $row['id']); ?>">Edit</a>
                                <a class="btn btn-sm btn-outline-danger" href="<?php echo url('attendees-delete.php?id=' . (int) $row['id']); ?>" onclick="return confirm('Delete this attendee?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No attendees found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

