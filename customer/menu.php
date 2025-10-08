<?php
/**
 * Customer Menu Page
 * Browse all available food items with filters
 */

$page_title = "Our Menu";
require_once __DIR__ . '/../includes/header.php';

// Get filter parameters
$category_filter = $_GET['category'] ?? '';
$search_query = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort_by = $_GET['sort'] ?? 'newest';

// Build query
$query = "SELECT f.*, c.category_name 
          FROM food_items f 
          JOIN categories c ON f.category_id = c.category_id 
          WHERE f.is_available = 1";

$params = [];
$types = '';

// Category filter
if (!empty($category_filter)) {
    $query .= " AND c.category_name = ?";
    $params[] = $category_filter;
    $types .= 's';
}

// Search filter
if (!empty($search_query)) {
    $query .= " AND (f.food_name LIKE ? OR f.description LIKE ?)";
    $search_param = "%$search_query%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

// Price filter
if (!empty($min_price) && is_numeric($min_price)) {
    $query .= " AND f.price >= ?";
    $params[] = floatval($min_price);
    $types .= 'd';
}
if (!empty($max_price) && is_numeric($max_price)) {
    $query .= " AND f.price <= ?";
    $params[] = floatval($max_price);
    $types .= 'd';
}

// Sorting
switch ($sort_by) {
    case 'price_low':
        $query .= " ORDER BY f.price ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY f.price DESC";
        break;
    case 'name':
        $query .= " ORDER BY f.food_name ASC";
        break;
    case 'newest':
    default:
        $query .= " ORDER BY f.created_at DESC";
        break;
}

// Prepare and execute statement
if (!empty($params)) {
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, $query);
}

// Get all categories for filter
$categories_query = "SELECT DISTINCT category_name FROM categories WHERE is_active = 1 ORDER BY category_name";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="font-heading font-bold text-4xl md:text-5xl text-white mb-4">Our Menu</h1>
        <p class="text-white text-lg text-opacity-90">Browse our delicious selection of food items</p>
    </div>
</div>

