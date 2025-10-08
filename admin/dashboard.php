<?php
/**
 * Admin Dashboard
 * Overview with statistics and recent activity
 */

$page_title = "Admin Dashboard";
require_once __DIR__ . '/../includes/header.php';

// Check if user is admin
if (!is_logged_in() || !is_admin()) {
    set_flash_message('error', 'Access denied. Admin privileges required.');
    redirect(SITE_URL . '/index.php');
}

// Get statistics
// Total orders
$orders_query = "SELECT COUNT(*) as total FROM orders";
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, $orders_query))['total'];

// Total revenue
$revenue_query = "SELECT SUM(total_amount) as revenue FROM orders WHERE order_status != 'cancelled'";
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, $revenue_query))['revenue'] ?? 0;

// Total customers
$customers_query = "SELECT COUNT(*) as total FROM users WHERE role = 'customer'";
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, $customers_query))['total'];

// Total food items
$food_query = "SELECT COUNT(*) as total FROM food_items";
$total_food_items = mysqli_fetch_assoc(mysqli_query($conn, $food_query))['total'];

// Pending orders
$pending_query = "SELECT COUNT(*) as total FROM orders WHERE order_status = 'pending'";
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, $pending_query))['total'];

// Today's orders
$today_query = "SELECT COUNT(*) as total, SUM(total_amount) as revenue FROM orders WHERE DATE(order_date) = CURDATE()";
$today_data = mysqli_fetch_assoc(mysqli_query($conn, $today_query));
$today_orders = $today_data['total'] ?? 0;
$today_revenue = $today_data['revenue'] ?? 0;

// Recent orders
$recent_orders_query = "SELECT o.order_id, o.order_number, o.total_amount, o.order_status, o.order_date, u.full_name 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.user_id 
                        ORDER BY o.order_date DESC 
                        LIMIT 10";
$recent_orders = mysqli_query($conn, $recent_orders_query);

// Popular items
$popular_query = "SELECT f.food_name, c.category_name, COUNT(oi.order_item_id) as order_count, SUM(oi.quantity) as total_qty
                  FROM order_items oi
                  JOIN food_items f ON oi.food_id = f.food_id
                  JOIN categories c ON f.category_id = c.category_id
                  GROUP BY f.food_id, f.food_name, c.category_name
                  ORDER BY order_count DESC
                  LIMIT 5";
$popular_items = mysqli_query($conn, $popular_query);

// Order status distribution
$status_query = "SELECT order_status, COUNT(*) as count FROM orders GROUP BY order_status";
$status_result = mysqli_query($conn, $status_query);
$status_data = [];
while ($row = mysqli_fetch_assoc($status_result)) {
    $status_data[$row['order_status']] = $row['count'];
}
?>

