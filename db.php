
<?php

require_once __DIR__ . '/config.php';

/**
 * Provides a shared mysqli connection instance.
 *
 * @return mysqli
 */
function db()
{
    static $connection = null;

    if ($connection === null) {
        $connection = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

        if ($connection->connect_errno) {
            die('Database connection failed: ' . $connection->connect_error);
        }

        $connection->set_charset('utf8mb4');
    }

    return $connection;
}


