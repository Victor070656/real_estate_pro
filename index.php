<?php
require_once 'config/config.php';
require_once 'config/auth.php';
require_once 'functions/helpers.php';
require_once 'functions/properties.php';

// Get featured properties
$featured_properties = getAllProperties(['featured' => true], 6);

// Get latest properties
$latest_properties = getAllProperties([], 6);

// Get statistics
$stats = getPropertyStats();

// Get categories
$categories = getAllCategories();

$page_title = 'Home';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-gradient py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center text-white">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">Find Your Dream Home</h1>
            <p class="text-xl md:text-2xl mb-8 text-gray-100">Discover the perfect property that matches your lifestyle</p>

            <!-- Search Form -->
            <div class="bg-white rounded-lg shadow-xl p-6 max-w-4xl mx-auto">
                <form action="<?php echo SITE_URL; ?>/properties.php" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Property Type -->
                        <div>
                            <select name="property_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-700">
                                <option value="">Property Type</option>
                                <option value="sale">For Sale</option>
                                <option value="rent">For Rent</option>
                            </select>
                        </div>

                        <!-- Category -->
                        <div>
                            <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-700">
                                <option value="">Category</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- City -->
                        <div>
                            <input type="text" name="city" placeholder="City or Location"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- Search Button -->
                        <div>
                            <button type="submit" class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition">
                                <i class="fas fa-search mr-2"></i>Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2"><?php echo $stats['total_properties']; ?>+</div>
                <div class="text-gray-600">Total Properties</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2"><?php echo $stats['for_sale']; ?>+</div>
                <div class="text-gray-600">Properties for Sale</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2"><?php echo $stats['for_rent']; ?>+</div>
                <div class="text-gray-600">Properties for Rent</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2"><?php echo $stats['total_agents']; ?>+</div>
                <div class="text-gray-600">Expert Agents</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Properties Section -->
<?php if (!empty($featured_properties)): ?>
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Featured Properties</h2>
            <p class="text-gray-600 text-lg">Handpicked properties just for you</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($featured_properties as $property): ?>
            <div class="property-card bg-white rounded-lg shadow-md overflow-hidden">
                <!-- Property Image -->
                <div class="relative h-64 overflow-hidden">
                    <?php if ($property['primary_image']): ?>
                    <img src="<?php echo SITE_URL . '/' . $property['primary_image']; ?>"
                         alt="<?php echo htmlspecialchars($property['title']); ?>"
                         class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                        <i class="fas fa-home text-6xl text-gray-400"></i>
                    </div>
                    <?php endif; ?>

                    <!-- Featured Badge -->
                    <span class="absolute top-4 left-4 bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-star mr-1"></i>Featured
                    </span>

                    <!-- For Sale/Rent Badge -->
                    <span class="absolute top-4 right-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        For <?php echo ucfirst($property['property_type']); ?>
                    </span>
                </div>

                <!-- Property Details -->
                <div class="p-6">
                    <div class="text-2xl font-bold text-blue-600 mb-2"><?php echo formatPrice($property['price']); ?></div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($property['title']); ?></h3>
                    <p class="text-gray-600 mb-4">
                        <i class="fas fa-map-marker-alt mr-1"></i>
                        <?php echo htmlspecialchars($property['city'] . ', ' . $property['state']); ?>
                    </p>

                    <!-- Property Features -->
                    <div class="flex items-center justify-between text-gray-600 mb-4 pb-4 border-b">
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

        <div class="text-center mt-12">
            <a href="<?php echo SITE_URL; ?>/properties.php?featured=1" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                View All Featured Properties
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why Choose Us Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose Us</h2>
            <p class="text-gray-600 text-lg">We provide the best real estate services</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-6">
                <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search-location text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Wide Range of Properties</h3>
                <p class="text-gray-600">Browse through thousands of properties across different locations and price ranges.</p>
            </div>

            <div class="text-center p-6">
                <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-tie text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Trusted by Thousands</h3>
                <p class="text-gray-600">Our experienced agents are here to help you find the perfect property.</p>
            </div>

            <div class="text-center p-6">
                <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-handshake text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Financing Made Easy</h3>
                <p class="text-gray-600">We work with top lenders to ensure you get the best financing options.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-16 bg-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Ready to Find Your Dream Home?</h2>
        <p class="text-xl text-blue-100 mb-8">Browse our extensive collection of properties or contact us for personalized assistance</p>
        <div class="space-x-4">
            <a href="<?php echo SITE_URL; ?>/properties.php" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition font-semibold">
                Browse Properties
            </a>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="inline-block bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg hover:bg-white hover:text-blue-600 transition font-semibold">
                Contact Us
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
