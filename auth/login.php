<?php
/**
 * User Login Page
 * Handles user authentication for both customers and admins
 */

// Include config and database BEFORE any output
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect(SITE_URL . (is_admin() ? '/admin/dashboard.php' : '/customer/menu.php'));
}

$error = '';

// Process form submission BEFORE including header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']);
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password";
    } else {
        // Query user from database
        $stmt = mysqli_prepare($conn, "SELECT user_id, full_name, email, password_hash, role, is_active FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // Check if account is active
            if (!$user['is_active']) {
                $error = "Your account has been deactivated. Please contact support.";
            }
            // Verify password
            elseif (password_verify($password, $user['password_hash'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                // Set remember me cookie (30 days)
                if ($remember_me) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/');
                    // In production, store this token in database for verification
                }
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    set_flash_message('success', 'Welcome back, ' . $user['full_name'] . '!');
                    redirect(SITE_URL . '/admin/dashboard.php');
                } else {
                    set_flash_message('success', 'Welcome back! Start ordering your favorite food.');
                    redirect(SITE_URL . '/customer/menu.php');
                }
            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
        }
        
        mysqli_stmt_close($stmt);
    }
}

// Now include header after processing
$page_title = "Login";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-amber-50 to-orange-50">
    <div class="max-w-md w-full">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-4 rounded-full">
                    <i class="fas fa-sign-in-alt text-white text-3xl"></i>
                </div>
            </div>
            <h2 class="text-3xl font-heading font-bold text-gray-900">Welcome back!</h2>
            <p class="mt-2 text-gray-600">Sign in to your account to continue</p>
        </div>
        
        <!-- Login Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            
            <?php if (!empty($error)): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        <p class="text-red-800"><?php echo htmlspecialchars($error); ?></p>
                    </div>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="space-y-5">
                
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-gray-400"></i>Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           required
                           autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                           placeholder="Enter your email">
                </div>
                
                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-gray-400"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                               placeholder="Enter your password">
                        <button type="button" 
                                onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="password-icon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="remember_me" 
                               name="remember_me" 
                               class="w-4 h-4 text-amber-600 border-gray-300 rounded focus:ring-amber-500">
                        <label for="remember_me" class="ml-2 text-sm text-gray-600">
                            Remember me
                        </label>
                    </div>
                    <a href="#" class="text-sm text-amber-600 hover:text-amber-700 font-medium">
                        Forgot password?
                    </a>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-semibold py-3 px-6 rounded-lg transition transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                </button>
                
            </form>
            
            <!-- Demo Credentials -->
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm font-medium text-blue-800 mb-2">
                    <i class="fas fa-info-circle mr-2"></i>Demo Credentials:
                </p>
                <div class="text-xs text-blue-700 space-y-1">
                    <p><strong>Admin:</strong> admin@foodorder.com / admin123</p>
                    <p><strong>Customer:</strong> juan@example.com / password123</p>
                </div>
            </div>
            
            <!-- Register Link -->
            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Don't have an account?
                    <a href="<?php echo SITE_URL; ?>/auth/register.php" class="text-amber-600 hover:text-amber-700 font-semibold">
                        Create one now
                    </a>
                </p>
            </div>
            
        </div>
        
        <!-- Back to Home -->
        <div class="mt-6 text-center">
            <a href="<?php echo SITE_URL; ?>/index.php" class="text-gray-600 hover:text-amber-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
        </div>
        
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('password-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordIcon.classList.remove('fa-eye');
            passwordIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            passwordIcon.classList.remove('fa-eye-slash');
            passwordIcon.classList.add('fa-eye');
        }
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>