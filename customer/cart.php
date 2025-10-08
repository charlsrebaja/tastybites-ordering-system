<?php
/**
 * Shopping Cart Page
 * View and manage cart items
 */

$page_title = "Shopping Cart";
require_once __DIR__ . '/../includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to view your cart');
    redirect(SITE_URL . '/auth/login.php');
}

// Check if user is admin
if (is_admin()) {
    set_flash_message('error', 'Admins cannot access shopping cart');
    redirect(SITE_URL . '/admin/dashboard.php');
}

$user_id = $_SESSION['user_id'];

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update':
                $cart_id = intval($_POST['cart_id'] ?? 0);
                $quantity = intval($_POST['quantity'] ?? 1);
                
                if ($cart_id > 0 && $quantity > 0) {
                    $stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE cart_id = ? AND user_id = ?");
                    mysqli_stmt_bind_param($stmt, "iii", $quantity, $cart_id, $user_id);
                    if (mysqli_stmt_execute($stmt)) {
                        set_flash_message('success', 'Cart updated successfully');
                    }
                    mysqli_stmt_close($stmt);
                }
                break;
                
            case 'remove':
                $cart_id = intval($_POST['cart_id'] ?? 0);
                
                if ($cart_id > 0) {
                    $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
                    mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);
                    if (mysqli_stmt_execute($stmt)) {
                        set_flash_message('success', 'Item removed from cart');
                    }
                    mysqli_stmt_close($stmt);
                }
                break;
                
            case 'clear':
                $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ?");
                mysqli_stmt_bind_param($stmt, "i", $user_id);
                if (mysqli_stmt_execute($stmt)) {
                    set_flash_message('success', 'Cart cleared successfully');
                }
                mysqli_stmt_close($stmt);
                break;
        }
        
        redirect(SITE_URL . '/customer/cart.php');
    }
}

// Get cart items
$query = "SELECT c.cart_id, c.quantity, f.food_id, f.food_name, f.description, f.price, f.image_url, 
          (f.price * c.quantity) as subtotal
          FROM cart c
          JOIN food_items f ON c.food_id = f.food_id
          WHERE c.user_id = ? AND f.is_available = 1
          ORDER BY c.added_at DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Calculate totals
$cart_items = [];
$subtotal = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $subtotal += $row['subtotal'];
}
mysqli_stmt_close($stmt);

$delivery_fee = DELIVERY_FEE;
$total = $subtotal + $delivery_fee;
?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="font-heading font-bold text-4xl md:text-5xl text-white mb-2">Shopping Cart</h1>
        <p class="text-white text-lg text-opacity-90">Review your items before checkout</p>
    </div>
</div>

