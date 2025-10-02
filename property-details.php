<?php
require_once 'config/config.php';
require_once 'config/auth.php';
require_once 'functions/helpers.php';
require_once 'functions/properties.php';
require_once 'functions/favorites.php';

// Get property ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: ' . SITE_URL . '/properties.php');
    exit();
}

$property_id = (int)$_GET['id'];
$property = getPropertyById($property_id);

if (!$property) {
    header('Location: ' . SITE_URL . '/properties.php');
    exit();
}

// Get property images
$images = getPropertyImages($property_id);

// Parse amenities
$amenities = json_decode($property['amenities'], true) ?: [];

// Check if favorited (for logged in buyers)
$is_favorited = false;
if (isLoggedIn() && hasRole('buyer')) {
    $is_favorited = isFavorite($_SESSION['user_id'], $property_id);
}

$page_title = $property['title'];
require_once 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-sm">
            <a href="<?php echo SITE_URL; ?>/index.php" class="text-blue-600 hover:underline">Home</a>
            <span class="mx-2 text-gray-500">/</span>
            <a href="<?php echo SITE_URL; ?>/properties.php" class="text-blue-600 hover:underline">Properties</a>
            <span class="mx-2 text-gray-500">/</span>
            <span class="text-gray-700"><?php echo htmlspecialchars($property['title']); ?></span>
        </nav>
    </div>
</div>

