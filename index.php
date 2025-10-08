<?php
/**
 * Landing Page / Home Page
 * Main entry point with hero, categories, and featured items
 */

$page_title = "Home";
require_once __DIR__ . '/includes/header.php';

// Fetch featured food items
$featured_query = "SELECT f.*, c.category_name 
                   FROM food_items f 
                   JOIN categories c ON f.category_id = c.category_id 
                   WHERE f.is_featured = 1 AND f.is_available = 1 
                   ORDER BY f.created_at DESC 
                   LIMIT 6";
$featured_result = mysqli_query($conn, $featured_query);

// Fetch categories
$categories_query = "SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order ASC LIMIT 6";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-amber-500 via-orange-500 to-red-500 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute transform rotate-45 -left-20 top-20 w-64 h-64 bg-white rounded-full"></div>
        <div class="absolute transform -rotate-45 right-20 bottom-20 w-96 h-96 bg-white rounded-full"></div>
    </div>
    
    <div class="container mx-auto px-4 py-20 md:py-32 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            
            <!-- Left Content -->
            <div class="text-white space-y-6">
                <div class="inline-block">
                    <span class="bg-white bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-medium">
                        🎉 Fast Delivery • Fresh Food • Great Taste
                    </span>
                </div>
                
                <h1 class="font-heading font-bold text-5xl md:text-6xl leading-tight">
                    Delicious Food<br>
                    <span class="text-yellow-200">Delivered</span> to<br>
                    Your Door
                </h1>
                
                <p class="text-xl text-white text-opacity-90">
                    Order your favorite meals from the best restaurants in town. Fast, convenient, and always fresh!
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                       class="bg-white text-amber-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105 text-center shadow-xl">
                        <i class="fas fa-utensils mr-2"></i>Order Now
                    </a>
                    <a href="<?php echo SITE_URL; ?>/about.php" 
                       class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-amber-600 px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105 text-center">
                        <i class="fas fa-info-circle mr-2"></i>Learn More
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold">1000+</div>
                        <div class="text-sm text-white text-opacity-80">Happy Customers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">50+</div>
                        <div class="text-sm text-white text-opacity-80">Menu Items</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold">4.8★</div>
                        <div class="text-sm text-white text-opacity-80">Rating</div>
                    </div>
                </div>
            </div>
            
            <!-- Right Content - Image -->
            <div class="relative hidden md:block">
                <div class="relative z-10">
                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&h=600&fit=crop" 
                         alt="Delicious Food" 
                         class="rounded-3xl shadow-2xl transform hover:scale-105 transition duration-500">
                </div>
                <!-- Decorative elements -->
                <div class="absolute -top-8 -right-8 w-32 h-32 bg-yellow-300 rounded-full opacity-50 animate-pulse"></div>
                <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-red-300 rounded-full opacity-50 animate-pulse delay-1000"></div>
            </div>
            
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="font-heading font-bold text-4xl text-gray-900 mb-3">
                Browse by <span class="text-amber-600">Category</span>
            </h2>
            <p class="text-gray-600 text-lg">Choose from our delicious food categories</p>
        </div>
        
        <!-- Categories Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <?php while ($category = mysqli_fetch_assoc($categories_result)): ?>
            <a href="<?php echo SITE_URL; ?>/customer/menu.php?category=<?php echo urlencode($category['category_name']); ?>" 
               class="group bg-gradient-to-br from-gray-50 to-gray-100 hover:from-amber-50 hover:to-orange-50 p-6 rounded-2xl text-center transition transform hover:scale-105 hover:shadow-lg">
                <div class="bg-gradient-to-br from-amber-400 to-orange-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                    <i class="fas <?php 
                        echo $category['category_name'] === 'Burgers' ? 'fa-hamburger' :
                            ($category['category_name'] === 'Pizza' ? 'fa-pizza-slice' :
                            ($category['category_name'] === 'Pasta' ? 'fa-bowl-food' :
                            ($category['category_name'] === 'Drinks' ? 'fa-glass-water' :
                            ($category['category_name'] === 'Desserts' ? 'fa-ice-cream' : 'fa-utensils'))));
                    ?> text-white text-3xl"></i>
                </div>
                <h3 class="font-heading font-semibold text-lg text-gray-800 group-hover:text-amber-600 transition">
                    <?php echo htmlspecialchars($category['category_name']); ?>
                </h3>
            </a>
            <?php endwhile; ?>
        </div>
        
    </div>
