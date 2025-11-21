<?php

/**
 * Global configuration for the Iska-Fest Attendance Tracker.
 * Update the database credentials and base URL to match your environment.
 */

define('DB_HOST', 'localhost'); // Your MySQL Host
define('DB_USERNAME', 'root');        // Your MySQL Username
define('DB_PASSWORD', '');     // Your MySQL Password
define('DB_NAME', 'attendance_db'); // Your MySQL Database Name

/**
 * Base URL of the application, used when generating QR codes.
 * Example: http://localhost/Attendance
 * Update to your live domain if applicable.
 */
define('BASE_URL', 'http://localhost/Attendance');

/**
 * Default timezone so timestamps are consistent.
 */
date_default_timezone_set('Asia/Manila');