<!-- Admin Layout with Sidebar -->
<div class="flex h-screen bg-gray-50 overflow-hidden">
    
    <!-- Sidebar -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-gray-900 to-gray-800 shadow-2xl transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">
        
        <!-- Sidebar Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-2 rounded-lg">
                    <i class="fas fa-utensils text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-white font-bold text-lg">Admin Panel</h2>
                    <p class="text-gray-400 text-xs">Management</p>
                </div>
            </div>
            <button id="sidebar-close" class="lg:hidden text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Admin Profile -->
        <div class="px-6 py-4 border-b border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white font-semibold text-sm truncate"><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                    <p class="text-gray-400 text-xs">Administrator</p>
                </div>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="px-3 py-4 space-y-1 overflow-y-auto" style="max-height: calc(100vh - 200px);">
            
            <!-- Dashboard -->
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php"
               class="flex items-center px-4 py-3 text-white bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg shadow-lg group">
                <i class="fas fa-home text-lg w-6"></i>
                <span class="ml-3 font-medium">Dashboard</span>
            </a>
            
            <!-- Orders -->
            <a href="<?php echo SITE_URL; ?>/admin/manage_orders.php"
               class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition group">
                <i class="fas fa-clipboard-list text-lg w-6"></i>
                <span class="ml-3 font-medium">Orders</span>
                <?php if ($pending_orders > 0): ?>
                <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full"><?php echo $pending_orders; ?></span>
                <?php endif; ?>
            </a>
            
            <!-- Menu Management -->
            <a href="<?php echo SITE_URL; ?>/admin/manage_food.php"
               class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition group">
                <i class="fas fa-utensils text-lg w-6"></i>
                <span class="ml-3 font-medium">Menu Items</span>
            </a>
            
            <!-- Categories -->
            <a href="<?php echo SITE_URL; ?>/admin/manage_categories.php"
               class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition group">
                <i class="fas fa-tags text-lg w-6"></i>
                <span class="ml-3 font-medium">Categories</span>
            </a>
            
            <!-- Users -->
            <a href="<?php echo SITE_URL; ?>/admin/manage_users.php"
               class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition group">
                <i class="fas fa-users text-lg w-6"></i>
                <span class="ml-3 font-medium">Customers</span>
                <span class="ml-auto text-xs text-gray-400"><?php echo $total_customers; ?></span>
            </a>
            
            <!-- Reports -->
            <a href="<?php echo SITE_URL; ?>/admin/reports.php"
               class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition group">
                <i class="fas fa-chart-line text-lg w-6"></i>
                <span class="ml-3 font-medium">Reports</span>
            </a>
            
            <!-- Messages -->
            <a href="<?php echo SITE_URL; ?>/admin/messages.php"
               class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition group">
                <i class="fas fa-envelope text-lg w-6"></i>
                <span class="ml-3 font-medium">Messages</span>
            </a>
            
            <!-- Settings -->
            <a href="<?php echo SITE_URL; ?>/admin/settings.php"
               class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition group">
                <i class="fas fa-cog text-lg w-6"></i>
                <span class="ml-3 font-medium">Settings</span>
            </a>
            
            <!-- Divider -->
            <div class="border-t border-gray-700 my-4"></div>
            
            <!-- View Website -->
            <a href="<?php echo SITE_URL; ?>/index.php"
               class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition group">
                <i class="fas fa-globe text-lg w-6"></i>
                <span class="ml-3 font-medium">View Website</span>
                <i class="fas fa-external-link-alt text-xs ml-auto"></i>
            </a>
            
            <!-- Logout -->
            <a href="<?php echo SITE_URL; ?>/auth/logout.php"
               class="flex items-center px-4 py-3 text-red-400 hover:bg-red-900 hover:bg-opacity-20 rounded-lg transition group">
                <i class="fas fa-sign-out-alt text-lg w-6"></i>
                <span class="ml-3 font-medium">Logout</span>
            </a>
            
        </nav>
        
    </aside>
    
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>
    
    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Top Header -->
        <header class="bg-white shadow-md z-10">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center">
                    <button id="sidebar-toggle" class="lg:hidden text-gray-600 hover:text-gray-900 mr-4">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <div>
                        <h1 class="font-heading font-bold text-2xl text-gray-900">Dashboard</h1>
                        <p class="text-gray-600 text-sm">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center text-sm text-gray-600">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <?php echo date('l, F j, Y'); ?>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
        
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Total Orders -->
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-1">Total Orders</p>
                        <h3 class="text-3xl font-bold text-gray-900"><?php echo number_format($total_orders); ?></h3>
                        <p class="text-sm text-blue-600 mt-2">
                            <i class="fas fa-arrow-up mr-1"></i>
                            <?php echo $today_orders; ?> today
                        </p>
                    </div>
                    <div class="bg-blue-100 p-4 rounded-full">
                        <i class="fas fa-shopping-bag text-blue-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total Revenue -->
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-1">Total Revenue</p>
                        <h3 class="text-3xl font-bold text-gray-900"><?php echo format_currency($total_revenue); ?></h3>
                        <p class="text-sm text-green-600 mt-2">
                            <i class="fas fa-arrow-up mr-1"></i>
                            <?php echo format_currency($today_revenue); ?> today
                        </p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-full">
                        <i class="fas fa-peso-sign text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total Customers -->
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-1">Total Customers</p>
                        <h3 class="text-3xl font-bold text-gray-900"><?php echo number_format($total_customers); ?></h3>
                        <p class="text-sm text-purple-600 mt-2">
                            <i class="fas fa-users mr-1"></i>
                            Registered users
                        </p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-full">
                        <i class="fas fa-users text-purple-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Pending Orders -->
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-1">Pending Orders</p>
                        <h3 class="text-3xl font-bold text-gray-900"><?php echo number_format($pending_orders); ?></h3>
                        <p class="text-sm text-amber-600 mt-2">
                            <i class="fas fa-clock mr-1"></i>
                            Need attention
                        </p>
                    </div>
                    <div class="bg-amber-100 p-4 rounded-full">
                        <i class="fas fa-exclamation-triangle text-amber-600 text-2xl"></i>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Quick Actions -->
        <div class="grid md:grid-cols-4 gap-4 mb-8">
            <a href="<?php echo SITE_URL; ?>/admin/manage_orders.php" 
               class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white p-6 rounded-xl shadow-md transition transform hover:scale-105 text-center">
                <i class="fas fa-clipboard-list text-3xl mb-3"></i>
                <div class="font-semibold">Manage Orders</div>
            </a>
            
            <a href="<?php echo SITE_URL; ?>/admin/manage_food.php" 
               class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-6 rounded-xl shadow-md transition transform hover:scale-105 text-center">
                <i class="fas fa-utensils text-3xl mb-3"></i>
                <div class="font-semibold">Manage Menu</div>
            </a>
            
            <a href="<?php echo SITE_URL; ?>/admin/manage_users.php" 
               class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white p-6 rounded-xl shadow-md transition transform hover:scale-105 text-center">
                <i class="fas fa-users text-3xl mb-3"></i>
                <div class="font-semibold">Manage Users</div>
            </a>
            
            <a href="<?php echo SITE_URL; ?>/admin/reports.php" 
               class="bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white p-6 rounded-xl shadow-md transition transform hover:scale-105 text-center">
                <i class="fas fa-chart-bar text-3xl mb-3"></i>
                <div class="font-semibold">View Reports</div>
            </a>
        </div>
        
        <div class="grid lg:grid-cols-3 gap-8">
            
            <!-- Recent Orders -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                        <h2 class="font-heading font-bold text-xl text-white">
                            <i class="fas fa-clock mr-2"></i>
                            Recent Orders
                        </h2>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-blue-600">
                                        <?php echo htmlspecialchars($order['order_number']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <?php echo htmlspecialchars($order['full_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                        <?php echo format_currency($order['total_amount']); ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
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
                                        <span class="<?php echo $status_class; ?> px-3 py-1 rounded-full text-xs font-semibold capitalize">
                                            <?php echo str_replace('_', ' ', $order['order_status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?php echo time_ago($order['order_date']); ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <a href="<?php echo SITE_URL; ?>/admin/manage_orders.php" 
                           class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                            View All Orders <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Popular Items -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
                    <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-6 py-4">
                        <h2 class="font-heading font-bold text-xl text-white">
                            <i class="fas fa-fire mr-2"></i>
                            Popular Items
                        </h2>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        <?php 
                        $rank = 1;
                        while ($item = mysqli_fetch_assoc($popular_items)): 
                        ?>
                        <div class="flex items-center gap-4">
                            <div class="bg-amber-100 text-amber-600 font-bold w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                                <?php echo $rank++; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-gray-900 truncate">
                                    <?php echo htmlspecialchars($item['food_name']); ?>
                                </div>
                                <div class="text-xs text-gray-600">
                                    <?php echo htmlspecialchars($item['category_name']); ?>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold text-gray-900"><?php echo $item['order_count']; ?></div>
                                <div class="text-xs text-gray-500">orders</div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                
                <!-- Order Status Distribution -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-6 py-4">
                        <h2 class="font-heading font-bold text-xl text-white">
                            <i class="fas fa-chart-pie mr-2"></i>
                            Order Status
                        </h2>
                    </div>
                    
                    <div class="p-6 space-y-3">
                        <?php
                        $status_display = [
                            'pending' => ['label' => 'Pending', 'color' => 'bg-yellow-500'],
                            'confirmed' => ['label' => 'Confirmed', 'color' => 'bg-blue-500'],
                            'preparing' => ['label' => 'Preparing', 'color' => 'bg-purple-500'],
                            'out_for_delivery' => ['label' => 'Out for Delivery', 'color' => 'bg-indigo-500'],
                            'delivered' => ['label' => 'Delivered', 'color' => 'bg-green-500'],
                            'cancelled' => ['label' => 'Cancelled', 'color' => 'bg-red-500']
                        ];
                        
                        foreach ($status_display as $status => $info):
                            $count = $status_data[$status] ?? 0;
                            $percentage = $total_orders > 0 ? ($count / $total_orders) * 100 : 0;
                        ?>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700"><?php echo $info['label']; ?></span>
                                <span class="text-sm font-semibold text-gray-900"><?php echo $count; ?></span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="<?php echo $info['color']; ?> h-2 rounded-full transition-all duration-500" 
                                     style="width: <?php echo $percentage; ?>%"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
        </div>
        
        </main>
        
    </div>
    
</div>

<!-- Sidebar Toggle Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('admin-sidebar');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebarClose = document.getElementById('sidebar-close');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    
    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        sidebarOverlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        sidebarOverlay.classList.add('hidden');
        document.body.style.overflow = '';
    }
    
    sidebarToggle?.addEventListener('click', openSidebar);
    sidebarClose?.addEventListener('click', closeSidebar);
    sidebarOverlay?.addEventListener('click', closeSidebar);
    
    // Close sidebar on window resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            closeSidebar();
        }
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>