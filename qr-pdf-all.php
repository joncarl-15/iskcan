<?php
require_once __DIR__ . '/init.php';

$connection = db();

// Get all QR codes
$qrCodes = $connection->query("
    SELECT code, label, status, created_at
    FROM qr_codes
    ORDER BY created_at DESC
");

if (!$qrCodes || $qrCodes->num_rows === 0) {
    http_response_code(404);
    echo 'No QR codes found.';
    exit;
}

// Check if TCPDF is available
$useTcpdf = false;
$tcpdfPath = __DIR__ . '/tcpdf/tcpdf.php';
if (file_exists($tcpdfPath)) {
    require_once $tcpdfPath;
    $useTcpdf = class_exists('TCPDF');
}

if ($useTcpdf) {
    // TCPDF implementation
    $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('Iska-Fest Tracker');
    $pdf->SetAuthor('Iska-Fest Tracker');
    $pdf->SetTitle('All QR Codes');
    $pdf->SetSubject('QR Code Collection');
    $pdf->SetKeywords('QR Code, Attendance');

    // Remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Set margins
    $pdf->SetMargins(10, 10, 10);
    $pdf->SetAutoPageBreak(true, 10);

    // Set font
    $pdf->SetFont('helvetica', '', 10);

    $codesPerRow = 3;
    $codesPerPage = 9; // 3x3 grid
    $currentCount = 0;
    $pageAdded = false;

    while ($row = $qrCodes->fetch_assoc()) {
        if ($currentCount % $codesPerPage === 0) {
            if ($pageAdded) {
                $pdf->AddPage();
            }
            $pageAdded = true;
            $currentCount = 0;
        }
        
        $registrationUrl = url('register.php?code=' . urlencode($row['code']));
        $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($registrationUrl);
        
        // Download QR image
        $ch = curl_init($qrImageUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $imageData = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($imageData && $httpCode === 200) {
            // Calculate position (3 columns)
            $col = $currentCount % $codesPerRow;
            $rowNum = floor(($currentCount % $codesPerPage) / $codesPerRow);
            
            $x = 10 + ($col * 90);
            $y = 10 + ($rowNum * 90);
            
            // Save image temporarily
            $tempFile = sys_get_temp_dir() . '/qr_' . uniqid() . '.png';
            file_put_contents($tempFile, $imageData);
            
            // Add QR code image
            $pdf->Image($tempFile, $x, $y, 80, 80, 'PNG', '', '', false, 300, '', false, false, 0);
            
            // Add code text below QR
            $pdf->SetXY($x, $y + 82);
            $pdf->SetFont('helvetica', 'B', 8);
            $pdf->Cell(80, 5, $row['code'], 0, 0, 'C');
            
            // Add label if exists
            if ($row['label']) {
                $pdf->SetXY($x, $y + 87);
                $pdf->SetFont('helvetica', '', 7);
                $pdf->Cell(80, 5, $row['label'], 0, 0, 'C');
            }
            
            // Clean up temp file
            @unlink($tempFile);
        }
        
        $currentCount++;
    }

    // Output PDF
    $pdf->Output('All-QR-Codes-' . date('Y-m-d') . '.pdf', 'D');
    exit;
}

// Fallback: HTML page optimized for printing/saving as PDF
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>All QR Codes - <?php echo date('Y-m-d'); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            padding: 20px;
            background: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 14px;
        }
        .qr-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 30px;
            margin-bottom: 30px;
        }
        .qr-item { 
            text-align: center; 
            page-break-inside: avoid;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .qr-item img { 
            width: 180px; 
            height: 180px;
            display: block;
            margin: 0 auto 10px;
        }
        .qr-code { 
            font-weight: bold; 
            font-size: 14px;
            margin-top: 10px;
            color: #333;
        }
        .qr-label { 
            font-size: 12px; 
            color: #666; 
            margin-top: 5px; 
        }
        @media print {
            body { padding: 10px; }
            .qr-grid { 
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
            }
            .qr-item { 
                page-break-inside: avoid;
                border: 1px solid #ccc;
            }
            .header {
                margin-bottom: 20px;
            }
        }
        @page {
            size: A4 landscape;
            margin: 1cm;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>All QR Codes</h1>
        <p>Generated on <?php echo date('F d, Y'); ?> - Total: <?php echo $qrCodes->num_rows; ?> codes</p>
    </div>
    <div class="qr-grid">
        <?php while ($row = $qrCodes->fetch_assoc()): ?>
            <?php
            $registrationUrl = url('register.php?code=' . urlencode($row['code']));
            $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($registrationUrl);
            ?>
            <div class="qr-item">
                <img src="<?php echo htmlspecialchars($qrImageUrl); ?>" alt="QR <?php echo htmlspecialchars($row['code']); ?>">
                <div class="qr-code"><?php echo htmlspecialchars($row['code']); ?></div>
                <?php if ($row['label']): ?>
                    <div class="qr-label"><?php echo htmlspecialchars($row['label']); ?></div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
    <script>
        // Auto-trigger print dialog for PDF save
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>

