<?php
require_once 'config/config.php';
require_once 'config/auth.php';
require_once 'functions/helpers.php';
require_once 'functions/properties.php';

// Get filter parameters
$filters = [];
if (isset($_GET['property_type']) && !empty($_GET['property_type'])) {
    $filters['property_type'] = sanitize($_GET['property_type']);
}
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $filters['category_id'] = (int)$_GET['category'];
}
if (isset($_GET['city']) && !empty($_GET['city'])) {
    $filters['city'] = sanitize($_GET['city']);
}
if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
    $filters['min_price'] = (float)$_GET['min_price'];
}
if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $filters['max_price'] = (float)$_GET['max_price'];
}
if (isset($_GET['bedrooms']) && !empty($_GET['bedrooms'])) {
    $filters['bedrooms'] = (int)$_GET['bedrooms'];
}
if (isset($_GET['bathrooms']) && !empty($_GET['bathrooms'])) {
    $filters['bathrooms'] = (int)$_GET['bathrooms'];
}
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $filters['search'] = sanitize($_GET['search']);
}
if (isset($_GET['sort']) && !empty($_GET['sort'])) {
    $filters['sort'] = sanitize($_GET['sort']);
}
if (isset($_GET['featured']) && $_GET['featured'] == 1) {
    $filters['featured'] = true;
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$total_properties = countProperties($filters);
$pagination = paginate($total_properties, $page);

// Get properties
$properties = getAllProperties($filters, $pagination['items_per_page'], $pagination['offset']);

// Get categories
$categories = getAllCategories();

$page_title = 'Properties';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-white mb-2">Browse Properties</h1>
        <p class="text-blue-100">Find your perfect property from our extensive collection</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Filter Properties</h3>

                    <form method="GET" action="">
                        <!-- Search -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Search</label>
                            <input type="text" name="search" placeholder="Search properties..."
                                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Property Type -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Property Type</label>
                            <select name="property_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">All Types</option>
                                <option value="sale" <?php echo (isset($_GET['property_type']) && $_GET['property_type'] == 'sale') ? 'selected' : ''; ?>>For Sale</option>
                                <option value="rent" <?php echo (isset($_GET['property_type']) && $_GET['property_type'] == 'rent') ? 'selected' : ''; ?>>For Rent</option>
                            </select>
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Category</label>
                            <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- City -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">City</label>
                            <input type="text" name="city" placeholder="Enter city"
                                   value="<?php echo isset($_GET['city']) ? htmlspecialchars($_GET['city']) : ''; ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Price Range -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Price Range</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="min_price" placeholder="Min"
                                       value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : ''; ?>"
                                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <input type="number" name="max_price" placeholder="Max"
                                       value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>"
                                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- Bedrooms -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Bedrooms</label>
                            <select name="bedrooms" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">Any</option>
                                <option value="1" <?php echo (isset($_GET['bedrooms']) && $_GET['bedrooms'] == 1) ? 'selected' : ''; ?>>1+</option>
                                <option value="2" <?php echo (isset($_GET['bedrooms']) && $_GET['bedrooms'] == 2) ? 'selected' : ''; ?>>2+</option>
                                <option value="3" <?php echo (isset($_GET['bedrooms']) && $_GET['bedrooms'] == 3) ? 'selected' : ''; ?>>3+</option>
                                <option value="4" <?php echo (isset($_GET['bedrooms']) && $_GET['bedrooms'] == 4) ? 'selected' : ''; ?>>4+</option>
                                <option value="5" <?php echo (isset($_GET['bedrooms']) && $_GET['bedrooms'] == 5) ? 'selected' : ''; ?>>5+</option>
                            </select>
                        </div>

                        <!-- Bathrooms -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Bathrooms</label>
                            <select name="bathrooms" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">Any</option>
                                <option value="1" <?php echo (isset($_GET['bathrooms']) && $_GET['bathrooms'] == 1) ? 'selected' : ''; ?>>1+</option>
                                <option value="2" <?php echo (isset($_GET['bathrooms']) && $_GET['bathrooms'] == 2) ? 'selected' : ''; ?>>2+</option>
                                <option value="3" <?php echo (isset($_GET['bathrooms']) && $_GET['bathrooms'] == 3) ? 'selected' : ''; ?>>3+</option>
                                <option value="4" <?php echo (isset($_GET['bathrooms']) && $_GET['bathrooms'] == 4) ? 'selected' : ''; ?>>4+</option>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="space-y-2">
                            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-search mr-2"></i>Apply Filters
                            </button>
                            <a href="properties.php" class="block w-full text-center bg-gray-200 text-gray-700 py-2 rounded-lg hover:bg-gray-300 transition">
                                <i class="fas fa-redo mr-2"></i>Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Properties Grid -->
            <div class="lg:w-3/4">
                <!-- Results Header -->
                <div class="bg-white rounded-lg shadow-md p-4 mb-6 flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <p class="text-gray-600">
                            Showing <span class="font-semibold"><?php echo count($properties); ?></span> of
                            <span class="font-semibold"><?php echo $total_properties; ?></span> properties
                        </p>
                    </div>
                    <div>
                        <form method="GET" action="" class="flex items-center space-x-2">
                            <?php foreach ($_GET as $key => $value): ?>
                                <?php if ($key !== 'sort'): ?>
                                <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <label class="text-gray-700">Sort by:</label>
                            <select name="sort" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="newest" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'oldest') ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="price_low" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Properties List -->
                <?php if (empty($properties)): ?>
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <i class="fas fa-home text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Properties Found</h3>
                    <p class="text-gray-600 mb-4">Try adjusting your filters to see more results.</p>
                    <a href="properties.php" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        View All Properties
                    </a>
                </div>
                <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($properties as $property): ?>
                    <div class="property-card bg-white rounded-lg shadow-md overflow-hidden">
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
                        </div>

                        <!-- Property Details -->
                        <div class="p-5">
                            <div class="text-2xl font-bold text-blue-600 mb-2"><?php echo formatPrice($property['price']); ?></div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2 hover:text-blue-600">
                                <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $property['id']; ?>">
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
                                    <span><?php echo $property['bedrooms']; ?> Beds</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-bath mr-1"></i>
                                    <span><?php echo $property['bathrooms']; ?> Baths</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-ruler-combined mr-1"></i>
                                    <span><?php echo number_format($property['sqft']); ?> sqft</span>
                                </div>
                            </div>

                            <!-- View Details Button -->
                            <a href="<?php echo SITE_URL; ?>/property-details.php?id=<?php echo $property['id']; ?>"
                               class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                                View Details
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                <div class="mt-8">
                    <?php
                    $url_params = $_GET;
                    unset($url_params['page']);
                    $base_url = 'properties.php?' . http_build_query($url_params) . '&page=';
                    echo generatePaginationHTML($pagination['total_pages'], $pagination['current_page'], $base_url);
                    ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
