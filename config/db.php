<?php

declare(strict_types=1);

function cn_create_connection(): mysqli
{
    $host = '127.0.0.1';
    $username = 'root';
    $password = '';
    $database = 'campus_nexus';

    $connection = new mysqli($host, $username, $password, $database);
    if ($connection->connect_errno) {
        throw new RuntimeException('Database connection failed: ' . $connection->connect_error);
    }

    $connection->set_charset('utf8mb4');

    return $connection;
}
