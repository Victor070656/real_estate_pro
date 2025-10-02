<?php
define('AGENT_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';
require_once '../functions/properties.php';

requireAgent();
$current_user = getCurrentUser();

// Get agent statistics
$agent_id = $current_user['id'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM properties WHERE agent_id = $agent_id");
$total_properties = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM properties WHERE agent_id = $agent_id AND status = 'available'");
$available_properties = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings b JOIN properties p ON b.property_id = p.id WHERE p.agent_id = $agent_id AND b.status = 'pending'");
$pending_bookings = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM inquiries i JOIN properties p ON i.property_id = p.id WHERE p.agent_id = $agent_id AND i.status = 'new'");
$new_inquiries = mysqli_fetch_assoc($result)['total'];

// Recent properties
$my_properties = getAllProperties(['agent_id' => $agent_id], 5);

// Recent bookings
$result = mysqli_query($conn, "SELECT b.*, p.title, u.name as buyer_name FROM bookings b
                               JOIN properties p ON b.property_id = p.id
                               JOIN users u ON b.buyer_id = u.id
                               WHERE p.agent_id = $agent_id ORDER BY b.created_at DESC LIMIT 5");
$recent_bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'Dashboard';
require_once 'includes/header.php';
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">My Properties</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_properties; ?></h3>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-building text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Available</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $available_properties; ?></h3>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Pending Bookings</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $pending_bookings; ?></h3>
            </div>
            <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-check text-2xl text-yellow-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">New Inquiries</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $new_inquiries; ?></h3>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-envelope text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">My Recent Properties</h2>
            <a href="<?php echo SITE_URL; ?>/agent/properties.php" class="text-sm text-blue-600 hover:underline">View All</a>
        </div>
        <div class="space-y-4">
            <?php if (!empty($my_properties)): ?>
                <?php foreach ($my_properties as $property): ?>
                <div class="flex items-center justify-between border-b pb-3">
                    <div>
                        <p class="font-semibold text-gray-800"><?php echo htmlspecialchars(truncateText($property['title'], 40)); ?></p>
                        <p class="text-sm text-gray-600"><?php echo formatPrice($property['price']); ?></p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs <?php echo getStatusBadgeColor($property['status']); ?>">
                        <?php echo ucfirst($property['status']); ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-8">No properties yet. <a href="<?php echo SITE_URL; ?>/agent/add-property.php" class="text-blue-600 hover:underline">Add your first property</a></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">Recent Bookings</h2>
            <a href="<?php echo SITE_URL; ?>/agent/bookings.php" class="text-sm text-blue-600 hover:underline">View All</a>
        </div>
        <div class="space-y-4">
            <?php if (!empty($recent_bookings)): ?>
                <?php foreach ($recent_bookings as $booking): ?>
                <div class="flex items-center justify-between border-b pb-3">
                    <div>
                        <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($booking['buyer_name']); ?></p>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars(truncateText($booking['title'], 30)); ?></p>
                        <p class="text-xs text-gray-500"><?php echo date('M d, Y H:i', strtotime($booking['booking_date'] . ' ' . $booking['visit_time'])); ?></p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs <?php echo getStatusBadgeColor($booking['status']); ?>">
                        <?php echo ucfirst($booking['status']); ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-8">No bookings yet</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