<!-- Menu Section -->
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        
        <div class="lg:grid lg:grid-cols-4 lg:gap-8">
            
            <!-- Sidebar Filters -->
            <div class="lg:col-span-1 mb-8 lg:mb-0">
                <div class="bg-white rounded-2xl shadow-md p-6 sticky top-24">
                    
                    <h2 class="font-heading font-bold text-xl text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-filter text-amber-600 mr-2"></i>
                        Filters
                    </h2>
                    
                    <form method="GET" action="" id="filter-form">
                        
                        <!-- Search -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-search text-gray-400 mr-2"></i>Search
                            </label>
                            <input type="text" 
                                   name="search" 
                                   value="<?php echo htmlspecialchars($search_query); ?>"
                                   placeholder="Search food items..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                        </div>
                        
                        <!-- Categories -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-list text-gray-400 mr-2"></i>Category
                            </label>
                            <select name="category" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                                <option value="">All Categories</option>
                                <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                                <option value="<?php echo htmlspecialchars($cat['category_name']); ?>"
                                        <?php echo $category_filter === $cat['category_name'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-peso-sign text-gray-400 mr-2"></i>Price Range
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" 
                                       name="min_price" 
                                       value="<?php echo htmlspecialchars($min_price); ?>"
                                       placeholder="Min"
                                       min="0"
                                       step="10"
                                       class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition text-sm">
                                <input type="number" 
                                       name="max_price" 
                                       value="<?php echo htmlspecialchars($max_price); ?>"
                                       placeholder="Max"
                                       min="0"
                                       step="10"
                                       class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition text-sm">
                            </div>
                        </div>
                        
                        <!-- Sort By -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-sort text-gray-400 mr-2"></i>Sort By
                            </label>
                            <select name="sort" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                                <option value="newest" <?php echo $sort_by === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="price_low" <?php echo $sort_by === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort_by === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="name" <?php echo $sort_by === 'name' ? 'selected' : ''; ?>>Name: A-Z</option>
                            </select>
                        </div>
                        
                        <!-- Filter Buttons -->
                        <div class="flex gap-2">
                            <button type="submit" 
                                    class="flex-1 bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg font-medium transition">
                                <i class="fas fa-check mr-2"></i>Apply
                            </button>
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                               class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium transition text-center">
                                <i class="fas fa-times mr-2"></i>Clear
                            </a>
                        </div>
                        
                    </form>
                    
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="lg:col-span-3">
                
                <!-- Active Filters Display -->
                <?php if (!empty($category_filter) || !empty($search_query) || !empty($min_price) || !empty($max_price)): ?>
                <div class="mb-6 flex flex-wrap gap-2 items-center">
                    <span class="text-sm text-gray-600 font-medium">Active filters:</span>
                    <?php if (!empty($category_filter)): ?>
                    <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium">
                        <?php echo htmlspecialchars($category_filter); ?>
                        <a href="?<?php echo http_build_query(array_diff_key($_GET, ['category' => ''])); ?>" 
                           class="ml-2 hover:text-amber-900">×</a>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($search_query)): ?>
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                        Search: "<?php echo htmlspecialchars($search_query); ?>"
                        <a href="?<?php echo http_build_query(array_diff_key($_GET, ['search' => ''])); ?>" 
                           class="ml-2 hover:text-blue-900">×</a>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($min_price) || !empty($max_price)): ?>
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                        Price: <?php echo !empty($min_price) ? '₱' . $min_price : '₱0'; ?> - 
                        <?php echo !empty($max_price) ? '₱' . $max_price : '∞'; ?>
                        <a href="?<?php echo http_build_query(array_diff_key($_GET, ['min_price' => '', 'max_price' => ''])); ?>" 
                           class="ml-2 hover:text-green-900">×</a>
                    </span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- Food Items Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <?php
                    $count = 0;
                    while ($food = mysqli_fetch_assoc($result)):
                        $count++;
                    ?>
                    
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition overflow-hidden group">
                        
                        <!-- Image -->
                        <div class="relative h-48 overflow-hidden bg-gray-200">
                            <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=300&fit=crop" 
                                 alt="<?php echo htmlspecialchars($food['food_name']); ?>"
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute top-3 left-3">
                                <span class="bg-amber-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <?php echo htmlspecialchars($food['category_name']); ?>
                                </span>
                            </div>
                            <?php if ($food['is_featured']): ?>
                            <div class="absolute top-3 right-3">
                                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-star"></i>
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Content -->
                        <div class="p-5">
                            <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">
                                <?php echo htmlspecialchars($food['food_name']); ?>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                <?php echo htmlspecialchars($food['description']); ?>
                            </p>
                            
                            <!-- Preparation Time -->
                            <div class="flex items-center text-xs text-gray-500 mb-4">
                                <i class="fas fa-clock mr-1"></i>
                                <span><?php echo $food['preparation_time']; ?> mins</span>
                            </div>
                            
                            <!-- Price and Action -->
                            <div class="flex items-center justify-between">
                                <div class="text-2xl font-bold text-amber-600">
                                    <?php echo format_currency($food['price']); ?>
                                </div>
                                <?php if (is_logged_in() && !is_admin()): ?>
                                <button onclick="addToCart(<?php echo $food['food_id']; ?>)" 
                                        class="bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white px-4 py-2 rounded-lg font-semibold text-sm transition transform hover:scale-105">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <?php else: ?>
                                <a href="<?php echo SITE_URL; ?>/auth/login.php" 
                                   class="bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white px-4 py-2 rounded-lg font-semibold text-sm transition transform hover:scale-105">
                                    Login
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                    </div>
                    
                    <?php endwhile; ?>
                    
                </div>
                
                <!-- No Results -->
                <?php if ($count === 0): ?>
                <div class="text-center py-16">
                    <div class="text-gray-400 mb-4">
                        <i class="fas fa-search text-6xl"></i>
                    </div>
                    <h3 class="font-heading font-bold text-2xl text-gray-900 mb-2">No items found</h3>
                    <p class="text-gray-600 mb-6">Try adjusting your filters or search terms</p>
                    <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                       class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        View All Items
                    </a>
                </div>
                <?php endif; ?>
                
            </div>
            
        </div>
        
    </div>
</section>

<script>
// Add to cart function
function addToCart(foodId) {
    fetch('<?php echo SITE_URL; ?>/api/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            food_id: foodId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count
            updateCartCount();
            // Show success message
            showToast('success', 'Item added to cart!');
        } else {
            showToast('error', data.message || 'Failed to add item to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', 'An error occurred');
    });
}

// Show toast notification
function showToast(type, message) {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg text-white ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } animate-slide-down`;
    toast.innerHTML = `
        <div class="flex items-center gap-3">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} text-xl"></i>
            <p class="font-medium">${message}</p>
        </div>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.5s';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>