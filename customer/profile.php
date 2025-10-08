<?php
/**
 * Customer Profile Page
 * View and edit profile information
 */

// Include config and database BEFORE any output
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to access your profile');
    redirect(SITE_URL . '/auth/login.php');
}

// Check if user is admin
if (is_admin()) {
    set_flash_message('error', 'Admins should use the admin dashboard');
    redirect(SITE_URL . '/admin/dashboard.php');
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = false;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($full_name)) {
        $errors[] = "Full name is required";
    }
    
    if (empty($phone) || !validate_phone($phone)) {
        $errors[] = "Valid phone number is required (09XXXXXXXXX)";
    }
    
    if (empty($address)) {
        $errors[] = "Address is required";
    }
    
    // Password change validation (only if attempting to change password)
    if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
        if (empty($current_password)) {
            $errors[] = "Current password is required to change password";
        }
        
        if (empty($new_password)) {
            $errors[] = "New password is required";
        } elseif (strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters";
        }
        
        if ($new_password !== $confirm_password) {
            $errors[] = "New passwords do not match";
        }
        
        // Verify current password
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);
            
            if (!password_verify($current_password, $user['password_hash'])) {
                $errors[] = "Current password is incorrect";
            }
            
            mysqli_stmt_close($stmt);
        }
    }
    
    // Update profile if no errors
    if (empty($errors)) {
        mysqli_begin_transaction($conn);
        
        try {
            // Update basic info
            $stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, phone = ?, address = ? WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $full_name, $phone, $address, $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            
            // Update password if provided
            if (!empty($new_password)) {
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE user_id = ?");
                mysqli_stmt_bind_param($stmt, "si", $password_hash, $user_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
            
            mysqli_commit($conn);
            
            // Update session name if changed
            $_SESSION['full_name'] = $full_name;
            
            set_flash_message('success', 'Profile updated successfully!');
            redirect(SITE_URL . '/customer/profile.php');
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $errors[] = "Failed to update profile. Please try again.";
        }
    }
}

// Get user data
$stmt = mysqli_prepare($conn, "SELECT full_name, email, phone, address, created_at FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Now include header after processing
$page_title = "My Profile";
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<div class="bg-gradient-to-r from-amber-500 to-orange-600 py-12">
    <div class="container mx-auto px-4">
        <h1 class="font-heading font-bold text-4xl md:text-5xl text-white mb-2">My Profile</h1>
        <p class="text-white text-lg text-opacity-90">Manage your account information</p>
    </div>
</div>

<!-- Profile Section -->
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            <?php if (!empty($errors)): ?>
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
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
            
            <div class="grid md:grid-cols-3 gap-6">
                
                <!-- Profile Sidebar -->
                <div class="md:col-span-1">
                    <div class="bg-white rounded-2xl shadow-md p-6 text-center">
                        <div class="w-24 h-24 bg-gradient-to-br from-amber-500 to-orange-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <i class="fas fa-user text-white text-4xl"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-gray-900 mb-1">
                            <?php echo htmlspecialchars($user['full_name']); ?>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars($user['email']); ?></p>
                        <div class="text-xs text-gray-500">
                            <p>Member since</p>
                            <p class="font-semibold"><?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Profile Form -->
                <div class="md:col-span-2">
                    <form method="POST" action="" class="space-y-6">
                        
                        <!-- Personal Information -->
                        <div class="bg-white rounded-2xl shadow-md p-6">
                            <h2 class="font-heading font-bold text-xl text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-user-edit text-amber-600 mr-3"></i>
                                Personal Information
                            </h2>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Full Name
                                    </label>
                                    <input type="text" 
                                           id="full_name" 
                                           name="full_name" 
                                           value="<?php echo htmlspecialchars($_POST['full_name'] ?? $user['full_name']); ?>"
                                           required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                        Email Address
                                    </label>
                                    <input type="email" 
                                           id="email" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>"
                                           disabled
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 cursor-not-allowed">
                                    <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                                </div>
                                
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                        Phone Number
                                    </label>
                                    <input type="tel" 
                                           id="phone" 
                                           name="phone" 
                                           value="<?php echo htmlspecialchars($_POST['phone'] ?? $user['phone']); ?>"
                                           required
                                           pattern="09[0-9]{9}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                                    <p class="text-xs text-gray-500 mt-1">Format: 09XXXXXXXXX</p>
                                </div>
                                
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                                        Address
                                    </label>
                                    <textarea id="address" 
                                              name="address" 
                                              required
                                              rows="3"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition resize-none"><?php echo htmlspecialchars($_POST['address'] ?? $user['address']); ?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Change Password -->
                        <div class="bg-white rounded-2xl shadow-md p-6">
                            <h2 class="font-heading font-bold text-xl text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-lock text-amber-600 mr-3"></i>
                                Change Password
                            </h2>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                                        Current Password
                                    </label>
                                    <input type="password" 
                                           id="current_password" 
                                           name="current_password" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                           placeholder="Enter current password">
                                </div>
                                
                                <div>
                                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">
                                        New Password
                                    </label>
                                    <input type="password" 
                                           id="new_password" 
                                           name="new_password" 
                                           minlength="6"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                           placeholder="Enter new password (min 6 characters)">
                                </div>
                                
                                <div>
                                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">
                                        Confirm New Password
                                    </label>
                                    <input type="password" 
                                           id="confirm_password" 
                                           name="confirm_password" 
                                           minlength="6"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                           placeholder="Confirm new password">
                                </div>
                                
                                <p class="text-sm text-gray-600 bg-blue-50 p-3 rounded-lg">
                                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                    Leave password fields empty if you don't want to change your password
                                </p>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4">
                            <button type="submit" 
                                    class="flex-1 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-semibold py-3 px-6 rounded-lg transition transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                                <i class="fas fa-save mr-2"></i>Save Changes
                            </button>
                            <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                               class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded-lg transition text-center">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                        
                    </form>
                </div>
                
            </div>
            
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>