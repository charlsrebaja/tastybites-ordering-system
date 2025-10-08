<?php
/**
 * Delete Account Page
 * Allows logged-in users to permanently delete their account
 */

$page_title = "Delete Account";
require_once __DIR__ . '/../includes/header.php';

// Ensure user is logged in and is a customer
if (!is_logged_in()) {
    set_flash_message('error', 'Please login to access this page.');
    redirect(SITE_URL . '/auth/login.php');
}

// Prevent admin from deleting account via this page
if (is_admin()) {
    set_flash_message('error', 'Admin accounts cannot be deleted through this page.');
    redirect(SITE_URL . '/admin/dashboard.php');
}

$error = '';
$user_id = $_SESSION['user_id'];

// Process account deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $password = $_POST['password'] ?? '';
    $confirmation_text = $_POST['confirmation_text'] ?? '';
    
    // Validation
    if (empty($password)) {
        $error = "Please enter your password to confirm deletion";
    } elseif (strtoupper($confirmation_text) !== 'DELETE') {
        $error = "Please type 'DELETE' to confirm account deletion";
    } else {
        // Verify password
        $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['password_hash'])) {
                // Begin transaction for data integrity
                mysqli_begin_transaction($conn);
                
                try {
                    // Delete user account (CASCADE will handle related records)
                    // The CASCADE constraint will automatically delete:
                    // - orders and order_items
                    // - cart items
                    $delete_stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ?");
                    mysqli_stmt_bind_param($delete_stmt, "i", $user_id);
                    mysqli_stmt_execute($delete_stmt);
                    
                    // Commit transaction
                    mysqli_commit($conn);
                    
                    // Log the user out
                    session_destroy();
                    
                    // Redirect to home with success message
                    session_start(); // Start new session for flash message
                    set_flash_message('success', 'Your account has been permanently deleted. We\'re sorry to see you go!');
                    redirect(SITE_URL . '/index.php');
                    
                } catch (Exception $e) {
                    // Rollback on error
                    mysqli_rollback($conn);
                    $error = "An error occurred while deleting your account. Please try again or contact support.";
                }
                
                mysqli_stmt_close($delete_stmt);
            } else {
                $error = "Incorrect password. Please try again.";
            }
        } else {
            $error = "User account not found.";
        }
        
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="min-h-screen bg-gradient-to-br from-red-50 to-orange-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        
        <!-- Back Button -->
        <div class="mb-6">
            <a href="<?php echo SITE_URL; ?>/customer/menu.php" class="text-gray-600 hover:text-amber-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Menu
            </a>
        </div>
        
        <!-- Warning Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <div class="bg-gradient-to-br from-red-500 to-red-600 p-4 rounded-full">
                        <i class="fas fa-exclamation-triangle text-white text-3xl"></i>
                    </div>
                </div>
                <h2 class="text-3xl font-heading font-bold text-gray-900">Delete Account</h2>
                <p class="mt-2 text-gray-600">This action cannot be undone!</p>
            </div>
            
            <!-- Warning Box -->
            <div class="mb-6 p-6 bg-red-50 border-2 border-red-200 rounded-lg">
                <h3 class="text-lg font-bold text-red-800 mb-3">
                    <i class="fas fa-exclamation-circle mr-2"></i>Warning: Permanent Deletion
                </h3>
                <p class="text-red-700 mb-3">
                    Deleting your account will permanently remove:
                </p>
                <ul class="list-disc list-inside text-red-700 space-y-2 ml-4">
                    <li>Your profile and personal information</li>
                    <li>All your order history</li>
                    <li>Your shopping cart items</li>
                    <li>All saved preferences</li>
                </ul>
                <p class="text-red-800 font-semibold mt-4">
                    This action is <strong>IRREVERSIBLE</strong> and cannot be recovered!
                </p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="mb-6 p-4 bg-red-100 border border-red-300 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                        <p class="text-red-800"><?php echo htmlspecialchars($error); ?></p>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Delete Form -->
            <form method="POST" action="" class="space-y-6" onsubmit="return confirmDeletion()">
                
                <!-- Current Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-gray-400"></i>Enter Your Password
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                           placeholder="Enter your password to confirm">
                </div>
                
                <!-- Confirmation Text -->
                <div>
                    <label for="confirmation_text" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-keyboard mr-2 text-gray-400"></i>Type "DELETE" to Confirm
                    </label>
                    <input type="text" 
                           id="confirmation_text" 
                           name="confirmation_text" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                           placeholder="Type DELETE in capital letters">
                    <p class="mt-2 text-sm text-gray-500">
                        Please type the word "DELETE" (all caps) to confirm deletion.
                    </p>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex gap-4 pt-4">
                    <a href="<?php echo SITE_URL; ?>/customer/menu.php" 
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded-lg transition text-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <button type="submit" 
                            name="confirm_delete"
                            class="flex-1 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-semibold py-3 px-6 rounded-lg transition transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fas fa-trash-alt mr-2"></i>Delete Account
                    </button>
                </div>
                
            </form>
            
            <!-- Help Text -->
            <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Need help?</strong> If you're having issues with your account, please 
                    <a href="<?php echo SITE_URL; ?>/contact.php" class="text-blue-600 hover:text-blue-700 font-semibold underline">
                        contact our support team
                    </a> 
                    instead of deleting your account.
                </p>
            </div>
            
        </div>
        
    </div>
</div>

<script>
    function confirmDeletion() {
        return confirm(
            "⚠️ FINAL WARNING ⚠️\n\n" +
            "Are you absolutely sure you want to delete your account?\n\n" +
            "This will permanently delete:\n" +
            "- Your profile\n" +
            "- All order history\n" +
            "- Shopping cart\n" +
            "- All data\n\n" +
            "This action CANNOT be undone!\n\n" +
            "Click OK to proceed with deletion, or Cancel to keep your account."
        );
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>