</section>

<!-- Featured/Popular Items Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        
        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="font-heading font-bold text-4xl text-gray-900 mb-3">
                Our <span class="text-amber-600">Popular</span> Dishes
            </h2>
            <p class="text-gray-600 text-lg">Try our most loved meals</p>
        </div>
        
        <!-- Food Items Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ($food = mysqli_fetch_assoc($featured_result)): ?>
            <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition overflow-hidden group">
                <!-- Image -->
                <div class="relative h-64 overflow-hidden bg-gray-200">
                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=300&fit=crop" 
                         alt="<?php echo htmlspecialchars($food['food_name']); ?>"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="bg-amber-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <?php echo htmlspecialchars($food['category_name']); ?>
                        </span>
                    </div>
                    <?php if ($food['is_featured']): ?>
                    <div class="absolute top-4 right-4">
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-star mr-1"></i>Featured
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">
                        <?php echo htmlspecialchars($food['food_name']); ?>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        <?php echo htmlspecialchars($food['description']); ?>
                    </p>
                    
                    <!-- Price and Action -->
                    <div class="flex items-center justify-between">
                        <div class="text-2xl font-bold text-amber-600">
                            <?php echo format_currency($food['price']); ?>
                        </div>
                        <?php if (is_logged_in() && !is_admin()): ?>
                        <button onclick="addToCart(<?php echo $food['food_id']; ?>)" 
                                class="bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white px-6 py-2 rounded-lg font-semibold transition transform hover:scale-105">
                            <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                        </button>
                        <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" 
                           class="bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white px-6 py-2 rounded-lg font-semibold transition transform hover:scale-105">
                            <i class="fas fa-shopping-cart mr-2"></i>Order Now
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
               class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-8 py-3 rounded-lg font-semibold text-lg transition transform hover:scale-105">
                View Full Menu <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8">
            
            <div class="text-center p-8 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 hover:shadow-lg transition">
                <div class="bg-gradient-to-br from-amber-400 to-orange-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shipping-fast text-white text-3xl"></i>
                </div>
                <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Fast Delivery</h3>
                <p class="text-gray-600">Get your food delivered within 30-45 minutes</p>
            </div>
            
            <div class="text-center p-8 rounded-2xl bg-gradient-to-br from-green-50 to-emerald-50 hover:shadow-lg transition">
                <div class="bg-gradient-to-br from-green-400 to-emerald-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-white text-3xl"></i>
                </div>
                <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Fresh Ingredients</h3>
                <p class="text-gray-600">We use only the freshest and highest quality ingredients</p>
            </div>
            
            <div class="text-center p-8 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 hover:shadow-lg transition">
                <div class="bg-gradient-to-br from-blue-400 to-indigo-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-white text-3xl"></i>
                </div>
                <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Secure Payment</h3>
                <p class="text-gray-600">Multiple payment options with secure transactions</p>
            </div>
            
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-amber-500 to-orange-600">
    <div class="container mx-auto px-4 text-center text-white">
        <h2 class="font-heading font-bold text-4xl mb-4">Ready to Order?</h2>
        <p class="text-xl mb-8 text-white text-opacity-90">Sign up now and get your first order discount!</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <?php if (!is_logged_in()): ?>
            <a href="<?php echo SITE_URL; ?>/auth/register.php" 
               class="bg-white text-amber-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105 shadow-xl">
                <i class="fas fa-user-plus mr-2"></i>Sign Up Now
            </a>
            <?php else: ?>
            <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
               class="bg-white text-amber-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105 shadow-xl">
                <i class="fas fa-utensils mr-2"></i>Start Ordering
            </a>
            <?php endif; ?>
            <a href="<?php echo SITE_URL; ?>/contact.php" 
               class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-amber-600 px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105">
                <i class="fas fa-envelope mr-2"></i>Contact Us
            </a>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>