<?php
/**
 * Database Connection File
 * Establishes connection to MySQL database
 * Uses mysqli for secure database operations
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // Default XAMPP MySQL username
define('DB_PASS', '');               // Default XAMPP MySQL password (empty)
define('DB_NAME', 'food_ordering_system');

// Create database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8mb4 for full Unicode support (including emojis)
mysqli_set_charset($conn, "utf8mb4");

/**
 * Prevent SQL Injection - Use prepared statements
 * Example usage:
 * $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
 * mysqli_stmt_bind_param($stmt, "s", $email);
 * mysqli_stmt_execute($stmt);
 */

?>