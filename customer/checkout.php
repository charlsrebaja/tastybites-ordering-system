<?php
/**
 * Checkout Page
 * Complete order with delivery details and payment
 */

// Include config and database BEFORE any output
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to checkout');
    redirect(SITE_URL . '/auth/login.php');
}

// Check if user is admin
if (is_admin()) {
    set_flash_message('error', 'Admins cannot place orders');
    redirect(SITE_URL . '/admin/dashboard.php');
}

$user_id = $_SESSION['user_id'];

// Get cart items
$query = "SELECT c.cart_id, c.quantity, f.food_id, f.food_name, f.price, 
          (f.price * c.quantity) as subtotal
          FROM cart c
          JOIN food_items f ON c.food_id = f.food_id
          WHERE c.user_id = ? AND f.is_available = 1";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cart_items = [];
$subtotal = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $subtotal += $row['subtotal'];
}
mysqli_stmt_close($stmt);

// Redirect if cart is empty
if (empty($cart_items)) {
    set_flash_message('error', 'Your cart is empty');
    redirect(SITE_URL . '/customer/cart.php');
}

// Check minimum order
if ($subtotal < MIN_ORDER_AMOUNT) {
    set_flash_message('error', 'Minimum order amount is ' . format_currency(MIN_ORDER_AMOUNT));
    redirect(SITE_URL . '/customer/cart.php');
}

// Get user details
$stmt = mysqli_prepare($conn, "SELECT full_name, email, phone, address FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($user_result);
mysqli_stmt_close($stmt);

$delivery_fee = DELIVERY_FEE;
$total = $subtotal + $delivery_fee;

$errors = [];

// Process order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $payment_method = sanitize_input($_POST['payment_method'] ?? '');
    $special_instructions = sanitize_input($_POST['special_instructions'] ?? '');
    
    // Validation
    if (empty($full_name)) {
        $errors[] = "Full name is required";
    }
    
    if (empty($phone) || !validate_phone($phone)) {
        $errors[] = "Valid phone number is required";
    }
    
    if (empty($address)) {
        $errors[] = "Delivery address is required";
    }
    
    if (!in_array($payment_method, ['cash', 'card', 'online'])) {
        $errors[] = "Please select a valid payment method";
    }
    
    // Place order if no errors
    if (empty($errors)) {
        mysqli_begin_transaction($conn);
        
        try {
            // Generate order number
            $order_number = generate_order_number();
            
            // Insert order
            $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, order_number, total_amount, delivery_address, delivery_phone, payment_method, special_instructions, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
            mysqli_stmt_bind_param($stmt, "isdssss", $user_id, $order_number, $total, $address, $phone, $payment_method, $special_instructions);
            mysqli_stmt_execute($stmt);
            $order_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);
            
            // Insert order items
            $stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, food_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
            
            foreach ($cart_items as $item) {
                mysqli_stmt_bind_param($stmt, "iiidd", $order_id, $item['food_id'], $item['quantity'], $item['price'], $item['subtotal']);
                mysqli_stmt_execute($stmt);
            }
            mysqli_stmt_close($stmt);
            
            // Clear cart
            $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            
            mysqli_commit($conn);
            
            set_flash_message('success', 'Order placed successfully! Order Number: ' . $order_number);
            redirect(SITE_URL . '/customer/orders.php');
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $errors[] = "Failed to place order. Please try again.";
        }
    }
}

// Now include header after processing
$page_title = "Checkout";
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="font-heading font-bold text-4xl md:text-5xl text-white mb-2">Checkout</h1>
        <p class="text-white text-lg text-opacity-90">Complete your order</p>
    </div>
</div>

