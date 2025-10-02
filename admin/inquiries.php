<?php
define('ADMIN_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireAdmin();
$current_user = getCurrentUser();

// Handle delete
if (isset($_GET['delete'])) {
    $inquiry_id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM inquiries WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $inquiry_id);
    if (mysqli_stmt_execute($stmt)) {
        setFlash('success', 'Inquiry deleted successfully!');
    } else {
        setFlash('error', 'Failed to delete inquiry.');
    }
    header('Location: inquiries.php');
    exit();
}

// Get all inquiries
$query = "SELECT i.*, p.title, p.city, p.state,
          u_sender.name as sender_name, u_sender.email as sender_email, u_sender.phone as sender_phone,
          u_agent.name as agent_name
          FROM inquiries i
          JOIN properties p ON i.property_id = p.id
          JOIN users u_sender ON i.user_id = u_sender.id
          JOIN users u_agent ON p.agent_id = u_agent.id
          ORDER BY i.created_at DESC";
$result = mysqli_query($conn, $query);
$inquiries = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'All Inquiries';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">All Inquiries</h2>
    <p class="text-gray-600">Monitor all property inquiries and messages</p>
</div>

<?php if (empty($inquiries)): ?>
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-envelope-open text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Inquiries Yet</h3>
    <p class="text-gray-600">No inquiries have been sent.</p>
</div>
<?php else: ?>
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">ID</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Property</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Sender</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Agent</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Message</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Response</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Status</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Created</th>
                    <th class="text-left py-3 px-6 text-gray-700 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inquiries as $inquiry): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-4 px-6"><?php echo $inquiry['id']; ?></td>
                    <td class="py-4 px-6">
                        <div class="font-medium text-gray-800"><?php echo htmlspecialchars(truncateText($inquiry['title'], 30)); ?></div>
                        <div class="text-sm text-gray-600"><?php echo htmlspecialchars($inquiry['city'] . ', ' . $inquiry['state']); ?></div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-medium text-gray-800"><?php echo htmlspecialchars($inquiry['sender_name']); ?></div>
                        <div class="text-sm text-gray-600"><?php echo htmlspecialchars($inquiry['sender_email']); ?></div>
                        <div class="text-sm text-gray-600"><?php echo htmlspecialchars($inquiry['sender_phone']); ?></div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="text-gray-700"><?php echo htmlspecialchars($inquiry['agent_name']); ?></div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="text-sm text-gray-700 max-w-xs">
                            <?php echo htmlspecialchars(truncateText($inquiry['message'], 80)); ?>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <?php if ($inquiry['agent_response']): ?>
                        <div class="text-sm text-gray-700 max-w-xs">
                            <?php echo htmlspecialchars(truncateText($inquiry['response'], 60)); ?>
                        </div>
                        <?php else: ?>
                        <span class="text-xs text-gray-400 italic">No response yet</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo getStatusBadgeColor($inquiry['status']); ?>">
                            <?php echo ucfirst($inquiry['status']); ?>
                        </span>
                    </td>
                    <td class="py-4 px-6 text-gray-600 text-sm">
                        <?php echo timeAgo($inquiry['created_at']); ?>
                    </td>
                    <td class="py-4 px-6">
                        <a href="inquiries.php?delete=<?php echo $inquiry['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this inquiry?')"
                           class="text-red-600 hover:text-red-800"
                           title="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm text-blue-800">
        <div><strong>Total:</strong> <?php echo count($inquiries); ?></div>
        <div><strong>Pending:</strong> <?php echo count(array_filter($inquiries, fn($i) => $i['status'] == 'pending')); ?></div>
        <div><strong>Responded:</strong> <?php echo count(array_filter($inquiries, fn($i) => $i['status'] == 'responded')); ?></div>
        <div><strong>Closed:</strong> <?php echo count(array_filter($inquiries, fn($i) => $i['status'] == 'closed')); ?></div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
