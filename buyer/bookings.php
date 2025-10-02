<?php
define('BUYER_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireBuyer();
$current_user = getCurrentUser();

// Handle cancel booking
if (isset($_GET['cancel'])) {
    $booking_id = (int)$_GET['cancel'];

    // Verify booking belongs to user
    $stmt = mysqli_prepare($conn, "SELECT id FROM bookings WHERE id = ? AND buyer_id = ? AND status = 'pending'");
    mysqli_stmt_bind_param($stmt, "ii", $booking_id, $current_user['id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $update = mysqli_prepare($conn, "UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        mysqli_stmt_bind_param($update, "i", $booking_id);
        if (mysqli_stmt_execute($update)) {
            setFlash('success', 'Booking cancelled successfully.');
        } else {
            setFlash('error', 'Failed to cancel booking.');
        }
    } else {
        setFlash('error', 'Booking not found or cannot be cancelled.');
    }

    header('Location: bookings.php');
    exit();
}

// Get bookings
$stmt = mysqli_prepare($conn, "SELECT b.*, p.title, p.price, p.address, p.city, p.state,
                               (SELECT image_path FROM property_images WHERE property_id = p.id AND is_primary = 1 LIMIT 1) as primary_image,
                               u.name as agent_name, u.phone as agent_phone
                               FROM bookings b
                               JOIN properties p ON b.property_id = p.id
                               JOIN users u ON p.agent_id = u.id
                               WHERE b.buyer_id = ?
                               ORDER BY b.booking_date DESC, b.visit_time DESC");
mysqli_stmt_bind_param($stmt, "i", $current_user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'My Bookings';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">My Bookings</h2>
    <p class="text-gray-600">Property viewing appointments</p>
</div>

<?php if (empty($bookings)): ?>
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-calendar-check text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Bookings Yet</h3>
    <p class="text-gray-600 mb-6">You haven't scheduled any property viewings.</p>
    <a href="<?php echo SITE_URL; ?>/properties.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-search mr-2"></i>Browse Properties
    </a>
</div>
<?php else: ?>
<div class="space-y-4">
    <?php foreach ($bookings as $booking): ?>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="flex flex-col md:flex-row">
            <!-- Property Image -->
            <div class="md:w-1/4 h-48 md:h-auto">
                <?php if ($booking['primary_image']): ?>
                <img src="<?php echo SITE_URL . '/' . $booking['primary_image']; ?>"
                     alt="<?php echo htmlspecialchars($booking['title']); ?>"
                     class="w-full h-full object-cover">
                <?php else: ?>
                <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                    <i class="fas fa-home text-5xl text-gray-400"></i>
                </div>
                <?php endif; ?>
            </div>

            <!-- Booking Details -->
            <div class="flex-1 p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-1">
                            <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $booking['property_id']; ?>" class="hover:text-blue-600">
                                <?php echo htmlspecialchars($booking['title']); ?>
                            </a>
                        </h3>
                        <p class="text-gray-600">
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            <?php echo htmlspecialchars($booking['city'] . ', ' . $booking['state']); ?>
                        </p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold <?php echo getStatusBadgeColor($booking['status']); ?>">
                        <?php echo ucfirst($booking['status']); ?>
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-calendar mr-2 text-blue-600"></i>
                            <strong>Date:</strong> <?php echo date('l, F d, Y', strtotime($booking['booking_date'])); ?>
                        </p>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-clock mr-2 text-blue-600"></i>
                            <strong>Time:</strong> <?php echo date('h:i A', strtotime($booking['visit_time'])); ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-user-tie mr-2 text-blue-600"></i>
                            <strong>Agent:</strong> <?php echo htmlspecialchars($booking['agent_name']); ?>
                        </p>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2 text-blue-600"></i>
                            <strong>Phone:</strong> <?php echo htmlspecialchars($booking['agent_phone']); ?>
                        </p>
                    </div>
                </div>

                <?php if ($booking['notes']): ?>
                <div class="bg-gray-50 rounded p-3 mb-4">
                    <p class="text-sm text-gray-700"><strong>Your Notes:</strong> <?php echo htmlspecialchars($booking['notes']); ?></p>
                </div>
                <?php endif; ?>

                <?php if ($booking['agent_notes']): ?>
                <div class="bg-blue-50 rounded p-3 mb-4">
                    <p class="text-sm text-gray-700"><strong>Agent's Notes:</strong> <?php echo htmlspecialchars($booking['agent_notes']); ?></p>
                </div>
                <?php endif; ?>

                <div class="flex items-center space-x-3">
                    <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $booking['property_id']; ?>"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                        <i class="fas fa-eye mr-1"></i>View Property
                    </a>

                    <?php if ($booking['status'] == 'pending'): ?>
                    <a href="bookings.php?cancel=<?php echo $booking['id']; ?>"
                       onclick="return confirm('Are you sure you want to cancel this booking?')"
                       class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                        <i class="fas fa-times mr-1"></i>Cancel Booking
                    </a>
                    <?php endif; ?>

                    <span class="text-xs text-gray-500">
                        <i class="fas fa-clock mr-1"></i>Booked <?php echo timeAgo($booking['created_at']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <p class="text-sm text-blue-800">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Total Bookings:</strong> <?php echo count($bookings); ?>
    </p>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
