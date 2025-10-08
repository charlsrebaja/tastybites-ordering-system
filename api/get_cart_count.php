<?php
/**
 * Get Cart Count API
 * Returns the total number of items in user's cart
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'count' => 0]);
    exit;
}

// Check if user is admin
if (is_admin()) {
    echo json_encode(['success' => false, 'count' => 0]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get cart count
$stmt = mysqli_prepare($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cart_data = mysqli_fetch_assoc($result);
$cart_count = $cart_data['total'] ?? 0;
mysqli_stmt_close($stmt);

echo json_encode(['success' => true, 'count' => intval($cart_count)]);
?>