<?php
define('ADMIN_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireAdmin();
$current_user = getCurrentUser();

// Get user ID
if (!isset($_GET['id'])) {
    header('Location: users.php');
    exit();
}

$user_id = (int)$_GET['id'];

// Get user details
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    setFlash('error', 'User not found.');
    header('Location: users.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $role = sanitize($_POST['role']);
    $status = sanitize($_POST['status']);
    $password = sanitize($_POST['password']);

    // Validation
    if (empty($name) || empty($email) || empty($role)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        // Check if email exists for other users
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ?");
        mysqli_stmt_bind_param($stmt, "si", $email, $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $error = 'Email already exists.';
        } else {
            // Update user
            if (!empty($password)) {
                // Update with new password
                if (strlen($password) < 6) {
                    $error = 'Password must be at least 6 characters.';
                } else {
                    $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ?, password = ?, phone = ?, role = ?, status = ? WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, "ssssssi", $name, $email, $password, $phone, $role, $status, $user_id);
                }
            } else {
                // Update without changing password
                $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ?, phone = ?, role = ?, status = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssssi", $name, $email, $phone, $role, $status, $user_id);
            }

            if (!isset($error) && mysqli_stmt_execute($stmt)) {
                setFlash('success', 'User updated successfully!');
                header('Location: users.php');
                exit();
            } elseif (!isset($error)) {
                $error = 'Failed to update user. Please try again.';
            }
        }
    }

    // Refresh user data if there was an error
    if ($error) {
        $user['name'] = $name;
        $user['email'] = $email;
        $user['phone'] = $phone;
        $user['role'] = $role;
        $user['status'] = $status;
    }
}

$page_title = 'Edit User';
require_once 'includes/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit User</h2>
        <p class="text-gray-600">Update user account details</p>
    </div>

    <?php if ($error): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?php echo $error; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="" class="bg-white rounded-lg shadow-md p-6">
        <!-- Basic Information -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Basic Information</h3>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Full Name *</label>
                <input type="text" name="name" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="John Doe"
                       value="<?php echo htmlspecialchars($user['name']); ?>">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Email Address *</label>
                <input type="email" name="email" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="john@example.com"
                       value="<?php echo htmlspecialchars($user['email']); ?>">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Phone Number</label>
                <input type="tel" name="phone"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="+1234567890"
                       value="<?php echo htmlspecialchars($user['phone']); ?>">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Role *</label>
                    <select name="role" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Role</option>
                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="agent" <?php echo $user['role'] == 'agent' ? 'selected' : ''; ?>>Agent</option>
                        <option value="buyer" <?php echo $user['role'] == 'buyer' ? 'selected' : ''; ?>>Buyer</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Status *</label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Password -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Change Password</h3>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">New Password</label>
                <input type="password" name="password"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="Leave blank to keep current password">
                <p class="text-xs text-gray-500 mt-1">Minimum 6 characters. Leave blank to keep current password.</p>
            </div>
        </div>

        <!-- Account Info -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Account Information</h3>
            <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">User ID:</span>
                    <span class="font-medium"><?php echo $user['id']; ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Created:</span>
                    <span class="font-medium"><?php echo formatDate($user['created_at']); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Current Password:</span>
                    <span class="font-mono text-xs bg-gray-200 px-2 py-1 rounded"><?php echo htmlspecialchars($user['password']); ?></span>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>Update User
            </button>
            <a href="<?php echo SITE_URL; ?>/admin/users.php" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
