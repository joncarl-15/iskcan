<?php
$pageTitle = 'Edit Attendee';
require_once __DIR__ . '/partials/header.php';

$connection = db();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $connection->prepare("
    SELECT a.*, q.code
    FROM attendees a
    JOIN qr_codes q ON q.id = a.qr_code_id
    WHERE a.id = ?
    LIMIT 1
");
$stmt->bind_param('i', $id);
$stmt->execute();
$attendee = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$attendee) {
    echo '<div class="glass-card p-5 text-center"><h3>Attendee not found</h3></div>';
    require_once __DIR__ . '/partials/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'full_name' => post('full_name'),
        'student_number' => post('student_number'),
        'course' => post('course'),
        'year_level' => post('year_level'),
        'email' => post('email'),
        'contact_number' => post('contact_number'),
        'remarks' => post('remarks'),
    ];

    if (!required($fields['full_name']) || !required($fields['course'])) {
        flash('Full name and course are required.', 'danger');
    } else {
        $update = $connection->prepare("
            UPDATE attendees
            SET full_name = ?, student_number = ?, course = ?, year_level = ?, email = ?, contact_number = ?, remarks = ?
            WHERE id = ?
        ");
        $update->bind_param(
            'sssssssi',
            $fields['full_name'],
            $fields['student_number'],
            $fields['course'],
            $fields['year_level'],
            $fields['email'],
            $fields['contact_number'],
            $fields['remarks'],
            $id
        );
        $update->execute();
        $update->close();

        flash('Attendee updated successfully.', 'success');
        header('Location: ' . url('attendees.php'));
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="glass-card p-4">
            <h3 class="mb-4">Edit Attendee</h3>
            <form method="post" class="row g-3">
                <div class="col-12">
                    <label class="form-label">Full name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="full_name" value="<?php echo e($attendee['full_name']); ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Student number</label>
                    <input type="text" class="form-control" name="student_number" value="<?php echo e($attendee['student_number']); ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Course <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="course" value="<?php echo e($attendee['course']); ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Year level / Section</label>
                    <input type="text" class="form-control" name="year_level" value="<?php echo e($attendee['year_level']); ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?php echo e($attendee['email']); ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Contact number</label>
                    <input type="text" class="form-control" name="contact_number" value="<?php echo e($attendee['contact_number']); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Remarks</label>
                    <textarea class="form-control" rows="3" name="remarks"><?php echo e($attendee['remarks']); ?></textarea>
                </div>
                <div class="col-12 d-flex gap-2">
                    <a class="btn btn-outline-light" href="<?php echo url('attendees.php'); ?>">Cancel</a>
                    <button type="submit" class="btn btn-primary ms-auto">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

