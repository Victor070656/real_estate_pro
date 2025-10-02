<?php
define('AGENT_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireAgent();
$current_user = getCurrentUser();

// Handle status update
if (isset($_POST['update_status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $status = sanitize($_POST['status']);
    $agent_notes = sanitize($_POST['agent_notes']);

    $stmt = mysqli_prepare($conn, "UPDATE bookings SET status = ?, agent_notes = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $status, $agent_notes, $booking_id);

    if (mysqli_stmt_execute($stmt)) {
        setFlash('success', 'Booking updated successfully!');
    } else {
        setFlash('error', 'Failed to update booking.');
    }

    header('Location: bookings.php');
    exit();
}

// Get bookings for agent's properties
$stmt = mysqli_prepare($conn, "SELECT b.*, p.title, p.address, p.city, p.state, u.name as buyer_name, u.email as buyer_email, u.phone as buyer_phone
                               FROM bookings b
                               JOIN properties p ON b.property_id = p.id
                               JOIN users u ON b.buyer_id = u.id
                               WHERE p.agent_id = ?
                               ORDER BY b.booking_date DESC, b.visit_time DESC");
mysqli_stmt_bind_param($stmt, "i", $current_user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'Bookings';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Property Viewings</h2>
    <p class="text-gray-600">Manage booking requests from buyers</p>
</div>

<?php if (empty($bookings)): ?>
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-calendar-check text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Bookings Yet</h3>
    <p class="text-gray-600">You'll see booking requests here when buyers schedule viewings.</p>
</div>
<?php else: ?>

<div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <p class="text-sm text-blue-800">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Total Bookings:</strong> <?php echo count($bookings); ?>
    </p>
</div>

<div class="space-y-4">
    <?php foreach ($bookings as $booking): ?>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start mb-4">
            <div class="flex-1">
                <h3 class="text-lg font-bold text-gray-800 mb-1"><?php echo htmlspecialchars($booking['title']); ?></h3>
                <p class="text-sm text-gray-600">
                    <i class="fas fa-map-marker-alt mr-1"></i>
                    <?php echo htmlspecialchars($booking['city'] . ', ' . $booking['state']); ?>
                </p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo getStatusBadgeColor($booking['status']); ?>">
                <?php echo ucfirst($booking['status']); ?>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="bg-gray-50 rounded p-3">
                <p class="text-xs text-gray-600 mb-1">Buyer Information</p>
                <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($booking['buyer_name']); ?></p>
                <p class="text-sm text-gray-600"><i class="fas fa-envelope mr-1"></i><?php echo htmlspecialchars($booking['buyer_email']); ?></p>
                <p class="text-sm text-gray-600"><i class="fas fa-phone mr-1"></i><?php echo htmlspecialchars($booking['buyer_phone']); ?></p>
            </div>

            <div class="bg-gray-50 rounded p-3">
                <p class="text-xs text-gray-600 mb-1">Viewing Details</p>
                <p class="text-sm text-gray-700"><i class="fas fa-calendar mr-1 text-blue-600"></i><strong>Date:</strong> <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></p>
                <p class="text-sm text-gray-700"><i class="fas fa-clock mr-1 text-blue-600"></i><strong>Time:</strong> <?php echo date('h:i A', strtotime($booking['visit_time'])); ?></p>
                <p class="text-xs text-gray-500 mt-1">Requested <?php echo timeAgo($booking['created_at']); ?></p>
            </div>
        </div>

        <?php if ($booking['notes']): ?>
        <div class="bg-blue-50 rounded p-3 mb-4">
            <p class="text-xs font-semibold text-gray-700 mb-1">Buyer's Notes:</p>
            <p class="text-sm text-gray-700"><?php echo htmlspecialchars($booking['notes']); ?></p>
        </div>
        <?php endif; ?>

        <?php if ($booking['agent_notes']): ?>
        <div class="bg-green-50 rounded p-3 mb-4">
            <p class="text-xs font-semibold text-gray-700 mb-1">Your Notes:</p>
            <p class="text-sm text-gray-700"><?php echo htmlspecialchars($booking['agent_notes'] ?? ""); ?></p>
        </div>
        <?php endif; ?>

        <!-- Update Form -->
        <form method="POST" action="" class="border-t pt-4">
            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="approved" <?php echo $booking['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="rejected" <?php echo $booking['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Your Notes (Optional)</label>
                    <input type="text" name="agent_notes" placeholder="Add notes..."
                           value="<?php echo htmlspecialchars($booking['agent_notes'] ?? ""); ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <button type="submit" name="update_status" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-1"></i>Update Booking
            </button>
        </form>
    </div>
    <?php endforeach; ?>
</div>


<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
