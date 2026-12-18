<?php
declare(strict_types=1);

// Configure these environment variables on the server instead of committing credentials.
$dbHost = getenv('GRIEVANCE_DB_HOST') ?: '127.0.0.1';
$dbName = getenv('GRIEVANCE_DB_NAME') ?: 'public_grievances';
$dbUser = getenv('GRIEVANCE_DB_USER') ?: 'root';
$dbPassword = getenv('GRIEVANCE_DB_PASSWORD') ?: '';

mysqli_report(MYSQLI_REPORT_OFF);
$db = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);

if ($db->connect_errno) {
    throw new RuntimeException('Database connection failed. Check the server configuration.');
}

$db->set_charset('utf8mb4');