<!-- Cart Section -->
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        
        <?php if (empty($cart_items)): ?>
            
            <!-- Empty Cart -->
            <div class="max-w-2xl mx-auto text-center py-16">
                <div class="bg-white rounded-2xl shadow-lg p-12">
                    <div class="text-gray-400 mb-6">
                        <i class="fas fa-shopping-cart text-8xl"></i>
                    </div>
                    <h2 class="font-heading font-bold text-3xl text-gray-900 mb-4">Your cart is empty</h2>
                    <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet</p>
                    <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                       class="inline-block bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105">
                        <i class="fas fa-utensils mr-2"></i>Browse Menu
                    </a>
                </div>
            </div>
            
        <?php else: ?>
            
            <div class="lg:grid lg:grid-cols-3 lg:gap-8">
                
                <!-- Cart Items -->
                <div class="lg:col-span-2 mb-8 lg:mb-0">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                        
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-6 py-4 flex items-center justify-between">
                            <h2 class="font-heading font-bold text-xl text-white">
                                <i class="fas fa-shopping-bag mr-2"></i>
                                Cart Items (<?php echo count($cart_items); ?>)
                            </h2>
                            <form method="POST" action="" onsubmit="return confirm('Are you sure you want to clear your cart?');">
                                <input type="hidden" name="action" value="clear">
                                <button type="submit" class="text-white hover:text-red-200 transition">
                                    <i class="fas fa-trash-alt mr-1"></i>Clear Cart
                                </button>
                            </form>
                        </div>
                        
                        <!-- Items List -->
                        <div class="divide-y divide-gray-200">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="p-6 hover:bg-gray-50 transition">
                                <div class="flex items-start gap-4">
                                    
                                    <!-- Image -->
                                    <div class="w-24 h-24 rounded-lg overflow-hidden bg-gray-200 flex-shrink-0">
                                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200&h=200&fit=crop" 
                                             alt="<?php echo htmlspecialchars($item['food_name']); ?>"
                                             class="w-full h-full object-cover">
                                    </div>
                                    
                                    <!-- Details -->
                                    <div class="flex-1">
                                        <h3 class="font-heading font-bold text-lg text-gray-900 mb-1">
                                            <?php echo htmlspecialchars($item['food_name']); ?>
                                        </h3>
                                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                            <?php echo htmlspecialchars($item['description']); ?>
                                        </p>
                                        
                                        <div class="flex items-center gap-4">
                                            <!-- Price -->
                                            <div class="text-lg font-bold text-amber-600">
                                                <?php echo format_currency($item['price']); ?>
                                            </div>
                                            
                                            <!-- Quantity Controls -->
                                            <form method="POST" action="" class="flex items-center gap-2">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                
                                                <button type="button" 
                                                        onclick="this.nextElementSibling.stepDown(); this.form.submit();"
                                                        class="w-8 h-8 bg-gray-200 hover:bg-gray-300 rounded-lg flex items-center justify-center transition">
                                                    <i class="fas fa-minus text-sm"></i>
                                                </button>
                                                
                                                <input type="number" 
                                                       name="quantity" 
                                                       value="<?php echo $item['quantity']; ?>"
                                                       min="1"
                                                       max="99"
                                                       class="w-16 text-center px-2 py-1 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                                                
                                                <button type="button" 
                                                        onclick="this.previousElementSibling.stepUp(); this.form.submit();"
                                                        class="w-8 h-8 bg-gray-200 hover:bg-gray-300 rounded-lg flex items-center justify-center transition">
                                                    <i class="fas fa-plus text-sm"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    
                                    <!-- Subtotal & Remove -->
                                    <div class="text-right flex flex-col items-end gap-3">
                                        <div class="text-xl font-bold text-gray-900">
                                            <?php echo format_currency($item['subtotal']); ?>
                                        </div>
                                        
                                        <form method="POST" action="" onsubmit="return confirm('Remove this item from cart?');">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                            <button type="submit" 
                                                    class="text-red-500 hover:text-red-700 transition">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                    
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Continue Shopping -->
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                               class="text-amber-600 hover:text-amber-700 font-medium transition">
                                <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                            </a>
                        </div>
                        
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                        
                        <h2 class="font-heading font-bold text-xl text-gray-900 mb-6">
                            <i class="fas fa-receipt text-amber-600 mr-2"></i>
                            Order Summary
                        </h2>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex items-center justify-between text-gray-700">
                                <span>Subtotal</span>
                                <span class="font-semibold"><?php echo format_currency($subtotal); ?></span>
                            </div>
                            
                            <div class="flex items-center justify-between text-gray-700">
                                <span>Delivery Fee</span>
                                <span class="font-semibold"><?php echo format_currency($delivery_fee); ?></span>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between text-lg font-bold text-gray-900">
                                    <span>Total</span>
                                    <span class="text-amber-600"><?php echo format_currency($total); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($subtotal < MIN_ORDER_AMOUNT): ?>
                        <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <p class="text-sm text-yellow-800">
                                <i class="fas fa-info-circle mr-2"></i>
                                Minimum order amount is <?php echo format_currency(MIN_ORDER_AMOUNT); ?>
                            </p>
                        </div>
                        <?php endif; ?>
                        
                        <a href="<?php echo $subtotal >= MIN_ORDER_AMOUNT ? SITE_URL . '/customer/checkout.php' : '#'; ?>" 
                           class="<?php echo $subtotal >= MIN_ORDER_AMOUNT ? 'bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700' : 'bg-gray-300 cursor-not-allowed'; ?> block w-full text-white text-center px-6 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105">
                            <i class="fas fa-lock mr-2"></i>Proceed to Checkout
                        </a>
                        
                        <!-- Trust Badges -->
                        <div class="mt-6 pt-6 border-t border-gray-200 space-y-3">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-shield-alt text-green-500 mr-3"></i>
                                <span>Secure Checkout</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-truck text-blue-500 mr-3"></i>
                                <span>Fast Delivery (30-45 mins)</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-undo text-amber-500 mr-3"></i>
                                <span>Easy Returns</span>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
            </div>
            
        <?php endif; ?>
        
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>