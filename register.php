<?php
require_once __DIR__ . '/partials/header.php';

$connection = db();
$code = $_GET['code'] ?? '';

if (!$code) {
    echo '<div class="glass-card p-5 text-center"><h3>QR code missing</h3><p>Please scan a valid QR code to continue.</p></div>';
    require_once __DIR__ . '/partials/footer.php';
    exit;
}

$stmt = $connection->prepare("
    SELECT q.*, a.id AS attendee_id, a.full_name, a.student_number, a.course, a.year_level,
           a.email, a.contact_number, a.remarks, a.created_at AS attendee_created
    FROM qr_codes q
    LEFT JOIN attendees a ON a.qr_code_id = q.id
    WHERE q.code = ?
    LIMIT 1
");
$stmt->bind_param('s', $code);
$stmt->execute();
$qr = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$qr) {
    echo '<div class="glass-card p-5 text-center"><h3>QR code not found</h3><p>Please contact the organizer.</p></div>';
    require_once __DIR__ . '/partials/footer.php';
    exit;
}

$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$qr['attendee_id']) {
    $data = [
        'full_name' => post('full_name'),
        'student_number' => post('student_number'),
        'course' => post('course'),
        'year_level' => post('year_level'),
        'email' => post('email'),
        'contact_number' => post('contact_number'),
        'remarks' => post('remarks'),
    ];

    if (!required($data['full_name']) || !required($data['course'])) {
        flash('Full name and course are required.', 'danger');
    } else {
        $insert = $connection->prepare("
            INSERT INTO attendees
            (qr_code_id, full_name, student_number, course, year_level, email, contact_number, remarks)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insert->bind_param(
            'isssssss',
            $qr['id'],
            $data['full_name'],
            $data['student_number'],
            $data['course'],
            $data['year_level'],
            $data['email'],
            $data['contact_number'],
            $data['remarks']
        );
        $insert->execute();
        $insert->close();

        $connection->query("UPDATE qr_codes SET status = 'registered' WHERE id = " . (int) $qr['id']);

        flash('Attendance saved! Enjoy Iska-Fest!', 'success');
        header('Location: ' . url('register.php?code=' . urlencode($code)));
        exit;
    }
}

$stmt = $connection->prepare("
    SELECT q.*, a.id AS attendee_id, a.full_name, a.student_number, a.course, a.year_level,
           a.email, a.contact_number, a.remarks, a.created_at AS attendee_created
    FROM qr_codes q
    LEFT JOIN attendees a ON a.qr_code_id = q.id
    WHERE q.code = ?
    LIMIT 1
");
$stmt->bind_param('s', $code);
$stmt->execute();
$qr = $stmt->get_result()->fetch_assoc();
$stmt->close();

?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <p class="text-uppercase text-muted small mb-1">Iska-Fest Attendance</p>
                    <h3 class="mb-0">QR Code <?php echo e($qr['code']); ?></h3>
                </div>
                <span class="badge badge-soft <?php echo $qr['attendee_id'] ? 'badge-success-soft' : 'badge-warning-soft'; ?>">
                    <?php echo $qr['attendee_id'] ? 'Registered' : 'Waiting for details'; ?>
                </span>
            </div>

            <?php if ($qr['attendee_id']): ?>
                <div class="alert alert-success mb-4">
                    <strong>Welcome back!</strong> This QR has already been registered.
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Full Name</label>
                        <div class="fw-semibold"><?php echo e($qr['full_name']); ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Course / Year</label>
                        <div><?php echo e($qr['course'] . ' ' . $qr['year_level']); ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Student #</label>
                        <div><?php echo e($qr['student_number'] ?: '—'); ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Email</label>
                        <div><?php echo e($qr['email'] ?: '—'); ?></div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Contact</label>
                        <div><?php echo e($qr['contact_number'] ?: '—'); ?></div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small mb-1">Remarks</label>
                        <div><?php echo e($qr['remarks'] ?: '—'); ?></div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small mb-1">Registered on</label>
                        <div><?php echo e(format_date($qr['attendee_created'])); ?></div>
                    </div>
                </div>
            <?php else: ?>
                <form method="post" class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Full name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Student number (optional)</label>
                        <input type="text" name="student_number" class="form-control">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Course <span class="text-danger">*</span></label>
                        <select name="course" class="form-select" required>
                            <option value="">Select course</option>
                            <option value="BEED">BEED</option>
                            <option value="BPA">BPA</option>
                            <option value="BPA-FA">BPA-FA</option>
                            <option value="BS-Account">BS-Account</option>
                            <option value="BSAM">BSAM</option>
                            <option value="BS-Archi">BS-Archi</option>
                            <option value="BSBA-FM">BSBA-FM</option>
                            <option value="BSBA-MM">BSBA-MM</option>
                            <option value="BS-Bio">BS-Bio</option>
                            <option value="BSCE">BSCE</option>
                            <option value="BSED">BSED-MT</option>
                            <option value="BSEE">BSEE</option>
                            <option value="BSHM">BSHM</option>
                            <option value="BSIT">BSIT</option>
                            <option value="BSND">BSND</option>
                            <option value="BSOA">BSOA</option>
                            <option value="DCVET">DCVET</option>
                            <option value="DCET">DCET</option>
                            <option value="DEET">DEET</option>
                            <option value="DIT">DIT</option>
                            <option value="DOMT-LOM">DOMT-LOM</option>
                            <option value="DOMT-MOM">DOMT-MOM</option>
                            <option value="OUTSIDER">OUTSIDER</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Year level / Section</label>
                        <select name="year_level" class="form-select">
                            <option value="">Select year</option>
                            <option value="1st">1st Year</option>
                            <option value="2nd">2nd Year</option>
                            <option value="3rd">3rd Year</option>
                            <option value="4th">4th Year</option>
                            <option value="Ladderize">Ladderize</option>
                            <option value="Overstaying">Overstaying</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Contact number</label>
                        <input type="text" name="contact_number" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100">Save attendance</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

