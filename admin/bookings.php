<?php
define('ADMIN_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireAdmin();
$current_user = getCurrentUser();

// Get all bookings
$query = "SELECT b.*, p.title, p.price, p.city, p.state,
          u_buyer.name as buyer_name, u_buyer.email as buyer_email, u_buyer.phone as buyer_phone,
          u_agent.name as agent_name
          FROM bookings b
          JOIN properties p ON b.property_id = p.id
          JOIN users u_buyer ON b.buyer_id = u_buyer.id
          JOIN users u_agent ON p.agent_id = u_agent.id
          ORDER BY b.created_at DESC";
$result = mysqli_query($conn, $query);
$bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'All Bookings';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">All Bookings</h2>
    <p class="text-gray-600">Monitor all property viewing requests</p>
</div>

<?php if (empty($bookings)): ?>
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-calendar-check text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Bookings Yet</h3>
    <p class="text-gray-600">No booking requests have been made.</p>
</div>
<?php else: ?>
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">ID</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Property</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Buyer</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Agent</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Date & Time</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Status</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Created</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-4 px-6"><?php echo $booking['id']; ?></td>
                    <td class="py-4 px-6">
                        <div class="font-medium text-gray-800"><?php echo htmlspecialchars(truncateText($booking['title'], 40)); ?></div>
                        <div class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['city'] . ', ' . $booking['state']); ?></div>
                        <div class="text-sm text-blue-600"><?php echo formatPrice($booking['price']); ?></div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-medium text-gray-800"><?php echo htmlspecialchars($booking['buyer_name']); ?></div>
                        <div class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['buyer_email']); ?></div>
                        <div class="text-sm text-gray-600"><?php echo htmlspecialchars($booking['buyer_phone']); ?></div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="text-gray-700"><?php echo htmlspecialchars($booking['agent_name']); ?></div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="text-gray-700">
                            <i class="fas fa-calendar mr-1 text-blue-600"></i>
                            <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?>
                        </div>
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-clock mr-1"></i>
                            <?php echo date('h:i A', strtotime($booking['visit_time'])); ?>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo getStatusBadgeColor($booking['status']); ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                    </td>
                    <td class="py-4 px-6 text-gray-600 text-sm">
                        <?php echo timeAgo($booking['created_at']); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm text-blue-800">
        <div><strong>Total:</strong> <?php echo count($bookings); ?></div>
        <div><strong>Pending:</strong> <?php echo count(array_filter($bookings, fn($b) => $b['status'] == 'pending')); ?></div>
        <div><strong>Approved:</strong> <?php echo count(array_filter($bookings, fn($b) => $b['status'] == 'approved')); ?></div>
        <div><strong>Completed:</strong> <?php echo count(array_filter($bookings, fn($b) => $b['status'] == 'completed')); ?></div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
