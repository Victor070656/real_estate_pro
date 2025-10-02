<?php
define('ADMIN_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';
require_once '../functions/properties.php';

// Require admin role
requireAdmin();

$current_user = getCurrentUser();

// Get dashboard statistics
$stats = [];

// Total properties
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM properties");
$stats['total_properties'] = mysqli_fetch_assoc($result)['total'];

// Total users
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
$stats['total_users'] = mysqli_fetch_assoc($result)['total'];

// Total agents
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'agent'");
$stats['total_agents'] = mysqli_fetch_assoc($result)['total'];

// Total buyers
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'buyer'");
$stats['total_buyers'] = mysqli_fetch_assoc($result)['total'];

// Pending bookings
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
$stats['pending_bookings'] = mysqli_fetch_assoc($result)['total'];

// New inquiries
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM inquiries WHERE status = 'new'");
$stats['new_inquiries'] = mysqli_fetch_assoc($result)['total'];

// Available properties
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM properties WHERE status = 'available'");
$stats['available_properties'] = mysqli_fetch_assoc($result)['total'];

// Featured properties
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM properties WHERE featured = 1");
$stats['featured_properties'] = mysqli_fetch_assoc($result)['total'];

// Recent properties
$recent_properties = getAllProperties([], 5);

// Recent users
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
$recent_users = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Recent bookings
$result = mysqli_query($conn, "SELECT b.*, p.title as property_title, u.name as buyer_name
                               FROM bookings b
                               JOIN properties p ON b.property_id = p.id
                               JOIN users u ON b.buyer_id = u.id
                               ORDER BY b.created_at DESC LIMIT 5");
$recent_bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'Dashboard';
require_once 'includes/header.php';
?>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Properties -->
    <div class="stat-card bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Properties</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['total_properties']; ?></h3>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-building text-2xl text-blue-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <span class="text-sm text-gray-600"><?php echo $stats['available_properties']; ?> available</span>
        </div>
    </div>

    <!-- Total Users -->
    <div class="stat-card bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Users</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['total_users']; ?></h3>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-2xl text-green-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <span class="text-sm text-gray-600"><?php echo $stats['total_agents']; ?> agents, <?php echo $stats['total_buyers']; ?> buyers</span>
        </div>
    </div>

    <!-- Pending Bookings -->
    <div class="stat-card bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Pending Bookings</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['pending_bookings']; ?></h3>
            </div>
            <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-check text-2xl text-yellow-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <a href="<?php echo SITE_URL; ?>/admin/bookings.php" class="text-sm text-blue-600 hover:underline">View all →</a>
        </div>
    </div>

    <!-- New Inquiries -->
    <div class="stat-card bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">New Inquiries</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $stats['new_inquiries']; ?></h3>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-envelope text-2xl text-purple-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <a href="<?php echo SITE_URL; ?>/admin/inquiries.php" class="text-sm text-blue-600 hover:underline">View all →</a>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Properties -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">Recent Properties</h2>
            <a href="<?php echo SITE_URL; ?>/admin/properties.php" class="text-sm text-blue-600 hover:underline">View All</a>
        </div>
        <div class="space-y-4">
            <?php if (!empty($recent_properties)): ?>
                <?php foreach ($recent_properties as $property): ?>
                <div class="flex items-center justify-between border-b pb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                            <i class="fas fa-home text-gray-400"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800"><?php echo htmlspecialchars(truncateText($property['title'], 40)); ?></p>
                            <p class="text-sm text-gray-600"><?php echo formatPrice($property['price']); ?></p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs <?php echo getStatusBadgeColor($property['status']); ?>">
                        <?php echo ucfirst($property['status']); ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">No properties yet</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">Recent Bookings</h2>
            <a href="<?php echo SITE_URL; ?>/admin/bookings.php" class="text-sm text-blue-600 hover:underline">View All</a>
        </div>
        <div class="space-y-4">
            <?php if (!empty($recent_bookings)): ?>
                <?php foreach ($recent_bookings as $booking): ?>
                <div class="flex items-center justify-between border-b pb-3">
                    <div>
                        <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($booking['buyer_name']); ?></p>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars(truncateText($booking['property_title'], 35)); ?></p>
                        <p class="text-xs text-gray-500"><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?> at <?php echo date('H:i', strtotime($booking['visit_time'])); ?></p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs <?php echo getStatusBadgeColor($booking['status']); ?>">
                        <?php echo ucfirst($booking['status']); ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">No bookings yet</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Users -->
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">Recent Users</h2>
        <a href="<?php echo SITE_URL; ?>/admin/users.php" class="text-sm text-blue-600 hover:underline">View All</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-3 px-4 text-gray-700 font-semibold">Name</th>
                    <th class="text-left py-3 px-4 text-gray-700 font-semibold">Email</th>
                    <th class="text-left py-3 px-4 text-gray-700 font-semibold">Role</th>
                    <th class="text-left py-3 px-4 text-gray-700 font-semibold">Status</th>
                    <th class="text-left py-3 px-4 text-gray-700 font-semibold">Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recent_users)): ?>
                    <?php foreach ($recent_users as $user): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4"><?php echo htmlspecialchars($user['name']); ?></td>
                        <td class="py-3 px-4 text-gray-600"><?php echo htmlspecialchars($user['email']); ?></td>
                        <td class="py-3 px-4">
                            <span class="px-3 py-1 rounded-full text-xs <?php echo getRoleBadgeColor($user['role']); ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-3 py-1 rounded-full text-xs <?php echo getStatusBadgeColor($user['status']); ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td class="py-3 px-4 text-gray-600"><?php echo timeAgo($user['created_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-500">No users yet</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
