<?php
define('BUYER_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';
require_once '../functions/favorites.php';

requireBuyer();
$current_user = getCurrentUser();

// Handle remove from favorites
if (isset($_GET['remove'])) {
    $property_id = (int)$_GET['remove'];
    $result = removeFromFavorites($current_user['id'], $property_id);
    setFlash($result['success'] ? 'success' : 'error', $result['message']);
    header('Location: favorites.php');
    exit();
}

// Get favorites
$favorites = getUserFavorites($current_user['id']);

$page_title = 'My Favorites';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Saved Properties</h2>
    <p class="text-gray-600">Properties you've marked as favorites</p>
</div>

<?php if (empty($favorites)): ?>
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <i class="fas fa-heart text-6xl text-gray-300 mb-4"></i>
    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Saved Properties</h3>
    <p class="text-gray-600 mb-6">Start browsing and save properties you're interested in.</p>
    <a href="<?php echo SITE_URL; ?>/properties.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-search mr-2"></i>Browse Properties
    </a>
</div>
<?php else: ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($favorites as $property): ?>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Property Image -->
        <div class="relative h-56 overflow-hidden">
            <?php if ($property['primary_image']): ?>
            <img src="<?php echo SITE_URL . '/' . $property['primary_image']; ?>"
                 alt="<?php echo htmlspecialchars($property['title']); ?>"
                 class="w-full h-full object-cover">
            <?php else: ?>
            <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                <i class="fas fa-home text-6xl text-gray-400"></i>
            </div>
            <?php endif; ?>

            <?php if ($property['featured']): ?>
            <span class="absolute top-4 left-4 bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                <i class="fas fa-star mr-1"></i>Featured
            </span>
            <?php endif; ?>

            <span class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                For <?php echo ucfirst($property['property_type']); ?>
            </span>

            <!-- Remove from favorites button -->
            <a href="favorites.php?remove=<?php echo $property['id']; ?>"
               onclick="return confirm('Remove from favorites?')"
               class="absolute bottom-4 right-4 w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition"
               title="Remove from favorites">
                <i class="fas fa-heart"></i>
            </a>
        </div>

        <!-- Property Details -->
        <div class="p-5">
            <div class="text-2xl font-bold text-blue-600 mb-2"><?php echo formatPrice($property['price']); ?></div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $property['id']; ?>" class="hover:text-blue-600">
                    <?php echo htmlspecialchars($property['title']); ?>
                </a>
            </h3>
            <p class="text-gray-600 mb-3">
                <i class="fas fa-map-marker-alt mr-1"></i>
                <?php echo htmlspecialchars($property['city'] . ', ' . $property['state']); ?>
            </p>

            <!-- Property Features -->
            <div class="flex items-center justify-between text-gray-600 text-sm mb-4 pb-4 border-b">
                <div class="flex items-center">
                    <i class="fas fa-bed mr-1"></i>
                    <span><?php echo $property['bedrooms']; ?></span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-bath mr-1"></i>
                    <span><?php echo $property['bathrooms']; ?></span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-ruler-combined mr-1"></i>
                    <span><?php echo number_format($property['sqft']); ?> sqft</span>
                </div>
            </div>

            <div class="text-xs text-gray-500 mb-3">
                <i class="fas fa-clock mr-1"></i>Saved <?php echo timeAgo($property['favorited_at']); ?>
            </div>

            <!-- Actions -->
            <div class="grid grid-cols-2 gap-2">
                <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $property['id']; ?>"
                   class="text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                    View Details
                </a>
                <a href="favorites.php?remove=<?php echo $property['id']; ?>"
                   onclick="return confirm('Remove from favorites?')"
                   class="text-center bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition text-sm">
                    <i class="fas fa-trash mr-1"></i>Remove
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <p class="text-sm text-blue-800">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Total Saved Properties:</strong> <?php echo count($favorites); ?>
    </p>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
