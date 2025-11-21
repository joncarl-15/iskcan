<?php
$pageTitle = 'QR Code Generator';
require_once __DIR__ . '/partials/header.php';

$connection = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = (int) post('quantity', 1);
    $label = post('label');

    if ($quantity < 1 || $quantity > 200) {
        flash('Please generate between 1 and 200 QR codes per batch.', 'danger');
    } else {
        $stmt = $connection->prepare("INSERT INTO qr_codes (code, label) VALUES (?, ?)");
        $created = 0;

        while ($created < $quantity) {
            $token = generate_token(10);
            $code = strtoupper($token);

            $check = $connection->prepare("SELECT id FROM qr_codes WHERE code = ?");
            $check->bind_param('s', $code);
            $check->execute();
            $existing = $check->get_result()->fetch_assoc();
            $check->close();

            if ($existing) {
                continue;
            }

            $stmt->bind_param('ss', $code, $label);
            $stmt->execute();
            $created++;
        }

        $stmt->close();
        flash("Successfully generated {$created} QR codes.", 'success');
        header('Location: ' . url('qr-generator.php'));
        exit;
    }
}

$qrResults = $connection->query("
    SELECT q.*, a.full_name
    FROM qr_codes q
    LEFT JOIN attendees a ON a.qr_code_id = q.id
    ORDER BY q.created_at DESC
    LIMIT 50
");
?>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="glass-card p-4 h-100">
            <h4 class="mb-3">Generate New Batch</h4>
            <form method="post" class="d-grid gap-3">
                <div>
                    <label class="form-label">How many codes?</label>
                    <input type="number" name="quantity" class="form-control" min="1" max="200" value="10" required>
                    <small class="text-muted">Limit 200 per batch to keep things manageable.</small>
                </div>
                <div>
                    <label class="form-label">Batch label (optional)</label>
                    <input type="text" name="label" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary w-100">Generate Codes</button>
            </form>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="glass-card p-4 h-100">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h4 class="mb-1">Latest QR codes</h4>
                    <p class="mb-0 text-muted">Share or print the QR image for scanning.</p>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-primary" href="<?php echo url('qr-pdf-all.php'); ?>">Download All as PDF</a>
                    <a class="btn btn-outline-light" href="<?php echo url('qr-codes.php'); ?>">View full list</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-glass align-middle">
                    <thead>
                    <tr>
                        <th>QR</th>
                        <th>Code</th>
                        <th>Batch / Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($qrResults && $qrResults->num_rows): ?>
                        <?php while ($row = $qrResults->fetch_assoc()): ?>
                            <?php
                            $registrationUrl = url('register.php?code=' . urlencode($row['code']));
                            $qrImage = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' . urlencode($registrationUrl);
                            $badgeClass = $row['status'] === 'registered' ? 'badge-success-soft' : 'badge-warning-soft';
                            ?>
                            <tr>
                                <td>
                                    <div class="qr-preview">
                                        <img src="<?php echo $qrImage; ?>" alt="QR <?php echo e($row['code']); ?>" class="img-fluid rounded-3">
                                    </div>
                                </td>
                                <td class="fw-semibold"><?php echo e($row['code']); ?></td>
                                <td>
                                    <div class="text-white-50 small"><?php echo e($row['label'] ?: '—'); ?></div>
                                    <span class="badge badge-soft <?php echo $badgeClass; ?>">
                                        <?php echo e(ucfirst($row['status'])); ?>
                                    </span>
                                </td>
                                <td class="d-grid gap-2">
                                    <button type="button" class="btn btn-outline-light btn-sm" data-copy="<?php echo e($registrationUrl); ?>">Copy link</button>
                                    <a class="btn btn-primary btn-sm" href="<?php echo $qrImage; ?>" target="_blank">Open QR</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No QR codes yet.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

