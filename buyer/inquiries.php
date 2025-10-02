<?php
define('BUYER_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireBuyer();
$current_user = getCurrentUser();

// Get inquiries
$stmt = mysqli_prepare($conn, "SELECT i.*, p.title, p.price,
                               (SELECT image_path FROM property_images WHERE property_id = p.id AND is_primary = 1 LIMIT 1) as primary_image,
                               u.name as agent_name
                               FROM inquiries i
                               JOIN properties p ON i.property_id = p.id
                               JOIN users u ON p.agent_id = u.id
                               WHERE i.user_id = ?
                               ORDER BY i.created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $current_user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$inquiries = mysqli_fetch_all($result, MYSQLI_ASSOC);

$page_title = 'My Inquiries';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">My Inquiries</h2>
    <p class="text-gray-600">Messages sent to property agents</p>
</div>

<?php if (empty($inquiries)): ?>
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-envelope text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Inquiries Yet</h3>
    <p class="text-gray-600 mb-6">You haven't sent any inquiries to agents.</p>
    <a href="<?php echo SITE_URL; ?>/properties.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-search mr-2"></i>Browse Properties
    </a>
</div>
<?php else: ?>
<div class="space-y-4">
    <?php foreach ($inquiries as $inquiry): ?>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-start space-x-4 flex-1">
                <!-- Property Thumbnail -->
                <div class="w-24 h-24 bg-gray-200 rounded flex-shrink-0 overflow-hidden">
                    <?php if ($inquiry['primary_image']): ?>
                    <img src="<?php echo SITE_URL . '/' . $inquiry['primary_image']; ?>"
                         alt="<?php echo htmlspecialchars($inquiry['title']); ?>"
                         class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-home text-3xl text-gray-400"></i>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Inquiry Info -->
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-gray-800 mb-1">
                        <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $inquiry['property_id']; ?>" class="hover:text-blue-600">
                            <?php echo htmlspecialchars($inquiry['title']); ?>
                        </a>
                    </h3>
                    <p class="text-sm text-gray-600 mb-2">
                        <i class="fas fa-user-tie mr-1"></i>Agent: <?php echo htmlspecialchars($inquiry['agent_name']); ?>
                    </p>
                    <p class="text-xs text-gray-500">
                        <i class="fas fa-clock mr-1"></i>Sent <?php echo timeAgo($inquiry['created_at']); ?>
                    </p>
                </div>
            </div>

            <!-- Status Badge -->
            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo getStatusBadgeColor($inquiry['status']); ?>">
                <?php echo ucfirst($inquiry['status']); ?>
            </span>
        </div>

        <!-- Your Message -->
        <div class="bg-gray-50 rounded-lg p-4 mb-4">
            <p class="text-sm font-semibold text-gray-700 mb-2">Your Message:</p>
            <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
        </div>

        <!-- Agent Response -->
        <?php if ($inquiry['agent_response']): ?>
        <div class="bg-blue-50 rounded-lg p-4 mb-4">
            <p class="text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-reply mr-1 text-blue-600"></i>Agent's Response:
            </p>
            <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($inquiry['agent_response'])); ?></p>
        </div>
        <?php else: ?>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
            <p class="text-sm text-yellow-800">
                <i class="fas fa-hourglass-half mr-1"></i>
                Waiting for agent response...
            </p>
        </div>
        <?php endif; ?>

        <!-- Action Button -->
        <div class="mt-4">
            <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $inquiry['property_id']; ?>"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                <i class="fas fa-eye mr-1"></i>View Property
            </a>
        </div>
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
