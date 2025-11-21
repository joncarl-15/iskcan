<?php

require_once __DIR__ . '/config.php';

/**
 * Safely fetches a value from $_POST with optional default.
 */
function post($key, $default = null)
{
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

/**
 * Converts text to HTML-safe output.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Generates a random alphanumeric string.
 */
function generate_token($length = 12)
{
    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $token = '';
    $maxIndex = strlen($characters) - 1;

    for ($i = 0; $i < $length; $i++) {
        $token .= $characters[random_int(0, $maxIndex)];
    }

    return $token;
}

/**
 * Base URL helper for assets and deep-links.
 */
function url($path = '')
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Sets a flash message in the session.
 */
function flash($message, $type = 'success')
{
    if (!isset($_SESSION['flashes'])) {
        $_SESSION['flashes'] = [];
    }

    $_SESSION['flashes'][] = ['message' => $message, 'type' => $type];
}

/**
 * Pulls flash messages from the session.
 */
function get_flashes()
{
    if (empty($_SESSION['flashes'])) {
        return [];
    }

    $flashes = $_SESSION['flashes'];
    unset($_SESSION['flashes']);

    return $flashes;
}

/**
 * Ensures a string is not empty.
 */
function required($value)
{
    return !empty(trim($value ?? ''));
}

/**
 * Formats dates consistently.
 */
function format_date($timestamp)
{
    if (!$timestamp) {
        return '—';
    }

    return date('M d, Y g:i A', strtotime($timestamp));
}


