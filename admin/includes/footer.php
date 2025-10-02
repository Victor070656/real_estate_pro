            </main>

            <!-- Footer -->
            <footer class="bg-white border-t px-8 py-4 mt-8">
                <div class="text-center text-gray-600 text-sm">
                    &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.
                </div>
            </footer>
        </div>
    </div>

    <!-- Auto-hide flash messages -->
    <script>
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