<!-- Property Details -->
<section class="py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Image Gallery -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                    <?php if (!empty($images)): ?>
                    <div class="relative">
                        <img id="mainImage" src="<?php echo SITE_URL . '/' . $images[0]['image_path']; ?>"
                             alt="<?php echo htmlspecialchars($property['title']); ?>"
                             class="w-full h-96 object-cover">

                        <?php if ($property['featured']): ?>
                        <span class="absolute top-4 left-4 bg-yellow-500 text-white px-4 py-2 rounded-full font-semibold">
                            <i class="fas fa-star mr-1"></i>Featured
                        </span>
                        <?php endif; ?>

                        <span class="absolute top-4 right-4 bg-blue-600 text-white px-4 py-2 rounded-full font-semibold">
                            For <?php echo ucfirst($property['property_type']); ?>
                        </span>
                    </div>

                    <?php if (count($images) > 1): ?>
                    <div class="p-4 grid grid-cols-4 gap-2">
                        <?php foreach ($images as $index => $image): ?>
                        <img src="<?php echo SITE_URL . '/' . $image['image_path']; ?>"
                             alt="Property image"
                             class="w-full h-20 object-cover rounded cursor-pointer hover:opacity-75 transition"
                             onclick="document.getElementById('mainImage').src='<?php echo SITE_URL . '/' . $image['image_path']; ?>'">
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <div class="w-full h-96 bg-gray-300 flex items-center justify-center">
                        <i class="fas fa-home text-9xl text-gray-400"></i>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Property Information -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($property['title']); ?></h1>
                            <p class="text-gray-600 text-lg">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                <?php echo htmlspecialchars($property['address'] . ', ' . $property['city'] . ', ' . $property['state'] . ' ' . $property['zip']); ?>
                            </p>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold text-blue-600"><?php echo formatPrice($property['price']); ?></div>
                            <div class="text-gray-600"><?php echo $property['property_type'] == 'rent' ? 'per month' : ''; ?></div>
                        </div>
                    </div>

                    <!-- Property Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-6 border-t border-b">
                        <div class="text-center">
                            <i class="fas fa-bed text-3xl text-blue-600 mb-2"></i>
                            <div class="font-semibold text-gray-800"><?php echo $property['bedrooms']; ?> Bedrooms</div>
                        </div>
                        <div class="text-center">
                            <i class="fas fa-bath text-3xl text-blue-600 mb-2"></i>
                            <div class="font-semibold text-gray-800"><?php echo $property['bathrooms']; ?> Bathrooms</div>
                        </div>
                        <div class="text-center">
                            <i class="fas fa-ruler-combined text-3xl text-blue-600 mb-2"></i>
                            <div class="font-semibold text-gray-800"><?php echo number_format($property['sqft']); ?> sqft</div>
                        </div>
                        <div class="text-center">
                            <i class="fas fa-car text-3xl text-blue-600 mb-2"></i>
                            <div class="font-semibold text-gray-800"><?php echo $property['parking_spaces']; ?> Parking</div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="py-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Description</h2>
                        <p class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                    </div>

                    <!-- Property Details -->
                    <div class="py-6 border-t">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Property Details</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="font-semibold text-gray-700">Property Type:</span>
                                <span class="text-gray-600"><?php echo ucfirst($property['property_type']); ?></span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Category:</span>
                                <span class="text-gray-600"><?php echo htmlspecialchars($property['category_name']); ?></span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Year Built:</span>
                                <span class="text-gray-600"><?php echo $property['year_built']; ?></span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Status:</span>
                                <span class="px-3 py-1 rounded-full text-sm <?php echo getStatusBadgeColor($property['status']); ?>">
                                    <?php echo ucfirst($property['status']); ?>
                                </span>
                            </div>
                            <div>
                                <span class="font-semibold text-gray-700">Views:</span>
                                <span class="text-gray-600"><?php echo number_format($property['views']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Amenities -->
                    <?php if (!empty($amenities)): ?>
                    <div class="py-6 border-t">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Amenities</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <?php foreach ($amenities as $amenity): ?>
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                <span class="text-gray-700"><?php echo htmlspecialchars($amenity); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Agent Card -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6 sticky top-20">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Contact Agent</h3>

                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                            <?php echo substr($property['agent_name'], 0, 1); ?>
                        </div>
                        <div class="ml-4">
                            <div class="font-semibold text-gray-800"><?php echo htmlspecialchars($property['agent_name']); ?></div>
                            <div class="text-sm text-gray-600">Real Estate Agent</div>
                        </div>
                    </div>

                    <div class="space-y-2 mb-6">
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-phone mr-3 text-blue-600"></i>
                            <span><?php echo htmlspecialchars($property['agent_phone']); ?></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-envelope mr-3 text-blue-600"></i>
                            <span><?php echo htmlspecialchars($property['agent_email']); ?></span>
                        </div>
                    </div>

                    <?php if (isLoggedIn() && hasRole('buyer')): ?>
                    <!-- Favorite Button -->
                    <button id="favoriteBtn" onclick="toggleFavorite(<?php echo $property_id; ?>)"
                            class="w-full py-3 rounded-lg transition mb-3 <?php echo $is_favorited ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-200 hover:bg-gray-300'; ?> text-white">
                        <i class="fas fa-heart mr-2"></i>
                        <span id="favoriteBtnText"><?php echo $is_favorited ? 'Remove from Favorites' : 'Add to Favorites'; ?></span>
                    </button>

                    <!-- Schedule Viewing Button -->
                    <button onclick="document.getElementById('bookingModal').classList.remove('hidden')"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition mb-3">
                        <i class="fas fa-calendar-alt mr-2"></i>Schedule Viewing
                    </button>

                    <!-- Send Inquiry Button -->
                    <button onclick="document.getElementById('inquiryModal').classList.remove('hidden')"
                            class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-envelope mr-2"></i>Send Inquiry
                    </button>
                    <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/login.php" class="block w-full text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login to Contact
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Share -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Share Property</h3>
                    <div class="flex space-x-3">
                        <a href="#" class="flex-1 text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="flex-1 text-center bg-blue-400 text-white py-2 rounded-lg hover:bg-blue-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="flex-1 text-center bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">
                            <i class="fab fa-pinterest"></i>
                        </a>
                        <a href="#" class="flex-1 text-center bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Booking Modal -->
<div id="bookingModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-2xl font-bold text-gray-800">Schedule Viewing</h3>
            <button onclick="document.getElementById('bookingModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form action="<?php echo SITE_URL; ?>/buyer/process-booking.php" method="POST">
            <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Preferred Date</label>
                <input type="date" name="booking_date" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Preferred Time</label>
                <input type="time" name="visit_time" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Notes (Optional)</label>
                <textarea name="notes" rows="3" placeholder="Any special requests..."
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
                Submit Booking Request
            </button>
        </form>
    </div>
</div>

<!-- Inquiry Modal -->
<div id="inquiryModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-2xl font-bold text-gray-800">Send Inquiry</h3>
            <button onclick="document.getElementById('inquiryModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <form action="<?php echo SITE_URL; ?>/buyer/process-inquiry.php" method="POST">
            <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Your Message</label>
                <textarea name="message" rows="5" required placeholder="I'm interested in this property..."
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition">
                Send Inquiry
            </button>
        </form>
    </div>
</div>
<script>
function toggleFavorite(propertyId) {
    const btn = document.getElementById('favoriteBtn');
    const btnText = document.getElementById('favoriteBtnText');

    // Send AJAX request
    fetch('<?php echo SITE_URL; ?>/api/toggle-favorite.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'property_id=' + propertyId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update button appearance
            if (data.favorited) {
                btn.className = 'w-full py-3 rounded-lg transition mb-3 bg-red-600 hover:bg-red-700 text-white';
                btnText.textContent = 'Remove from Favorites';
            } else {
                btn.className = 'w-full py-3 rounded-lg transition mb-3 bg-gray-200 hover:bg-gray-300 text-white';
                btnText.textContent = 'Add to Favorites';
            }

            // Show success message (optional)
            alert(data.message);
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>

