<?php
$pageTitle = 'QR Scanner';
require_once __DIR__ . '/partials/header.php';
?>

<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="glass-card p-4 h-100">
            <h4 class="mb-3">Scan Instructions</h4>
            <ul class="text-white-50 small mb-4">
                <li>Grant camera permission when prompted.</li>
                <li>Hold the badge steady around 15–25 cm from the lens.</li>
                <li>The reader accepts both the raw QR code and the register URL.</li>
                <li>Once detected, you can open the registration form or view attendee info instantly.</li>
            </ul>
            <div class="alert alert-info">
                Need to enroll a new attendee? Tap <strong>Open registration form</strong> after a successful scan.
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="glass-card p-4 h-100 scan-card">
            <h4 class="mb-3">Live Scanner</h4>
            <div id="qr-reader" class="rounded-4 overflow-hidden"></div>
            <div id="scan-feedback" class="mt-4"></div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    const feedback = document.getElementById('scan-feedback');

    const buildDetails = (payload) => {
        if (!payload.success) {
            return `
                <div class="alert alert-danger mb-0">
                    <strong>Scan result:</strong> ${payload.message}
                </div>
            `;
        }

        const { qr, attendee } = payload;
        const statusBadge = attendee
            ? '<span class="badge badge-success-soft">Registered</span>'
            : '<span class="badge badge-warning-soft">Unregistered</span>';

        let details = `
            <div class="glass-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <p class="text-uppercase text-muted small mb-1">QR Code</p>
                        <h5 class="mb-0">${qr.code}</h5>
                    </div>
                    ${statusBadge}
                </div>
        `;

        if (attendee) {
            details += `
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Name</label>
                        <div class="fw-semibold">${attendee.full_name}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Course / Year</label>
                        <div>${attendee.course ?? ''} ${attendee.year_level ?? ''}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Email</label>
                        <div>${attendee.email ?? '—'}</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-muted small mb-1">Contact</label>
                        <div>${attendee.contact_number ?? '—'}</div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small mb-1">Remarks</label>
                        <div>${attendee.remarks ?? '—'}</div>
                    </div>
                </div>
            `;
        } else {
            const registerUrl = '<?php echo url('register.php'); ?>' + '?code=' + encodeURIComponent(qr.code);
            details += `
                <div class="alert alert-warning mb-3">
                    QR not registered yet. Capture details now.
                </div>
                <a class="btn btn-primary" href="${registerUrl}" target="_blank">Open registration form</a>
            `;
        }

        details += '</div>';
        return details;
    };

    const extractCode = (raw) => {
        const match = raw.match(/code=([A-Za-z0-9]+)/i);
        if (match) {
            return match[1].toUpperCase();
        }
        return raw.trim().toUpperCase();
    };

    const qrScanner = new Html5QrcodeScanner('qr-reader', {
        fps: 10,
        qrbox: 250,
        facingMode: 'environment',
    });

    qrScanner.render((decodedText) => {
        const code = extractCode(decodedText);
        feedback.innerHTML = `
            <div class="alert alert-secondary">
                Scanned payload: <code>${decodedText}</code><br>
                Resolving code: <strong>${code}</strong>
            </div>
        `;

        fetch('<?php echo url('api/qr-status.php'); ?>?code=' + encodeURIComponent(code))
            .then((response) => response.json())
            .then((data) => {
                feedback.innerHTML = buildDetails(data);
            })
            .catch(() => {
                feedback.innerHTML = `
                    <div class="alert alert-danger">Unable to query QR status. Check your connection.</div>
                `;
            });
    });
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>