<!-- Checkout Section -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        
        <?php if (!empty($errors)): ?>
        <div class="max-w-4xl mx-auto mb-6">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3 mt-0.5"></i>
                    <div class="flex-1">
                        <p class="text-red-800 font-medium mb-2">Please fix the following errors:</p>
                        <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="max-w-6xl mx-auto">
            
            <div class="lg:grid lg:grid-cols-3 lg:gap-8">
                
                <!-- Delivery Details -->
                <div class="lg:col-span-2 mb-8 lg:mb-0 space-y-6">
                    
                    <!-- Contact Information -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <h2 class="font-heading font-bold text-xl text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-user text-amber-600 mr-3"></i>
                            Contact Information
                        </h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name
                                </label>
                                <input type="text" 
                                       id="full_name" 
                                       name="full_name" 
                                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? $user['full_name']); ?>"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone Number
                                </label>
                                <input type="tel" 
                                       id="phone" 
                                       name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? $user['phone']); ?>"
                                       required
                                       pattern="09[0-9]{9}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                                <p class="text-xs text-gray-500 mt-1">Format: 09XXXXXXXXX</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Delivery Address -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <h2 class="font-heading font-bold text-xl text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-map-marker-alt text-amber-600 mr-3"></i>
                            Delivery Address
                        </h2>
                        
                        <div>
                            <textarea id="address" 
                                      name="address" 
                                      required
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition resize-none"
                                      placeholder="Enter complete delivery address (House/Unit No., Street, Barangay, City)"><?php echo htmlspecialchars($_POST['address'] ?? $user['address']); ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <h2 class="font-heading font-bold text-xl text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-credit-card text-amber-600 mr-3"></i>
                            Payment Method
                        </h2>
                        
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-amber-500 transition">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="cash" 
                                       <?php echo (!isset($_POST['payment_method']) || $_POST['payment_method'] === 'cash') ? 'checked' : ''; ?>
                                       class="w-5 h-5 text-amber-600 focus:ring-amber-500">
                                <div class="ml-4 flex-1">
                                    <div class="font-semibold text-gray-900">Cash on Delivery</div>
                                    <div class="text-sm text-gray-600">Pay with cash when your order arrives</div>
                                </div>
                                <i class="fas fa-money-bill-wave text-2xl text-green-500"></i>
                            </label>
                            
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-amber-500 transition">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="card" 
                                       <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'card') ? 'checked' : ''; ?>
                                       class="w-5 h-5 text-amber-600 focus:ring-amber-500">
                                <div class="ml-4 flex-1">
                                    <div class="font-semibold text-gray-900">Credit/Debit Card</div>
                                    <div class="text-sm text-gray-600">Pay with your card (Visa, Mastercard)</div>
                                </div>
                                <i class="fas fa-credit-card text-2xl text-blue-500"></i>
                            </label>
                            
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-amber-500 transition">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="online" 
                                       <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'online') ? 'checked' : ''; ?>
                                       class="w-5 h-5 text-amber-600 focus:ring-amber-500">
                                <div class="ml-4 flex-1">
                                    <div class="font-semibold text-gray-900">Online Payment</div>
                                    <div class="text-sm text-gray-600">GCash, PayMaya, Bank Transfer</div>
                                </div>
                                <i class="fas fa-mobile-alt text-2xl text-amber-500"></i>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Special Instructions -->
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <h2 class="font-heading font-bold text-xl text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-comment text-amber-600 mr-3"></i>
                            Special Instructions (Optional)
                        </h2>
                        
                        <textarea id="special_instructions" 
                                  name="special_instructions" 
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition resize-none"
                                  placeholder="Any special requests or instructions for your order..."><?php echo htmlspecialchars($_POST['special_instructions'] ?? ''); ?></textarea>
                    </div>
                    
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                        
                        <h2 class="font-heading font-bold text-xl text-gray-900 mb-6">
                            <i class="fas fa-receipt text-amber-600 mr-2"></i>
                            Order Summary
                        </h2>
                        
                        <!-- Items List -->
                        <div class="mb-6 max-h-64 overflow-y-auto">
                            <div class="space-y-3">
                                <?php foreach ($cart_items as $item): ?>
                                <div class="flex items-start justify-between text-sm">
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900"><?php echo htmlspecialchars($item['food_name']); ?></div>
                                        <div class="text-gray-600">Qty: <?php echo $item['quantity']; ?> × <?php echo format_currency($item['price']); ?></div>
                                    </div>
                                    <div class="font-semibold text-gray-900">
                                        <?php echo format_currency($item['subtotal']); ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Totals -->
                        <div class="space-y-3 pt-6 border-t border-gray-200">
                            <div class="flex items-center justify-between text-gray-700">
                                <span>Subtotal</span>
                                <span class="font-semibold"><?php echo format_currency($subtotal); ?></span>
                            </div>
                            
                            <div class="flex items-center justify-between text-gray-700">
                                <span>Delivery Fee</span>
                                <span class="font-semibold"><?php echo format_currency($delivery_fee); ?></span>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex items-center justify-between text-xl font-bold text-gray-900">
                                    <span>Total</span>
                                    <span class="text-amber-600"><?php echo format_currency($total); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Place Order Button -->
                        <button type="submit" 
                                class="w-full mt-6 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white px-6 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105">
                            <i class="fas fa-check-circle mr-2"></i>Place Order
                        </button>
                        
                        <p class="text-xs text-center text-gray-500 mt-4">
                            By placing your order, you agree to our Terms of Service
                        </p>
                        
                    </div>
                </div>
                
            </div>
            
        </form>
        
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>