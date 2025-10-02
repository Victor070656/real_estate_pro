<?php
define('AGENT_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';
require_once '../functions/properties.php';

requireAgent();
$current_user = getCurrentUser();

// Handle delete
if (isset($_GET['delete'])) {
    $property_id = (int)$_GET['delete'];

    // Verify property belongs to agent
    $stmt = mysqli_prepare($conn, "SELECT id FROM properties WHERE id = ? AND agent_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $property_id, $current_user['id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        if (deleteProperty($property_id)) {
            setFlash('success', 'Property deleted successfully!');
        } else {
            setFlash('error', 'Failed to delete property.');
        }
    } else {
        setFlash('error', 'Property not found.');
    }

    header('Location: properties.php');
    exit();
}

// Get agent's properties
$properties = getAllProperties(['agent_id' => $current_user['id']]);

$page_title = 'My Properties';
require_once 'includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">My Properties</h2>
        <p class="text-gray-600">Manage your property listings</p>
    </div>
    <a href="<?php echo SITE_URL; ?>/agent/add-property.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i>Add New Property
    </a>
</div>

<?php if (empty($properties)): ?>
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-building text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Properties Listed</h3>
    <p class="text-gray-600 mb-6">Start adding properties to grow your portfolio.</p>
    <a href="<?php echo SITE_URL; ?>/agent/add-property.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i>Add Your First Property
    </a>
</div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($properties as $property): ?>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Property Image -->
        <div class="relative h-48 overflow-hidden">
            <?php if ($property['primary_image']): ?>
            <img src="<?php echo SITE_URL . '/' . $property['primary_image']; ?>"
                 alt="<?php echo htmlspecialchars($property['title']); ?>"
                 class="w-full h-full object-cover">
            <?php else: ?>
            <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                <i class="fas fa-home text-5xl text-gray-400"></i>
            </div>
            <?php endif; ?>

            <?php if ($property['featured']): ?>
            <span class="absolute top-2 left-2 bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-semibold">
                <i class="fas fa-star mr-1"></i>Featured
            </span>
            <?php endif; ?>

            <span class="absolute top-2 right-2 bg-blue-600 text-white px-2 py-1 rounded-full text-xs font-semibold">
                For <?php echo ucfirst($property['property_type']); ?>
            </span>

            <span class="absolute bottom-2 left-2 px-2 py-1 rounded-full text-xs font-semibold <?php echo getStatusBadgeColor($property['status']); ?>">
                <?php echo ucfirst($property['status']); ?>
            </span>
        </div>

        <!-- Property Details -->
        <div class="p-4">
            <div class="text-xl font-bold text-blue-600 mb-2"><?php echo formatPrice($property['price']); ?></div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars(truncateText($property['title'], 50)); ?></h3>
            <p class="text-sm text-gray-600 mb-3">
                <i class="fas fa-map-marker-alt mr-1"></i>
                <?php echo htmlspecialchars($property['city'] . ', ' . $property['state']); ?>
            </p>

            <!-- Stats -->
            <div class="flex items-center justify-between text-gray-600 text-sm mb-3 pb-3 border-b">
                <div><i class="fas fa-bed mr-1"></i><?php echo $property['bedrooms']; ?></div>
                <div><i class="fas fa-bath mr-1"></i><?php echo $property['bathrooms']; ?></div>
                <div><i class="fas fa-ruler-combined mr-1"></i><?php echo number_format($property['sqft']); ?> sqft</div>
            </div>

            <div class="text-xs text-gray-500 mb-3">
                <i class="fas fa-eye mr-1"></i><?php echo $property['views']; ?> views
                <span class="mx-2">•</span>
                <i class="fas fa-clock mr-1"></i><?php echo timeAgo($property['created_at']); ?>
            </div>

            <!-- Actions -->
            <div class="grid grid-cols-3 gap-2">
                <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $property['id']; ?>"
                   class="text-center bg-green-600 text-white py-2 rounded hover:bg-green-700 transition text-sm"
                   title="View">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="<?php echo SITE_URL; ?>/agent/edit-property.php?id=<?php echo $property['id']; ?>"
                   class="text-center bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition text-sm"
                   title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <a href="properties.php?delete=<?php echo $property['id']; ?>"
                   onclick="return confirm('Are you sure you want to delete this property?')"
                   class="text-center bg-red-600 text-white py-2 rounded hover:bg-red-700 transition text-sm"
                   title="Delete">
                    <i class="fas fa-trash"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <p class="text-sm text-blue-800">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Total Properties:</strong> <?php echo count($properties); ?>
    </p>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
