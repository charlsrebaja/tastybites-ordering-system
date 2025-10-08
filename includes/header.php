<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TastyBites - Order delicious food online with fast delivery">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME . ' - Online Food Ordering'; ?></title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Custom color palette */
        :root {
            --primary: #f59e0b; /* amber-500 */
            --primary-dark: #d97706; /* amber-600 */
            --secondary: #ef4444; /* red-500 */
        }
        
        /* Custom animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-slide-down {
            animation: slideDown 0.3s ease-out;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #f59e0b;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #d97706;
        }
    </style>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#f59e0b',
                        'primary-dark': '#d97706',
                        secondary: '#ef4444',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    
    <!-- Flash Messages -->
    <?php
    $flash = get_flash_message();
    if ($flash):
    ?>
    <div id="flash-message" class="fixed top-4 right-4 z-50 animate-slide-down">
        <div class="flex items-center gap-3 px-6 py-4 rounded-lg shadow-lg <?php 
            echo $flash['type'] === 'success' ? 'bg-green-500' : 
                ($flash['type'] === 'error' ? 'bg-red-500' : 
                ($flash['type'] === 'warning' ? 'bg-yellow-500' : 'bg-blue-500')); 
        ?> text-white max-w-md">
            <i class="fas <?php 
                echo $flash['type'] === 'success' ? 'fa-check-circle' : 
                    ($flash['type'] === 'error' ? 'fa-exclamation-circle' : 
                    ($flash['type'] === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle')); 
            ?> text-xl"></i>
            <p class="font-medium"><?php echo htmlspecialchars($flash['message']); ?></p>
            <button onclick="document.getElementById('flash-message').remove()" class="ml-4 hover:opacity-80">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <script>
        // Auto dismiss flash message after 5 seconds
        setTimeout(() => {
            const flashMsg = document.getElementById('flash-message');
            if (flashMsg) {
                flashMsg.style.opacity = '0';
                flashMsg.style.transition = 'opacity 0.5s';
                setTimeout(() => flashMsg.remove(), 500);
            }
        }, 5000);
    </script>
    <?php endif; ?>
    
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md sticky top-0 z-40">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="flex items-center space-x-2">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-2 rounded-lg">
                            <i class="fas fa-utensils text-white text-xl"></i>
                        </div>
                        <span class="font-heading font-bold text-2xl text-gray-800"><?php echo SITE_NAME; ?></span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo SITE_URL; ?>/index.php" 
                       class="text-gray-700 hover:text-amber-600 font-medium transition <?php echo $current_page === 'index.php' ? 'text-amber-600' : ''; ?>">
                        Home
                    </a>
                    <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                       class="text-gray-700 hover:text-amber-600 font-medium transition <?php echo $current_page === 'menu.php' ? 'text-amber-600' : ''; ?>">
                        Menu
                    </a>
                    <a href="<?php echo SITE_URL; ?>/about.php" 
                       class="text-gray-700 hover:text-amber-600 font-medium transition <?php echo $current_page === 'about.php' ? 'text-amber-600' : ''; ?>">
                        About
                    </a>
                    <a href="<?php echo SITE_URL; ?>/contact.php" 
                       class="text-gray-700 hover:text-amber-600 font-medium transition <?php echo $current_page === 'contact.php' ? 'text-amber-600' : ''; ?>">
                        Contact
                    </a>
                </div>
                
                <!-- Right Side Navigation -->
                <div class="flex items-center space-x-4">
                    
                    <?php if (is_logged_in()): ?>
                        
                        <!-- Cart Icon (for customers only) -->
                        <?php if (!is_admin()): ?>
                        <a href="<?php echo SITE_URL; ?>/customer/cart.php" class="relative text-gray-700 hover:text-amber-600 transition">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                0
                            </span>
                        </a>
                        <?php endif; ?>
                        
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-amber-600 transition">
                                <i class="fas fa-user-circle text-2xl"></i>
                                <span class="hidden md:block font-medium"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            
                            <div x-show="open" 
                                 @click.away="open = false"
                                 x-transition
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2">
                                <?php if (is_admin()): ?>
                                    <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" 
                                       class="block px-4 py-2 text-gray-700 hover:bg-amber-50 hover:text-amber-600 transition">
                                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo SITE_URL; ?>/customer/orders.php" 
                                       class="block px-4 py-2 text-gray-700 hover:bg-amber-50 hover:text-amber-600 transition">
                                        <i class="fas fa-receipt mr-2"></i> My Orders
                                    </a>
                                    <a href="<?php echo SITE_URL; ?>/customer/profile.php"
                                       class="block px-4 py-2 text-gray-700 hover:bg-amber-50 hover:text-amber-600 transition">
                                        <i class="fas fa-user mr-2"></i> Profile
                                    </a>
                                    <a href="<?php echo SITE_URL; ?>/customer/delete_account.php"
                                       class="block px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                        <i class="fas fa-user-times mr-2"></i> Delete Account
                                    </a>
                                <?php endif; ?>
                                <hr class="my-2">
                                <a href="<?php echo SITE_URL; ?>/auth/logout.php" 
                                   class="block px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </a>
                            </div>
                        </div>
                        
                    <?php else: ?>
                        
                        <!-- Login/Register Buttons -->
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" 
                           class="hidden md:block text-gray-700 hover:text-amber-600 font-medium transition">
                            Login
                        </a>
                        <a href="<?php echo SITE_URL; ?>/auth/register.php" 
                           class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-2 rounded-lg font-medium transition">
                            Sign Up
                        </a>
                        
                    <?php endif; ?>
                    
                    <!-- Mobile Menu Toggle -->
                    <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-amber-600">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="container mx-auto px-4 py-4 space-y-2">
                <a href="<?php echo SITE_URL; ?>/index.php" 
                   class="block py-2 text-gray-700 hover:text-amber-600 font-medium transition <?php echo $current_page === 'index.php' ? 'text-amber-600' : ''; ?>">
                    Home
                </a>
                <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                   class="block py-2 text-gray-700 hover:text-amber-600 font-medium transition <?php echo $current_page === 'menu.php' ? 'text-amber-600' : ''; ?>">
                    Menu
                </a>
                <a href="<?php echo SITE_URL; ?>/about.php" 
                   class="block py-2 text-gray-700 hover:text-amber-600 font-medium transition <?php echo $current_page === 'about.php' ? 'text-amber-600' : ''; ?>">
                    About
                </a>
                <a href="<?php echo SITE_URL; ?>/contact.php" 
                   class="block py-2 text-gray-700 hover:text-amber-600 font-medium transition <?php echo $current_page === 'contact.php' ? 'text-amber-600' : ''; ?>">
                    Contact
                </a>
                <?php if (!is_logged_in()): ?>
                <a href="<?php echo SITE_URL; ?>/auth/login.php" 
                   class="block py-2 text-gray-700 hover:text-amber-600 font-medium transition">
                    Login
                </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <!-- Alpine.js for dropdown functionality -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
        
        // Update cart count
        function updateCartCount() {
            fetch('<?php echo SITE_URL; ?>/api/get_cart_count.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('cart-count').textContent = data.count;
                    }
                })
                .catch(error => console.error('Error:', error));
        }
        
        // Update cart count on page load
        <?php if (is_logged_in() && !is_admin()): ?>
        updateCartCount();
        <?php endif; ?>
    </script>
    
    <!-- Main Content -->
    <main>