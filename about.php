<?php
/**
 * About Us Page
 * Information about the restaurant and services
 */

$page_title = "About Us";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-600 py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="font-heading font-bold text-4xl md:text-6xl text-white mb-4">About TastyBites</h1>
        <p class="text-white text-xl text-opacity-90 max-w-2xl mx-auto">
            Bringing delicious food to your doorstep since 2020
        </p>
    </div>
</div>

<!-- About Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            <!-- Our Story -->
            <div class="mb-16">
                <div class="text-center mb-8">
                    <h2 class="font-heading font-bold text-4xl text-gray-900 mb-4">
                        Our <span class="text-amber-600">Story</span>
                    </h2>
                    <div class="w-24 h-1 bg-amber-500 mx-auto"></div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=600&h=400&fit=crop" 
                             alt="Our Restaurant" 
                             class="rounded-2xl shadow-xl">
                    </div>
                    <div class="space-y-4 text-gray-700 leading-relaxed">
                        <p>
                            Founded in 2020, <strong class="text-amber-600">TastyBites</strong> started with a simple mission: 
                            to deliver fresh, delicious, and high-quality food right to your doorstep.
                        </p>
                        <p>
                            What began as a small family kitchen has grown into one of the most trusted food delivery 
                            services in Metro Manila. We believe that great food should be accessible to everyone, 
                            anytime, anywhere.
                        </p>
                        <p>
                            Today, we serve thousands of happy customers daily, offering a diverse menu that caters 
                            to every taste and craving. From classic comfort food to innovative culinary creations, 
                            we're committed to excellence in every bite.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Mission & Vision -->
            <div class="grid md:grid-cols-2 gap-8 mb-16">
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-8 text-center">
                    <div class="bg-amber-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bullseye text-white text-3xl"></i>
                    </div>
                    <h3 class="font-heading font-bold text-2xl text-gray-900 mb-4">Our Mission</h3>
                    <p class="text-gray-700 leading-relaxed">
                        To provide exceptional food experiences by delivering fresh, delicious meals with 
                        outstanding service, making every customer's dining moment special and memorable.
                    </p>
                </div>
                
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-8 text-center">
                    <div class="bg-blue-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-eye text-white text-3xl"></i>
                    </div>
                    <h3 class="font-heading font-bold text-2xl text-gray-900 mb-4">Our Vision</h3>
                    <p class="text-gray-700 leading-relaxed">
                        To become the leading food delivery service in the Philippines, known for quality, 
                        reliability, and innovation, while supporting local food culture and sustainability.
                    </p>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="font-heading font-bold text-4xl text-gray-900 mb-4">
                Our <span class="text-amber-600">Core Values</span>
            </h2>
            <p class="text-gray-600 text-lg">The principles that guide everything we do</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-xl transition">
                <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-red-500 text-2xl"></i>
                </div>
                <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">Quality First</h3>
                <p class="text-gray-600 text-sm">We never compromise on the quality of our ingredients and preparation</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-xl transition">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-green-500 text-2xl"></i>
                </div>
                <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">Freshness</h3>
                <p class="text-gray-600 text-sm">Fresh ingredients sourced daily to ensure the best taste and nutrition</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-xl transition">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shipping-fast text-blue-500 text-2xl"></i>
                </div>
                <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">Fast Delivery</h3>
                <p class="text-gray-600 text-sm">Efficient delivery system ensuring your food arrives hot and fresh</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-xl transition">
                <div class="bg-amber-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-smile text-amber-500 text-2xl"></i>
                </div>
                <h3 class="font-heading font-bold text-lg text-gray-900 mb-2">Customer First</h3>
                <p class="text-gray-600 text-sm">Your satisfaction is our priority, always listening to your feedback</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="font-heading font-bold text-4xl text-gray-900 mb-4">
                Why Choose <span class="text-amber-600">TastyBites?</span>
            </h2>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="text-center">
                <div class="bg-gradient-to-br from-amber-400 to-orange-500 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-award text-white text-4xl"></i>
                </div>
                <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Award-Winning</h3>
                <p class="text-gray-600">Recognized for excellence in food quality and customer service</p>
            </div>
            
            <div class="text-center">
                <div class="bg-gradient-to-br from-blue-400 to-indigo-500 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-utensils text-white text-4xl"></i>
                </div>
                <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Diverse Menu</h3>
                <p class="text-gray-600">Wide selection of dishes to satisfy every craving and preference</p>
            </div>
            
            <div class="text-center">
                <div class="bg-gradient-to-br from-green-400 to-emerald-500 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-white text-4xl"></i>
                </div>
                <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Safe & Secure</h3>
                <p class="text-gray-600">Contactless delivery and secure payment options for your peace of mind</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-gradient-to-r from-amber-500 to-orange-600">
    <div class="container mx-auto px-4 text-center">
        <h2 class="font-heading font-bold text-4xl text-white mb-4">Ready to Order?</h2>
        <p class="text-white text-xl mb-8 text-opacity-90">
            Join thousands of satisfied customers and experience the TastyBites difference!
        </p>
        <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
           class="inline-block bg-white text-amber-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105 shadow-xl">
            <i class="fas fa-utensils mr-2"></i>Browse Our Menu
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>