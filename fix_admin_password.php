<?php
/**
 * Admin Password Fix Script
 * Resets the admin password to 'admin123'
 */

require_once __DIR__ . '/config/db.php';

echo "<h2>Admin Password Reset</h2>";

// Generate correct password hash
$password = 'admin123';
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Update admin password
$stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE email = 'admin@foodorder.com'");
mysqli_stmt_bind_param($stmt, "s", $password_hash);

if (mysqli_stmt_execute($stmt)) {
    echo "<p style='color: green; font-size: 18px;'>✓ Admin password has been successfully reset!</p>";
    
    // Verify the fix
    $stmt2 = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE email = 'admin@foodorder.com'");
    mysqli_stmt_execute($stmt2);
    $result = mysqli_stmt_get_result($stmt2);
    $user = mysqli_fetch_assoc($result);
    
    if (password_verify($password, $user['password_hash'])) {
        echo "<p style='color: green;'>✓ Password verification test PASSED</p>";
        echo "<div style='background: #e8f5e9; padding: 20px; border-left: 4px solid #4caf50; margin: 20px 0;'>";
        echo "<h3>Admin Login Credentials:</h3>";
        echo "<p><strong>Email:</strong> admin@foodorder.com</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
        echo "<p><a href='auth/login.php' style='background: #f59e0b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Go to Login Page</a></p>";
        echo "</div>";
    } else {
        echo "<p style='color: red;'>✗ Password verification still failed</p>";
    }
    
    mysqli_stmt_close($stmt2);
} else {
    echo "<p style='color: red;'>✗ Failed to update password: " . mysqli_error($conn) . "</p>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 800px;
        margin: 50px auto;
        padding: 20px;
    }
</style>