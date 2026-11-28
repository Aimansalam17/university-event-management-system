<?php
// Local XAMPP database connection.
// Default XAMPP settings: username=root and password is empty.
$host = 'localhost';
$dbname = 'university_events';
$username = 'root';
$password = '';

try {
    $conn = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check that MySQL is running and database name, username and password are correct. Details: ' . htmlspecialchars($e->getMessage()));
}
?>