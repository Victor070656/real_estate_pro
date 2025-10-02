<?php
define('AGENT_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';
require_once '../functions/properties.php';

requireAgent();
$current_user = getCurrentUser();

// Get property ID
if (!isset($_GET['id'])) {
    header('Location: properties.php');
    exit();
}

$property_id = (int)$_GET['id'];

// Get property details
$property = getPropertyById($property_id);

// Check if property exists and belongs to current agent
if (!$property || $property['agent_id'] != $current_user['id']) {
    setFlash('error', 'Property not found or access denied.');
    header('Location: properties.php');
    exit();
}

// Get property images
$stmt = mysqli_prepare($conn, "SELECT * FROM property_images WHERE property_id = ? ORDER BY display_order ASC");
mysqli_stmt_bind_param($stmt, "i", $property_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$property_images = mysqli_fetch_all($result, MYSQLI_ASSOC);

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $data = [
        'category_id' => (int)$_POST['category_id'],
        'title' => sanitize($_POST['title']),
        'description' => sanitize($_POST['description']),
        'property_type' => sanitize($_POST['property_type']),
        'price' => (float)$_POST['price'],
        'bedrooms' => (int)$_POST['bedrooms'],
        'bathrooms' => (int)$_POST['bathrooms'],
        'sqft' => (int)$_POST['sqft'],
        'location' => sanitize($_POST['location']),
        'address' => sanitize($_POST['address']),
        'city' => sanitize($_POST['city']),
        'state' => sanitize($_POST['state']),
        'zip' => sanitize($_POST['zip']),
        'year_built' => (int)$_POST['year_built'],
        'parking_spaces' => (int)$_POST['parking_spaces'],
        'amenities' => json_encode(array_filter(array_map('trim', explode(',', $_POST['amenities'])))),
        'featured' => isset($_POST['featured']) ? 1 : 0,
        'status' => sanitize($_POST['status'])
    ];

    // Validate required fields
    if (empty($data['title']) || empty($data['price']) || empty($data['city'])) {
        $error = 'Please fill in all required fields.';
    } else {
        // Update property
        $updated = updateProperty($property_id, $data);

        if ($updated) {
            // Handle new image upload if provided
            if (isset($_FILES['images']) && $_FILES['images']['name'][0] != '') {
                $upload_dir = PROPERTY_IMAGES_PATH;

                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $uploaded_count = count($property_images);
                foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                    if ($_FILES['images']['error'][$key] == 0) {
                        $file_ext = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                        $filename = 'property_' . $property_id . '_' . uniqid() . '.' . $file_ext;
                        $filepath = $upload_dir . '/' . $filename;

                        if (move_uploaded_file($tmp_name, $filepath)) {
                            $is_primary = ($uploaded_count == 0) ? 1 : 0;
                            addPropertyImage($property_id, 'uploads/properties/' . $filename, $is_primary, $uploaded_count);
                            $uploaded_count++;
                        }
                    }
                }
            }

            setFlash('success', 'Property updated successfully!');
            header('Location: properties.php');
            exit();
        } else {
            $error = 'Failed to update property. Please try again.';
        }
    }
}

// Get categories
$categories = getAllCategories();

$page_title = 'Edit Property';
require_once 'includes/header.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Property</h2>
        <p class="text-gray-600">Update property details</p>
    </div>

    <?php if ($error): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?php echo $error; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-6">
        <!-- Basic Information -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Basic Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Property Title *</label>
                    <input type="text" name="title" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Modern Downtown Apartment"
                           value="<?php echo htmlspecialchars($property['title']); ?>">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Category *</label>
                    <select name="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo $category['id'] == $property['category_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Description *</label>
                <textarea name="description" rows="4" required
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                          placeholder="Describe the property..."><?php echo htmlspecialchars($property['description']); ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Property Type *</label>
                    <select name="property_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="sale" <?php echo $property['property_type'] == 'sale' ? 'selected' : ''; ?>>For Sale</option>
                        <option value="rent" <?php echo $property['property_type'] == 'rent' ? 'selected' : ''; ?>>For Rent</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Price ($) *</label>
                    <input type="number" name="price" required min="0" step="0.01"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="450000"
                           value="<?php echo $property['price']; ?>">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Status *</label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="available" <?php echo $property['status'] == 'available' ? 'selected' : ''; ?>>Available</option>
                        <option value="pending" <?php echo $property['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="sold" <?php echo $property['status'] == 'sold' ? 'selected' : ''; ?>>Sold</option>
                        <option value="rented" <?php echo $property['status'] == 'rented' ? 'selected' : ''; ?>>Rented</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Property Details -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Property Details</h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Bedrooms</label>
                    <input type="number" name="bedrooms" min="0" value="<?php echo $property['bedrooms']; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Bathrooms</label>
                    <input type="number" name="bathrooms" min="0" value="<?php echo $property['bathrooms']; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Sqft</label>
                    <input type="number" name="sqft" min="0" value="<?php echo $property['sqft']; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Parking</label>
                    <input type="number" name="parking_spaces" min="0" value="<?php echo $property['parking_spaces']; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Year Built</label>
                    <input type="number" name="year_built" min="1800" max="<?php echo date('Y'); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           value="<?php echo $property['year_built']; ?>">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Amenities (comma-separated)</label>
                    <input type="text" name="amenities"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Pool, Gym, Garden, Garage"
                           value="<?php echo htmlspecialchars(implode(', ', json_decode($property['amenities'] ?: '[]', true))); ?>">
                </div>
            </div>
        </div>

        <!-- Location -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Location</h3>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Address *</label>
                <input type="text" name="address" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="123 Main Street"
                       value="<?php echo htmlspecialchars($property['address']); ?>">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">City *</label>
                    <input type="text" name="city" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="New York"
                           value="<?php echo htmlspecialchars($property['city']); ?>">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">State *</label>
                    <input type="text" name="state" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="NY"
                           value="<?php echo htmlspecialchars($property['state']); ?>">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">ZIP Code *</label>
                    <input type="text" name="zip" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="10001"
                           value="<?php echo htmlspecialchars($property['zip']); ?>">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Location/Neighborhood</label>
                <input type="text" name="location"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="Downtown"
                       value="<?php echo htmlspecialchars($property['location']); ?>">
            </div>
        </div>

        <!-- Current Images -->
        <?php if (!empty($property_images)): ?>
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Current Images</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach ($property_images as $img): ?>
                <div class="relative">
                    <img src="<?php echo SITE_URL . '/' . $img['image_path']; ?>" alt="Property Image"
                         class="w-full h-32 object-cover rounded-lg border">
                    <?php if ($img['is_primary']): ?>
                    <span class="absolute top-1 left-1 bg-yellow-500 text-white px-2 py-1 rounded text-xs">Primary</span>
                    <?php endif; ?>
                    <a href="delete-image.php?id=<?php echo $img['id']; ?>&property_id=<?php echo $property_id; ?>"
                       onclick="return confirm('Delete this image?')"
                       class="absolute top-1 right-1 bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Upload New Images -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Add More Images</h3>
            <label class="block text-gray-700 font-medium mb-2">Upload Images (Multiple)</label>
            <input type="file" name="images[]" multiple accept="image/*"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <p class="text-xs text-gray-500 mt-1">Max 5MB per image.</p>
        </div>

        <!-- Options -->
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="featured" value="1" <?php echo $property['featured'] ? 'checked' : ''; ?> class="mr-2">
                <span class="text-gray-700 font-medium">Mark as Featured Property</span>
            </label>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>Update Property
            </button>
            <a href="<?php echo SITE_URL; ?>/agent/properties.php" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
