<?php
/**
 * Customer Account Check Script
 * Checks if the demo customer account exists
 */

require_once __DIR__ . '/config/db.php';

echo "<h2>Customer Account Check</h2>";

// Check for customer account
$email = 'juan@example.com';
$stmt = mysqli_prepare($conn, "SELECT user_id, full_name, email, role, is_active FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($customer = mysqli_fetch_assoc($result)) {
    echo "<p style='color: green;'>✓ Customer account exists</p>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>User ID</td><td>" . $customer['user_id'] . "</td></tr>";
    echo "<tr><td>Full Name</td><td>" . $customer['full_name'] . "</td></tr>";
    echo "<tr><td>Email</td><td>" . $customer['email'] . "</td></tr>";
    echo "<tr><td>Role</td><td>" . $customer['role'] . "</td></tr>";
    echo "<tr><td>Is Active</td><td>" . ($customer['is_active'] ? 'Yes' : 'No') . "</td></tr>";
    echo "</table>";
    
    // Test password verification
    $stmt2 = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt2, "s", $email);
    mysqli_stmt_execute($stmt2);
    $result2 = mysqli_stmt_get_result($stmt2);
    $user = mysqli_fetch_assoc($result2);
    
    echo "<h2>Password Verification Test</h2>";
    $test_password = 'password123';
    if (password_verify($test_password, $user['password_hash'])) {
        echo "<p style='color: green;'>✓ Password 'password123' verifies correctly</p>";
    } else {
        echo "<p style='color: red;'>✗ Password 'password123' does NOT verify correctly</p>";
        echo "<p><strong>Solution:</strong> Click button below to reset password:</p>";
        echo "<form method='post'>";
        echo "<button type='submit' name='fix_password' style='background: #f59e0b; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Fix Customer Password</button>";
        echo "</form>";
    }
    
    mysqli_stmt_close($stmt2);
} else {
    echo "<p style='color: red;'>✗ Customer account does NOT exist</p>";
    echo "<p><strong>Solution:</strong> Click button below to create demo customer account:</p>";
    echo "<form method='post'>";
    echo "<button type='submit' name='create_customer' style='background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Create Demo Customer Account</button>";
    echo "</form>";
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_customer'])) {
        // Create customer account
        $password_hash = password_hash('password123', PASSWORD_DEFAULT);
        $insert_stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, phone, password_hash, role, address) VALUES (?, ?, ?, ?, ?, ?)");
        $full_name = 'Juan Dela Cruz';
        $email = 'juan@example.com';
        $phone = '09123456789';
        $role = 'customer';
        $address = '123 Main Street, Barangay, City';
        mysqli_stmt_bind_param($insert_stmt, "ssssss", $full_name, $email, $phone, $password_hash, $role, $address);
        
        if (mysqli_stmt_execute($insert_stmt)) {
            echo "<div style='background: #d1fae5; border: 2px solid #10b981; padding: 20px; margin: 20px 0; border-radius: 8px;'>";
            echo "<h3 style='color: #065f46; margin-top: 0;'>✓ Customer Account Created!</h3>";
            echo "<p><strong>Email:</strong> juan@example.com</p>";
            echo "<p><strong>Password:</strong> password123</p>";
            echo "<p><a href='auth/login.php' style='background: #f59e0b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Go to Login Page</a></p>";
            echo "</div>";
        } else {
            echo "<p style='color: red;'>✗ Failed to create account: " . mysqli_error($conn) . "</p>";
        }
        
        mysqli_stmt_close($insert_stmt);
    } elseif (isset($_POST['fix_password'])) {
        // Fix customer password
        $password_hash = password_hash('password123', PASSWORD_DEFAULT);
        $update_stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE email = ?");
        $email = 'juan@example.com';
        mysqli_stmt_bind_param($update_stmt, "ss", $password_hash, $email);
        
        if (mysqli_stmt_execute($update_stmt)) {
            echo "<div style='background: #d1fae5; border: 2px solid #10b981; padding: 20px; margin: 20px 0; border-radius: 8px;'>";
            echo "<h3 style='color: #065f46; margin-top: 0;'>✓ Customer Password Fixed!</h3>";
            echo "<p><strong>Email:</strong> juan@example.com</p>";
            echo "<p><strong>Password:</strong> password123</p>";
            echo "<p><a href='auth/login.php' style='background: #f59e0b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Go to Login Page</a></p>";
            echo "</div>";
        } else {
            echo "<p style='color: red;'>✗ Failed to fix password: " . mysqli_error($conn) . "</p>";
        }
        
        mysqli_stmt_close($update_stmt);
    }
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