<?php
/**
 * MySQL connection settings are supplied through environment variables.
 *
 * Required: DB_HOST, DB_NAME, DB_USER, DB_PASSWORD
 * Optional: DB_PORT (defaults to 3306)
 */
$required = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'];
$config = [];

foreach ($required as $key) {
    $value = getenv($key);
    if ($value === false || $value === '') {
        http_response_code(500);
        exit('Database configuration error: a required environment variable is missing.');
    }
    $config[$key] = $value;
}

$port = getenv('DB_PORT');
$port = ($port === false || $port === '') ? '3306' : $port;
if (!ctype_digit($port) || (int)$port < 1 || (int)$port > 65535) {
    http_response_code(500);
    exit('Database configuration error: DB_PORT must be a valid TCP port.');
}

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['DB_HOST'],
        $port,
        $config['DB_NAME']
    );
    $conn = new PDO(
        $dsn,
        $config['DB_USER'],
        $config['DB_PASSWORD'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    error_log('Database connection failed: ' . $e->getMessage());
    exit('Database connection failed. Check the database service and environment configuration.');
}
?>
