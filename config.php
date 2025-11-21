<?php

/**
 * Global configuration for the Iska-Fest Attendance Tracker.
 * Supports both local development and Render deployment via environment variables.
 */

// Database configuration - uses environment variables on Render, falls back to local values
define('DB_HOST', getenv('DB_HOST') ?: 'fdb1032.awardspace.net');
define('DB_USERNAME', getenv('DB_USERNAME') ?: '4709451_attendance');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '0B-u:DOu78S}6Ce5');
define('DB_NAME', getenv('DB_NAME') ?: '4709451_attendance');

/**
 * Base URL of the application, used when generating QR codes.
 * Automatically detects Render URL or uses environment variable, falls back to local.
 */
$baseUrl = getenv('BASE_URL');
if (!$baseUrl && isset($_SERVER['HTTP_HOST'])) {
    // Auto-detect HTTPS on Render
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $path = dirname($_SERVER['SCRIPT_NAME']);
    if ($path === '/' || $path === '\\') {
        $baseUrl = $protocol . '://' . $host;
    } else {
        $baseUrl = $protocol . '://' . $host . $path;
    }
}
define('BASE_URL', $baseUrl ?: 'http://localhost/Attendance');

/**
 * Default timezone so timestamps are consistent.
 */
date_default_timezone_set('Asia/Manila');
