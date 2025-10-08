<?php
/**
 * Customer Orders History Page
 * View all past and current orders
 */

$page_title = "My Orders";
require_once __DIR__ . '/../includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to view your orders');
    redirect(SITE_URL . '/auth/login.php');
}

// Check if user is admin
if (is_admin()) {
    set_flash_message('error', 'Admins cannot access this page');
    redirect(SITE_URL . '/admin/dashboard.php');
}

$user_id = $_SESSION['user_id'];

// Get orders with pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = ORDERS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Count total orders
$count_query = "SELECT COUNT(*) as total FROM orders WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $count_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$count_result = mysqli_stmt_get_result($stmt);
$total_orders = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_orders / $limit);
mysqli_stmt_close($stmt);

// Get orders
$query = "SELECT order_id, order_number, total_amount, order_status, order_date, delivery_address 
          FROM orders 
          WHERE user_id = ? 
          ORDER BY order_date DESC 
          LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "iii", $user_id, $limit, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="font-heading font-bold text-4xl md:text-5xl text-white mb-2">My Orders</h1>
        <p class="text-white text-lg text-opacity-90">Track and view your order history</p>
    </div>
</div>

<!-- Orders Section -->
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        
        <?php if ($total_orders === 0): ?>
            
            <!-- No Orders -->
            <div class="max-w-2xl mx-auto text-center py-16">
                <div class="bg-white rounded-2xl shadow-lg p-12">
                    <div class="text-gray-400 mb-6">
                        <i class="fas fa-receipt text-8xl"></i>
                    </div>
                    <h2 class="font-heading font-bold text-3xl text-gray-900 mb-4">No orders yet</h2>
                    <p class="text-gray-600 mb-8">Start ordering your favorite meals today!</p>
                    <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                       class="inline-block bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105">
                        <i class="fas fa-utensils mr-2"></i>Browse Menu
                    </a>
                </div>
            </div>
            
        <?php else: ?>
            
            <div class="max-w-5xl mx-auto">
                
                <!-- Orders Stats -->
                <div class="grid md:grid-cols-4 gap-4 mb-8">
                    <?php
                    // Get order statistics
                    $stats_query = "SELECT 
                                    COUNT(*) as total_orders,
                                    SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                                    SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as completed_orders,
                                    SUM(total_amount) as total_spent
                                    FROM orders WHERE user_id = ?";
                    $stmt = mysqli_prepare($conn, $stats_query);
                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                    mysqli_stmt_execute($stmt);
                    $stats_result = mysqli_stmt_get_result($stmt);
                    $stats = mysqli_fetch_assoc($stats_result);
                    mysqli_stmt_close($stmt);
                    ?>
                    
                    <div class="bg-white rounded-xl shadow-md p-6 text-center">
                        <div class="text-3xl font-bold text-amber-600 mb-2"><?php echo $stats['total_orders']; ?></div>
                        <div class="text-sm text-gray-600">Total Orders</div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-md p-6 text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2"><?php echo $stats['pending_orders']; ?></div>
                        <div class="text-sm text-gray-600">Pending</div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-md p-6 text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2"><?php echo $stats['completed_orders']; ?></div>
                        <div class="text-sm text-gray-600">Completed</div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-md p-6 text-center">
                        <div class="text-2xl font-bold text-purple-600 mb-2"><?php echo format_currency($stats['total_spent']); ?></div>
                        <div class="text-sm text-gray-600">Total Spent</div>
                    </div>
                </div>
                
                <!-- Orders List -->
                <div class="space-y-4">
                    <?php while ($order = mysqli_fetch_assoc($result)): ?>
                        <?php
                        // Get order items
                        $items_query = "SELECT oi.*, f.food_name 
                                       FROM order_items oi 
                                       JOIN food_items f ON oi.food_id = f.food_id 
                                       WHERE oi.order_id = ?";
                        $items_stmt = mysqli_prepare($conn, $items_query);
                        mysqli_stmt_bind_param($items_stmt, "i", $order['order_id']);
                        mysqli_stmt_execute($items_stmt);
                        $items_result = mysqli_stmt_get_result($items_stmt);
                        $items = [];
                        while ($item = mysqli_fetch_assoc($items_result)) {
                            $items[] = $item;
                        }
                        mysqli_stmt_close($items_stmt);
                        
                        // Status styling
                        $status_colors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'confirmed' => 'bg-blue-100 text-blue-800',
                            'preparing' => 'bg-purple-100 text-purple-800',
                            'out_for_delivery' => 'bg-indigo-100 text-indigo-800',
                            'delivered' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800'
                        ];
                        $status_class = $status_colors[$order['order_status']] ?? 'bg-gray-100 text-gray-800';
                        ?>
                        
                        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition">
                            
                            <!-- Order Header -->
                            <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-6 py-4">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div class="text-white">
                                        <div class="font-bold text-lg mb-1">
                                            <i class="fas fa-receipt mr-2"></i>
                                            Order #<?php echo htmlspecialchars($order['order_number']); ?>
                                        </div>
                                        <div class="text-sm text-white text-opacity-90">
                                            <i class="fas fa-calendar mr-2"></i>
                                            <?php echo date('F j, Y - g:i A', strtotime($order['order_date'])); ?>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <span class="<?php echo $status_class; ?> px-4 py-2 rounded-full text-sm font-semibold capitalize">
                                            <?php echo str_replace('_', ' ', $order['order_status']); ?>
                                        </span>
                                        <div class="text-white text-right">
                                            <div class="text-2xl font-bold"><?php echo format_currency($order['total_amount']); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Body -->
                            <div class="p-6">
                                
                                <!-- Delivery Address -->
                                <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="text-sm text-gray-600 mb-1">
                                        <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                        Delivery Address
                                    </div>
                                    <div class="text-gray-900"><?php echo htmlspecialchars($order['delivery_address']); ?></div>
                                </div>
                                
                                <!-- Order Items -->
                                <div class="mb-4">
                                    <div class="text-sm font-medium text-gray-700 mb-3">
                                        <i class="fas fa-shopping-bag mr-2"></i>
                                        Order Items (<?php echo count($items); ?>)
                                    </div>
                                    <div class="space-y-2">
                                        <?php foreach ($items as $item): ?>
                                        <div class="flex items-center justify-between text-sm">
                                            <div class="flex-1">
                                                <span class="text-gray-900"><?php echo htmlspecialchars($item['food_name']); ?></span>
                                                <span class="text-gray-600 ml-2">× <?php echo $item['quantity']; ?></span>
                                            </div>
                                            <div class="font-semibold text-gray-900">
                                                <?php echo format_currency($item['subtotal']); ?>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                
                                <!-- Order Actions -->
                                <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-200">
                                    <button onclick="viewOrderDetails(<?php echo $order['order_id']; ?>)" 
                                            class="flex-1 md:flex-none bg-amber-500 hover:bg-amber-600 text-white px-6 py-2 rounded-lg font-medium transition">
                                        <i class="fas fa-eye mr-2"></i>View Details
                                    </button>
                                    
                                    <?php if ($order['order_status'] === 'delivered'): ?>
                                    <button class="flex-1 md:flex-none bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-medium transition">
                                        <i class="fas fa-redo mr-2"></i>Reorder
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if (in_array($order['order_status'], ['pending', 'confirmed'])): ?>
                                    <button onclick="if(confirm('Are you sure you want to cancel this order?')) cancelOrder(<?php echo $order['order_id']; ?>)" 
                                            class="flex-1 md:flex-none bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-medium transition">
                                        <i class="fas fa-times mr-2"></i>Cancel Order
                                    </button>
                                    <?php endif; ?>
                                </div>
                                
                            </div>
                            
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="mt-8 flex justify-center">
                    <div class="flex items-center gap-2">
                        <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>" 
                           class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if ($i === $page): ?>
                                <span class="px-4 py-2 bg-amber-500 text-white rounded-lg font-semibold">
                                    <?php echo $i; ?>
                                </span>
                            <?php elseif ($i === 1 || $i === $total_pages || abs($i - $page) <= 2): ?>
                                <a href="?page=<?php echo $i; ?>" 
                                   class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                    <?php echo $i; ?>
                                </a>
                            <?php elseif (abs($i - $page) === 3): ?>
                                <span class="px-2">...</span>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>" 
                           class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
            </div>
            
        <?php endif; ?>
        
    </div>
</section>

<script>
function viewOrderDetails(orderId) {
    // Implement order details modal or redirect
    alert('Order details for order ID: ' + orderId);
}

function cancelOrder(orderId) {
    fetch('<?php echo SITE_URL; ?>/api/cancel_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ order_id: orderId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to cancel order');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}
</script>

<?php 
mysqli_stmt_close($stmt);
require_once __DIR__ . '/../includes/footer.php'; 
?>