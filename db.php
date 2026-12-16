<?php
/**
 * Database Connection Configuration
 * Supports local XAMPP defaults and Cloud MySQL (Aiven, TiDB Cloud, Railway, etc.) via env vars.
 */

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbName = getenv('DB_NAME') ?: 'portfolio_db';
$dbPort = (int)(getenv('DB_PORT') ?: 3306);
$dbSsl  = strtolower((string)(getenv('DB_SSL') ?: 'false'));

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_init();

if ($conn) {
    $useSsl = in_array($dbSsl, ['1', 'true', 'yes', 'required'], true);
    if ($useSsl) {
        $conn->ssl_set(null, null, null, null, null);
        $connected = @$conn->real_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort, null, MYSQLI_CLIENT_SSL);
    } else {
        $connected = @$conn->real_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    }
} else {
    $connected = false;
}

if (!$connected || $conn->connect_error) {
    $isApiRequest = (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/api/') !== false
            && strpos($_SERVER['SCRIPT_NAME'] ?? '', 'page_') === false)
        || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

    if ($isApiRequest) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode([
            'success' => false,
            'error' => 'Database connection failed. Check DB credentials and ensure database/schema.sql has been imported.'
        ]);
        exit();
    }

    http_response_code(500);
    die('Database connection failed. Please ensure MySQL is running (or Vercel DB_* env vars are set) and <code>database/schema.sql</code> has been imported.');
}

$conn->set_charset('utf8mb4');
