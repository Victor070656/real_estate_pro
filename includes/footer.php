    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-home text-2xl text-blue-500"></i>
                        <span class="text-xl font-bold"><?php echo SITE_NAME; ?></span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Your trusted partner in finding the perfect property. We help you discover your dream home.
                    </p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-blue-500"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-blue-500"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-blue-500"><i class="fab fa-instagram text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-blue-500"><i class="fab fa-linkedin text-xl"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="<?php echo SITE_URL; ?>/index.php" class="text-gray-400 hover:text-white text-sm">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/properties.php" class="text-gray-400 hover:text-white text-sm">Properties</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/about.php" class="text-gray-400 hover:text-white text-sm">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php" class="text-gray-400 hover:text-white text-sm">Contact</a></li>
                    </ul>
                </div>

                <!-- Property Types -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Property Types</h3>
                    <ul class="space-y-2">
                        <?php
                        $categories = getAllCategories();
                        foreach (array_slice($categories, 0, 5) as $category):
                        ?>
                        <li>
                            <a href="<?php echo SITE_URL; ?>/properties.php?category=<?php echo $category['id']; ?>" class="text-gray-400 hover:text-white text-sm">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Info</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start space-x-2 text-gray-400 text-sm">
                            <i class="fas fa-map-marker-alt mt-1"></i>
                            <span>123 Real Estate St.<br>New York, NY 10001</span>
                        </li>
                        <li class="flex items-center space-x-2 text-gray-400 text-sm">
                            <i class="fas fa-phone"></i>
                            <span>+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center space-x-2 text-gray-400 text-sm">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo ADMIN_EMAIL; ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400 text-sm">
                    &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Auto-hide flash messages after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
