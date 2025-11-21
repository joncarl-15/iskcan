<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/partials/header.php';

$connection = db();

$totalQr = $connection->query("SELECT COUNT(*) as total FROM qr_codes")->fetch_assoc()['total'] ?? 0;
$registered = $connection->query("SELECT COUNT(*) as total FROM attendees")->fetch_assoc()['total'] ?? 0;
$available = $totalQr - $registered;

$recentAttendees = $connection->query("
    SELECT a.*, q.code
    FROM attendees a
    JOIN qr_codes q ON q.id = a.qr_code_id
    ORDER BY a.created_at DESC
    LIMIT 6
");
?>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="glass-card p-4 stat-card h-100">
            <p class="text-uppercase text-muted small mb-1">Total QR Codes</p>
            <h3><?php echo number_format($totalQr); ?></h3>
            <p class="text-muted mb-0">Active pool of generated entry passes</p>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="glass-card p-4 stat-card h-100">
            <p class="text-uppercase text-muted small mb-1">Registered Attendees</p>
            <h3><?php echo number_format($registered); ?></h3>
            <p class="text-muted mb-0">Successfully checked-in participants</p>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="glass-card p-4 stat-card h-100">
            <p class="text-uppercase text-muted small mb-1">Available Slots</p>
            <h3><?php echo number_format(max($available, 0)); ?></h3>
            <p class="text-muted mb-0">Remaining QR codes ready to assign</p>
        </div>
    </div>
</div>

<section class="mt-5">
    <div class="glass-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="mb-1">Quick Actions</h4>
                <p class="mb-0 text-muted">Generate codes, enroll students, and export reports seamlessly.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="<?php echo url('qr-generator.php'); ?>">Generate QR Codes</a>
                <a class="btn btn-outline-light" href="<?php echo url('attendees.php'); ?>">Manage Attendees</a>
                <a class="btn btn-outline-light" href="<?php echo url('reports.php'); ?>">Download Report</a>
            </div>
        </div>
    </div>
</section>

<section class="mt-4">
    <div class="glass-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Recent Check-ins</h4>
            <a class="btn btn-sm btn-outline-light" href="<?php echo url('attendees.php'); ?>">View all</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-glass align-middle mb-0">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Course / Year</th>
                    <th>Email</th>
                    <th>QR Code</th>
                    <th>Checked In</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($recentAttendees && $recentAttendees->num_rows): ?>
                    <?php while ($row = $recentAttendees->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo e($row['full_name']); ?></td>
                            <td><?php echo e(trim($row['course'] . ' ' . $row['year_level'])); ?></td>
                            <td><?php echo e($row['email']); ?></td>
                            <td><span class="badge badge-success-soft"><?php echo e($row['code']); ?></span></td>
                            <td><?php echo e(format_date($row['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No attendees yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

