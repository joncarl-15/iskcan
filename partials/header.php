<?php
require_once __DIR__ . '/../init.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PUP LQ Central Student Council Attendance Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo url('assets/css/style.css'); ?>" rel="stylesheet">
</head>
<body class="bg-gradient">
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top glass-nav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo url('index.php'); ?>">PUP LQ CSC Attendance Portal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? ' active' : ''; ?>" href="<?php echo url('index.php'); ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'qr-generator.php' ? ' active' : ''; ?>" href="<?php echo url('qr-generator.php'); ?>">QR Codes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'qr-scanner.php' ? ' active' : ''; ?>" href="<?php echo url('qr-scanner.php'); ?>">Scan QR</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'attendees.php' ? ' active' : ''; ?>" href="<?php echo url('attendees.php'); ?>">Attendees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php echo basename($_SERVER['PHP_SELF']) === 'reports.php' ? ' active' : ''; ?>" href="<?php echo url('reports.php'); ?>">Reports</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="py-4">
        <div class="container">
            <?php foreach (get_flashes() as $flash): ?>
                <div class="alert alert-<?php echo e($flash['type']); ?> alert-dismissible fade show" role="alert">
                    <?php echo e($flash['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>

