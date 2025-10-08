<?php
/**
 * Add to Cart API
 * Handles adding items to shopping cart
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart']);
    exit;
}

// Check if user is admin
if (is_admin()) {
    echo json_encode(['success' => false, 'message' => 'Admins cannot add items to cart']);
    exit;
}

// Get JSON data
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

$food_id = intval($data['food_id'] ?? 0);
$quantity = intval($data['quantity'] ?? 1);
$user_id = $_SESSION['user_id'];

// Validate inputs
if ($food_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid food item']);
    exit;
}

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    exit;
}

// Check if food item exists and is available
$stmt = mysqli_prepare($conn, "SELECT food_id, food_name, price, is_available FROM food_items WHERE food_id = ?");
mysqli_stmt_bind_param($stmt, "i", $food_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$food = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$food) {
    echo json_encode(['success' => false, 'message' => 'Food item not found']);
    exit;
}

if (!$food['is_available']) {
    echo json_encode(['success' => false, 'message' => 'This item is currently unavailable']);
    exit;
}

// Check if item already exists in cart
$stmt = mysqli_prepare($conn, "SELECT cart_id, quantity FROM cart WHERE user_id = ? AND food_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $food_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$existing = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($existing) {
    // Update quantity
    $new_quantity = $existing['quantity'] + $quantity;
    $stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE cart_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $new_quantity, $existing['cart_id']);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    // Insert new cart item
    $stmt = mysqli_prepare($conn, "INSERT INTO cart (user_id, food_id, quantity) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iii", $user_id, $food_id, $quantity);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

if ($success) {
    // Get updated cart count
    $stmt = mysqli_prepare($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $cart_data = mysqli_fetch_assoc($result);
    $cart_count = $cart_data['total'] ?? 0;
    mysqli_stmt_close($stmt);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Item added to cart successfully',
        'cart_count' => $cart_count
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
}
?>