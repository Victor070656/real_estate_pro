<?php
define('BUYER_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';
require_once '../functions/properties.php';

requireBuyer();
$current_user = getCurrentUser();
$buyer_id = $current_user['id'];

// Get buyer statistics
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM favorites WHERE user_id = $buyer_id");
$total_favorites = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE buyer_id = $buyer_id");
$total_bookings = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE buyer_id = $buyer_id AND status = 'pending'");
$pending_bookings = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM inquiries WHERE user_id = $buyer_id");
$total_inquiries = mysqli_fetch_assoc($result)['total'];

// Recent favorites
$result = mysqli_query($conn, "SELECT p.*, pi.image_path as primary_image FROM favorites f
                               JOIN properties p ON f.property_id = p.id
                               LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1
                               WHERE f.user_id = $buyer_id ORDER BY f.created_at DESC LIMIT 4");
$recent_favorites = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Recent bookings
$result = mysqli_query($conn, "SELECT b.*, p.title, p.price FROM bookings b
                               JOIN properties p ON b.property_id = p.id
                               WHERE b.buyer_id = $buyer_id ORDER BY b.created_at DESC LIMIT 5");
$recent_bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'Dashboard';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Welcome back, <?php echo htmlspecialchars($current_user['name']); ?>!</h2>
    <p class="text-gray-600 mt-2">Here's what's happening with your account</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Saved Properties</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_favorites; ?></h3>
            </div>
            <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-heart text-2xl text-red-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <a href="<?php echo SITE_URL; ?>/buyer/favorites.php" class="text-sm text-blue-600 hover:underline">View favorites →</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Bookings</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_bookings; ?></h3>
            </div>
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-check text-2xl text-blue-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <span class="text-sm text-gray-600"><?php echo $pending_bookings; ?> pending</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Inquiries Sent</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total_inquiries; ?></h3>
            </div>
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-envelope text-2xl text-green-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <a href="<?php echo SITE_URL; ?>/buyer/inquiries.php" class="text-sm text-blue-600 hover:underline">View all →</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Browse More</p>
                <h3 class="text-xl font-bold text-gray-800 mt-2">Find Properties</h3>
            </div>
            <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-search text-2xl text-purple-600"></i>
            </div>
        </div>
        <div class="mt-4">
            <a href="<?php echo SITE_URL; ?>/properties.php" class="text-sm text-blue-600 hover:underline">Browse now →</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Saved Properties -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">Recently Saved</h2>
            <a href="<?php echo SITE_URL; ?>/buyer/favorites.php" class="text-sm text-blue-600 hover:underline">View All</a>
        </div>
        <?php if (!empty($recent_favorites)): ?>
        <div class="space-y-4">
            <?php foreach ($recent_favorites as $property): ?>
            <div class="flex items-center space-x-4 border-b pb-3">
                <div class="w-20 h-20 bg-gray-200 rounded flex-shrink-0 overflow-hidden">
                    <?php if ($property['primary_image']): ?>
                    <img src="<?php echo SITE_URL . '/' . $property['primary_image']; ?>" class="w-full h-full object-cover" alt="">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-home text-2xl text-gray-400"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800"><?php echo htmlspecialchars(truncateText($property['title'], 40)); ?></p>
                    <p class="text-sm text-blue-600 font-semibold"><?php echo formatPrice($property['price']); ?></p>
                </div>
                <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $property['id']; ?>" class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-8">
            <i class="fas fa-heart text-5xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">No saved properties yet</p>
            <a href="<?php echo SITE_URL; ?>/properties.php" class="text-blue-600 hover:underline text-sm">Start browsing</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Recent Bookings -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">Upcoming Visits</h2>
            <a href="<?php echo SITE_URL; ?>/buyer/bookings.php" class="text-sm text-blue-600 hover:underline">View All</a>
        </div>
        <?php if (!empty($recent_bookings)): ?>
        <div class="space-y-4">
            <?php foreach ($recent_bookings as $booking): ?>
            <div class="border-b pb-3">
                <div class="flex justify-between items-start mb-2">
                    <p class="font-semibold text-gray-800"><?php echo htmlspecialchars(truncateText($booking['title'], 35)); ?></p>
                    <span class="px-2 py-1 rounded-full text-xs <?php echo getStatusBadgeColor($booking['status']); ?>">
                        <?php echo ucfirst($booking['status']); ?>
                    </span>
                </div>
                <p class="text-sm text-gray-600">
                    <i class="fas fa-calendar mr-1"></i><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?>
                    <i class="fas fa-clock ml-3 mr-1"></i><?php echo date('H:i', strtotime($booking['visit_time'])); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-8">
            <i class="fas fa-calendar-check text-5xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">No upcoming visits</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-md p-8 text-white">
    <h2 class="text-2xl font-bold mb-4">Ready to find your dream home?</h2>
    <p class="mb-6">Browse our extensive collection of properties and find the perfect match for you.</p>
    <a href="<?php echo SITE_URL; ?>/properties.php" class="inline-block bg-white text-blue-600 px-6 py-3 rounded-lg hover:bg-gray-100 transition font-semibold">
        <i class="fas fa-search mr-2"></i>Browse Properties
    </a>
</div>

<?php require_once 'includes/footer.php'; ?>
