<?php
$pageTitle = 'Reports & Export';
require_once __DIR__ . '/partials/header.php';

$connection = db();
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

$query = "
    SELECT COUNT(*) as total
    FROM attendees
    WHERE DATE(created_at) BETWEEN ? AND ?
";
$stmt = $connection->prepare($query);
$stmt->bind_param('ss', $from, $to);
$stmt->execute();
[$totalRange] = $stmt->get_result()->fetch_row();
$stmt->close();

$byCourse = $connection->prepare("
    SELECT course, COUNT(*) as total
    FROM attendees
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY course
    ORDER BY total DESC
    LIMIT 6
");
$byCourse->bind_param('ss', $from, $to);
$byCourse->execute();
$courseStats = $byCourse->get_result();
$byCourse->close();
?>

<div class="glass-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <h4 class="mb-1">Attendance Reports</h4>
            <p class="mb-0 text-muted">Filter by date, slice by course, and export the dataset.</p>
        </div>
        <a class="btn btn-primary" href="<?php echo url('download-report.php?from=' . $from . '&to=' . $to); ?>">Download Excel</a>
    </div>
    <form class="row g-3 mb-4" method="get">
        <div class="col-12 col-md-4">
            <label class="form-label">From</label>
            <input type="date" class="form-control" name="from" value="<?php echo e($from); ?>">
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label">To</label>
            <input type="date" class="form-control" name="to" value="<?php echo e($to); ?>">
        </div>
        <div class="col-12 col-md-4 align-self-end">
            <button class="btn btn-outline-light w-100" type="submit">Apply filter</button>
        </div>
    </form>
    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="glass-card p-4">
                <p class="text-uppercase text-muted small mb-1">Total check-ins</p>
                <h2 class="mb-0"><?php echo number_format($totalRange); ?></h2>
                <p class="text-muted mb-0">Between <?php echo e(date('M d, Y', strtotime($from))); ?> — <?php echo e(date('M d, Y', strtotime($to))); ?></p>
            </div>
        </div>
        <div class="col-12 col-lg-8">
            <div class="glass-card p-4">
                <h5 class="mb-3">Top courses</h5>
                <?php if ($courseStats->num_rows): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($course = $courseStats->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center glass-card mb-2 p-3">
                                <span><?php echo e($course['course'] ?: 'Unspecified'); ?></span>
                                <span class="badge badge-success-soft"><?php echo e($course['total']); ?> attendee(s)</span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No data for selected range.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

