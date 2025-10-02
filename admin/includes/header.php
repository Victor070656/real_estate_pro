<?php
if (!defined('ADMIN_PANEL')) {
    die('Direct access not permitted');
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Admin Panel' : 'Admin Panel'; ?> - <?php echo SITE_NAME; ?></title>

    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .sidebar-link {
            transition: all 0.3s ease;
        }

        .sidebar-link:hover {
            background: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3b82f6;
        }

        .sidebar-link.active {
            background: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3b82f6;
            color: #3b82f6;
        }

        .stat-card {
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-btn" class="fixed top-5 left-4 z-50 lg:hidden bg-blue-600 text-white p-2.5 rounded-lg shadow-lg hover:bg-blue-700 transition">
            <i class="fas fa-bars text-lg"></i>
        </button>

        <!-- Sidebar Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-white shadow-lg fixed h-full overflow-y-auto z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <!-- Logo -->
            <div class="p-6 border-b">
                <a href="<?php echo SITE_URL; ?>/admin/index.php" class="flex items-center space-x-2">
                    <i class="fas fa-home text-2xl text-blue-600"></i>
                    <div>
                        <div class="font-bold text-gray-800"><?php echo SITE_NAME; ?></div>
                        <div class="text-xs text-gray-500">Admin Panel</div>
                    </div>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/index.php"
                           class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tachometer-alt w-5"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/properties.php"
                           class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 <?php echo $current_page == 'properties.php' ? 'active' : ''; ?>">
                            <i class="fas fa-building w-5"></i>
                            <span>Properties</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/users.php"
                           class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                            <i class="fas fa-users w-5"></i>
                            <span>Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/bookings.php"
                           class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 <?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>">
                            <i class="fas fa-calendar-check w-5"></i>
                            <span>Bookings</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/inquiries.php"
                           class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 <?php echo $current_page == 'inquiries.php' ? 'active' : ''; ?>">
                            <i class="fas fa-envelope w-5"></i>
                            <span>Inquiries</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/admin/categories.php"
                           class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 <?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tags w-5"></i>
                            <span>Categories</span>
                        </a>
                    </li>
                </ul>

                <div class="border-t my-4"></div>

                <ul class="space-y-2">
                    <li>
                        <a href="<?php echo SITE_URL; ?>/index.php"
                           class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700">
                            <i class="fas fa-globe w-5"></i>
                            <span>View Website</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/logout.php"
                           class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-red-600">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64 overflow-y-auto">
            <!-- Top Header -->
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="flex justify-between items-center px-4 pl-16 lg:pl-8 py-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- User Info -->
                        <div class="flex items-center space-x-3">
                            <div class="text-right">
                                <div class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($current_user['name']); ?></div>
                                <div class="text-xs text-gray-500"><?php echo ucfirst($current_user['role']); ?></div>
                            </div>
                            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                <?php echo substr($current_user['name'], 0, 1); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <?php
            $flash = getFlash();
            if ($flash):
                $bg_color = $flash['type'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
            ?>
            <div class="mx-8 mt-4">
                <div class="<?php echo $bg_color; ?> border px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline"><?php echo htmlspecialchars($flash['message']); ?></span>
                </div>
            </div>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="p-4 lg:p-8">
