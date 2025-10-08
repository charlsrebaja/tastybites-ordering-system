<?php
/**
 * Contact Us Page
 * Contact form with PHP backend
 */

$page_title = "Contact Us";
require_once __DIR__ . '/includes/header.php';

$errors = [];
$success = false;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    
    // Validation
    if (empty($full_name)) {
        $errors[] = "Full name is required";
    }
    
    if (empty($email) || !validate_email($email)) {
        $errors[] = "Valid email address is required";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    // Save message if no errors
    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO messages (full_name, email, subject, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $full_name, $email, $subject, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = true;
            set_flash_message('success', 'Your message has been sent successfully! We will get back to you soon.');
            // Reset form
            $_POST = [];
        } else {
            $errors[] = "Failed to send message. Please try again.";
        }
        
        mysqli_stmt_close($stmt);
    }
}
?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-600 py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="font-heading font-bold text-4xl md:text-6xl text-white mb-4">Contact Us</h1>
        <p class="text-white text-xl text-opacity-90">
            We'd love to hear from you!
        </p>
    </div>
</div>

<!-- Contact Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        
        <div class="max-w-6xl mx-auto">
            
            <div class="grid lg:grid-cols-5 gap-8">
                
                <!-- Contact Information -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <div class="bg-white rounded-2xl shadow-md p-8">
                        <h2 class="font-heading font-bold text-2xl text-gray-900 mb-6">
                            <i class="fas fa-map-marker-alt text-amber-600 mr-2"></i>
                            Get in Touch
                        </h2>
                        
                        <div class="space-y-6">
                            
                            <!-- Address -->
                            <div class="flex items-start">
                                <div class="bg-amber-100 p-3 rounded-lg mr-4 flex-shrink-0">
                                    <i class="fas fa-map-marked-alt text-amber-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">Address</h3>
                                    <p class="text-gray-600 text-sm">
                                        123 Food Street<br>
                                        Makati City, Metro Manila<br>
                                        Philippines 1200
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Phone -->
                            <div class="flex items-start">
                                <div class="bg-green-100 p-3 rounded-lg mr-4 flex-shrink-0">
                                    <i class="fas fa-phone-alt text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">Phone</h3>
                                    <p class="text-gray-600 text-sm">
                                        <a href="tel:+639123456789" class="hover:text-amber-600">+63 912 345 6789</a><br>
                                        <a href="tel:+639987654321" class="hover:text-amber-600">+63 998 765 4321</a>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Email -->
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-lg mr-4 flex-shrink-0">
                                    <i class="fas fa-envelope text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">Email</h3>
                                    <p class="text-gray-600 text-sm">
                                        <a href="mailto:info@tastybites.com" class="hover:text-amber-600">info@tastybites.com</a><br>
                                        <a href="mailto:support@tastybites.com" class="hover:text-amber-600">support@tastybites.com</a>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Hours -->
                            <div class="flex items-start">
                                <div class="bg-purple-100 p-3 rounded-lg mr-4 flex-shrink-0">
                                    <i class="fas fa-clock text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">Business Hours</h3>
                                    <p class="text-gray-600 text-sm">
                                        Monday - Sunday<br>
                                        8:00 AM - 10:00 PM
                                    </p>
                                </div>
                            </div>
                            
                        </div>
                        
                        <!-- Social Media -->
                        <div class="mt-8 pt-8 border-t border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-4">Follow Us</h3>
                            <div class="flex space-x-4">
                                <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white w-10 h-10 rounded-full flex items-center justify-center transition">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="bg-pink-600 hover:bg-pink-700 text-white w-10 h-10 rounded-full flex items-center justify-center transition">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="bg-blue-400 hover:bg-blue-500 text-white w-10 h-10 rounded-full flex items-center justify-center transition">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="bg-red-600 hover:bg-red-700 text-white w-10 h-10 rounded-full flex items-center justify-center transition">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
                
                <!-- Contact Form -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-md p-8">
                        
                        <h2 class="font-heading font-bold text-2xl text-gray-900 mb-6">
                            <i class="fas fa-paper-plane text-amber-600 mr-2"></i>
                            Send us a Message
                        </h2>
                        
                        <?php if ($success): ?>
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                                <div>
                                    <p class="text-green-800 font-medium">Message sent successfully!</p>
                                    <p class="text-green-600 text-sm mt-1">We'll get back to you as soon as possible.</p>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($errors)): ?>
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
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
                        <?php endif; ?>
                        
                        <form method="POST" action="" class="space-y-6">
                            
                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Full Name -->
                                <div>
                                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="full_name" 
                                           name="full_name" 
                                           value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                                           required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                           placeholder="John Doe">
                                </div>
                                
                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                           required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                           placeholder="john@example.com">
                                </div>
                            </div>
                            
                            <!-- Subject -->
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                    Subject <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="subject" 
                                       name="subject" 
                                       value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                       placeholder="How can we help you?">
                            </div>
                            
                            <!-- Message -->
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                    Message <span class="text-red-500">*</span>
                                </label>
                                <textarea id="message" 
                                          name="message" 
                                          required
                                          rows="6"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition resize-none"
                                          placeholder="Tell us more about your inquiry..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-[1.02]">
                                <i class="fas fa-paper-plane mr-2"></i>Send Message
                            </button>
                            
                        </form>
                        
                    </div>
                </div>
                
            </div>
            
        </div>
        
    </div>
</section>

<!-- Map Section (Optional) -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <h2 class="font-heading font-bold text-3xl text-gray-900 mb-8 text-center">
                <i class="fas fa-map-marker-alt text-amber-600 mr-2"></i>
                Find Us
            </h2>
            <div class="bg-gray-200 rounded-2xl overflow-hidden shadow-lg" style="height: 400px;">
                <!-- Placeholder for map - You can integrate Google Maps here -->
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                    <div class="text-center text-gray-500">
                        <i class="fas fa-map-marked-alt text-6xl mb-4 text-amber-500"></i>
                        <p class="text-lg">Map Integration Coming Soon</p>
                        <p class="text-sm mt-2">123 Food Street, Makati City, Metro Manila</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>