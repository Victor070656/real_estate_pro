<?php
define('ADMIN_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireAdmin();
$current_user = getCurrentUser();

// Handle delete
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];

    // Prevent deleting yourself
    if ($user_id != $current_user['id']) {
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);

        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', 'User deleted successfully!');
        } else {
            setFlash('error', 'Failed to delete user.');
        }
    } else {
        setFlash('error', 'You cannot delete your own account.');
    }

    header('Location: users.php');
    exit();
}

// Get filter
$role_filter = isset($_GET['role']) ? sanitize($_GET['role']) : '';

// Build query
$query = "SELECT * FROM users WHERE 1=1";
$params = [];
$types = "";

if (!empty($role_filter)) {
    $query .= " AND role = ?";
    $params[] = $role_filter;
    $types .= "s";
}

$query .= " ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $query);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'Manage Users';
require_once 'includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">All Users</h2>
        <p class="text-gray-600">Manage system users and their roles</p>
    </div>
    <a href="<?php echo SITE_URL; ?>/admin/add-user.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i>Add User
    </a>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <form method="GET" action="" class="flex items-center space-x-4">
        <label class="text-gray-700 font-medium">Filter by Role:</label>
        <select name="role" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">All Roles</option>
            <option value="admin" <?php echo $role_filter == 'admin' ? 'selected' : ''; ?>>Admin</option>
            <option value="agent" <?php echo $role_filter == 'agent' ? 'selected' : ''; ?>>Agent</option>
            <option value="buyer" <?php echo $role_filter == 'buyer' ? 'selected' : ''; ?>>Buyer</option>
        </select>
        <?php if (!empty($role_filter)): ?>
        <a href="users.php" class="text-blue-600 hover:underline">Clear Filter</a>
        <?php endif; ?>
    </form>
</div>

<!-- Users Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">ID</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Name</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Email</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Phone</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Role</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Status</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Joined</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-4 px-6"><?php echo $user['id']; ?></td>
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                    <?php echo substr($user['name'], 0, 1); ?>
                                </div>
                                <span class="font-medium"><?php echo htmlspecialchars($user['name']); ?></span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-gray-600"><?php echo htmlspecialchars($user['email']); ?></td>
                        <td class="py-4 px-6 text-gray-600"><?php echo htmlspecialchars($user['phone'] ?: 'N/A'); ?></td>
                        <td class="py-4 px-6">
                            <span class="px-3 py-1 rounded-full text-xs <?php echo getRoleBadgeColor($user['role']); ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-3 py-1 rounded-full text-xs <?php echo getStatusBadgeColor($user['status']); ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-600"><?php echo formatDate($user['created_at']); ?></td>
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-2">
                                <a href="<?php echo SITE_URL; ?>/admin/edit-user.php?id=<?php echo $user['id']; ?>"
                                   class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($user['id'] != $current_user['id']): ?>
                                <a href="users.php?delete=<?php echo $user['id']; ?>"
                                   onclick="return confirm('Are you sure you want to delete this user?')"
                                   class="text-red-600 hover:text-red-800" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-12 text-gray-500">
                            <i class="fas fa-users text-5xl mb-4 text-gray-300"></i>
                            <p>No users found</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <p class="text-sm text-blue-800">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Total Users:</strong> <?php echo count($users); ?>
    </p>
</div>

<?php require_once 'includes/footer.php'; ?>
