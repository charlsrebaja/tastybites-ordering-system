    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                <!-- About Section -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-2 rounded-lg">
                            <i class="fas fa-utensils text-white text-xl"></i>
                        </div>
                        <span class="font-heading font-bold text-2xl text-white"><?php echo SITE_NAME; ?></span>
                    </div>
                    <p class="text-sm text-gray-400 mb-4">
                        Delicious food delivered to your doorstep. Order now and enjoy fresh, hot meals prepared with love.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-amber-500 transition">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-amber-500 transition">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-amber-500 transition">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-amber-500 transition">
                            <i class="fab fa-youtube text-xl"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="font-heading font-semibold text-white text-lg mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="<?php echo SITE_URL; ?>/index.php" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2"></i> Home
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2"></i> Menu
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/about.php" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2"></i> About Us
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/contact.php" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2"></i> Contact
                            </a>
                        </li>
                        <?php if (is_logged_in() && !is_admin()): ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/customer/orders.php" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2"></i> My Orders
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div>
                    <h3 class="font-heading font-semibold text-white text-lg mb-4">Categories</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php?category=Burgers" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-hamburger text-xs mr-2"></i> Burgers
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php?category=Pizza" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-pizza-slice text-xs mr-2"></i> Pizza
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php?category=Pasta" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-bowl-food text-xs mr-2"></i> Pasta
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php?category=Drinks" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-glass-water text-xs mr-2"></i> Drinks
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php?category=Desserts" class="text-sm hover:text-amber-500 transition flex items-center">
                                <i class="fas fa-ice-cream text-xs mr-2"></i> Desserts
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h3 class="font-heading font-semibold text-white text-lg mb-4">Contact Us</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-amber-500 mt-1 mr-3"></i>
                            <span class="text-sm">
                                123 Food Street, Makati City<br>
                                Metro Manila, Philippines
                            </span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-amber-500 mr-3"></i>
                            <a href="tel:+639123456789" class="text-sm hover:text-amber-500 transition">
                                +63 912 345 6789
                            </a>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-amber-500 mr-3"></i>
                            <a href="mailto:info@tastybites.com" class="text-sm hover:text-amber-500 transition">
                                info@tastybites.com
                            </a>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock text-amber-500 mr-3"></i>
                            <span class="text-sm">
                                Mon - Sun: 8:00 AM - 10:00 PM
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-8 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-sm text-gray-400 mb-4 md:mb-0">
                        &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.
                    </p>
                    <div class="flex space-x-6">
                        <a href="#" class="text-sm text-gray-400 hover:text-amber-500 transition">Privacy Policy</a>
                        <a href="#" class="text-sm text-gray-400 hover:text-amber-500 transition">Terms of Service</a>
                        <a href="#" class="text-sm text-gray-400 hover:text-amber-500 transition">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Scroll to Top Button -->
    <button id="scroll-to-top" 
            class="fixed bottom-8 right-8 bg-amber-500 hover:bg-amber-600 text-white w-12 h-12 rounded-full shadow-lg hidden items-center justify-center transition z-50">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Scripts -->
    <script>
        // Scroll to top functionality
        const scrollToTopBtn = document.getElementById('scroll-to-top');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.remove('hidden');
                scrollToTopBtn.classList.add('flex');
            } else {
                scrollToTopBtn.classList.add('hidden');
                scrollToTopBtn.classList.remove('flex');
            }
        });
        
        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
    
</body>
</html>