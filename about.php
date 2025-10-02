<?php
require_once 'config/config.php';
require_once 'config/auth.php';
require_once 'functions/helpers.php';
require_once 'functions/properties.php';

$stats = getPropertyStats();

$page_title = 'About Us';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">About Us</h1>
        <p class="text-xl text-blue-100">Your Trusted Real Estate Partner</p>
    </div>
</section>

<!-- About Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Who We Are</h2>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Welcome to <?php echo SITE_NAME; ?>, your trusted partner in finding the perfect property.
                    With years of experience in the real estate industry, we've helped thousands of clients
                    find their dream homes and investment properties.
                </p>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Our platform connects buyers, sellers, and renters with experienced real estate agents
                    who are committed to providing exceptional service. We believe that finding the right
                    property should be an exciting and stress-free experience.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Whether you're looking to buy your first home, invest in commercial property, or find
                    the perfect rental, we're here to guide you every step of the way.
                </p>
            </div>
            <div class="bg-gray-200 rounded-lg h-96 flex items-center justify-center">
                <i class="fas fa-building text-9xl text-gray-400"></i>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-16 bg-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-5xl font-bold text-white mb-2"><?php echo $stats['total_properties']; ?>+</div>
                <div class="text-blue-100 text-lg">Properties Listed</div>
            </div>
            <div>
                <div class="text-5xl font-bold text-white mb-2"><?php echo $stats['total_agents']; ?>+</div>
                <div class="text-blue-100 text-lg">Expert Agents</div>
            </div>
            <div>
                <div class="text-5xl font-bold text-white mb-2">500+</div>
                <div class="text-blue-100 text-lg">Happy Clients</div>
            </div>
            <div>
                <div class="text-5xl font-bold text-white mb-2">15+</div>
                <div class="text-blue-100 text-lg">Years Experience</div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Our Core Values</h2>
            <p class="text-gray-600 text-lg">What drives us every day</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-4xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Trust & Integrity</h3>
                <p class="text-gray-600">We build lasting relationships based on honesty, transparency, and ethical practices.</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-4xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Client-Focused</h3>
                <p class="text-gray-600">Your needs come first. We tailor our services to match your unique requirements.</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-award text-4xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Excellence</h3>
                <p class="text-gray-600">We strive for excellence in every interaction and transaction we handle.</p>
            </div>
        </div>
    </div>
</section>

<!-- Mission -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Our Mission</h2>
        <p class="text-gray-700 text-lg leading-relaxed mb-8">
            To revolutionize the real estate experience by providing a seamless, transparent, and personalized
            platform that connects people with their perfect properties. We leverage technology and expertise
            to make property search, buying, and selling easier than ever before.
        </p>
        <a href="<?php echo SITE_URL; ?>/contact.php" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
            Get in Touch
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
