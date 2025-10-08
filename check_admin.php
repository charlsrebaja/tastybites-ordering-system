<?php
/**
 * Database Check Script
 * Checks if the admin account exists and verifies the setup
 */

require_once __DIR__ . '/config/db.php';

echo "<h2>Database Connection Check</h2>";
if ($conn) {
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} else {
    echo "<p style='color: red;'>✗ Database connection failed</p>";
    exit;
}

// Check if users table exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "<p style='color: green;'>✓ Users table exists</p>";
} else {
    echo "<p style='color: red;'>✗ Users table does not exist. Please run the SQL schema file.</p>";
    exit;
}

// Check for admin account
echo "<h2>Admin Account Check</h2>";
$stmt = mysqli_prepare($conn, "SELECT user_id, full_name, email, role, is_active FROM users WHERE email = ?");
$email = 'admin@foodorder.com';
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($admin = mysqli_fetch_assoc($result)) {
    echo "<p style='color: green;'>✓ Admin account exists</p>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>User ID</td><td>" . $admin['user_id'] . "</td></tr>";
    echo "<tr><td>Full Name</td><td>" . $admin['full_name'] . "</td></tr>";
    echo "<tr><td>Email</td><td>" . $admin['email'] . "</td></tr>";
    echo "<tr><td>Role</td><td>" . $admin['role'] . "</td></tr>";
    echo "<tr><td>Is Active</td><td>" . ($admin['is_active'] ? 'Yes' : 'No') . "</td></tr>";
    echo "</table>";
    
    // Test password verification
    $stmt2 = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt2, "s", $email);
    mysqli_stmt_execute($stmt2);
    $result2 = mysqli_stmt_get_result($stmt2);
    $user = mysqli_fetch_assoc($result2);
    
    echo "<h2>Password Verification Test</h2>";
    $test_password = 'admin123';
    if (password_verify($test_password, $user['password_hash'])) {
        echo "<p style='color: green;'>✓ Password 'admin123' verifies correctly</p>";
    } else {
        echo "<p style='color: red;'>✗ Password 'admin123' does NOT verify correctly</p>";
        echo "<p>The password hash in database might be incorrect.</p>";
        echo "<p><strong>Solution:</strong> Run the following SQL to reset admin password:</p>";
        $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
        echo "<pre>UPDATE users SET password_hash = '$new_hash' WHERE email = 'admin@foodorder.com';</pre>";
    }
    
} else {
    echo "<p style='color: red;'>✗ Admin account does NOT exist</p>";
    echo "<p><strong>Solution:</strong> The database schema needs to be imported. Please:</p>";
    echo "<ol>";
    echo "<li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>";
    echo "<li>Create database 'food_ordering_system' if it doesn't exist</li>";
    echo "<li>Import the file: database/food_ordering_db.sql</li>";
    echo "</ol>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>