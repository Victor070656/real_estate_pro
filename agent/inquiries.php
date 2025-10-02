<?php
define('AGENT_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireAgent();
$current_user = getCurrentUser();

// Handle response
if (isset($_POST['send_response'])) {
    $inquiry_id = (int)$_POST['inquiry_id'];
    $response = sanitize($_POST['response']);
    $status = sanitize($_POST['status']);

    $stmt = mysqli_prepare($conn, "UPDATE inquiries SET agent_response = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $response, $status, $inquiry_id);

    if (mysqli_stmt_execute($stmt)) {
        setFlash('success', 'Response sent successfully!');
    } else {
        setFlash('error', 'Failed to send response.');
    }

    header('Location: inquiries.php');
    exit();
}

// Get inquiries for agent's properties
$stmt = mysqli_prepare($conn, "SELECT i.*, p.title, u.name as buyer_name, u.email as buyer_email, u.phone as buyer_phone
                               FROM inquiries i
                               JOIN properties p ON i.property_id = p.id
                               JOIN users u ON i.user_id = u.id
                               WHERE p.agent_id = ?
                               ORDER BY i.created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $current_user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$inquiries = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'Inquiries';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Property Inquiries</h2>
    <p class="text-gray-600">Messages from potential buyers</p>
</div>

<?php if (empty($inquiries)): ?>
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-envelope text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Inquiries Yet</h3>
    <p class="text-gray-600">You'll see buyer inquiries here when they contact you.</p>
</div>
<?php else: ?>
<div class="space-y-4">
    <?php foreach ($inquiries as $inquiry): ?>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start mb-4">
            <div class="flex-1">
                <h3 class="text-lg font-bold text-gray-800 mb-1"><?php echo htmlspecialchars($inquiry['title']); ?></h3>
                <p class="text-sm text-gray-600">
                    <i class="fas fa-user mr-1"></i><?php echo htmlspecialchars($inquiry['buyer_name']); ?>
                    <span class="mx-2">•</span>
                    <i class="fas fa-envelope mr-1"></i><?php echo htmlspecialchars($inquiry['buyer_email']); ?>
                    <span class="mx-2">•</span>
                    <i class="fas fa-phone mr-1"></i><?php echo htmlspecialchars($inquiry['buyer_phone']); ?>
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-clock mr-1"></i>Received <?php echo timeAgo($inquiry['created_at']); ?>
                </p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo getStatusBadgeColor($inquiry['status']); ?>">
                <?php echo ucfirst($inquiry['status']); ?>
            </span>
        </div>

        <!-- Buyer's Message -->
        <div class="bg-blue-50 rounded-lg p-4 mb-4">
            <p class="text-xs font-semibold text-gray-700 mb-2">Buyer's Message:</p>
            <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
        </div>

        <!-- Agent's Response -->
        <?php if ($inquiry['agent_response']): ?>
        <div class="bg-green-50 rounded-lg p-4 mb-4">
            <p class="text-xs font-semibold text-gray-700 mb-2">Your Response:</p>
            <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($inquiry['agent_response'])); ?></p>
        </div>
        <?php endif; ?>

        <!-- Response Form -->
        <form method="POST" action="" class="border-t pt-4">
            <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['id']; ?>">

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Your Response</label>
                <textarea name="response" rows="3" required placeholder="Type your response here..."
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($inquiry['agent_response'] ?? ""); ?></textarea>
            </div>

            <div class="flex items-center space-x-3">
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="read" <?php echo $inquiry['status'] == 'read' ? 'selected' : ''; ?>>Mark as Read</option>
                    <option value="responded" <?php echo $inquiry['status'] == 'responded' ? 'selected' : ''; ?>>Responded</option>
                    <option value="closed" <?php echo $inquiry['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                </select>

                <button type="submit" name="send_response" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-paper-plane mr-1"></i>Send Response
                </button>

                <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $inquiry['property_id']; ?>"
                   class="text-blue-600 hover:underline text-sm">
                    <i class="fas fa-eye mr-1"></i>View Property
                </a>
            </div>
        </form>
    </div>
    <?php endforeach; ?>
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <p class="text-sm text-blue-800">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Total Inquiries:</strong> <?php echo count($inquiries); ?>
    </p>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
