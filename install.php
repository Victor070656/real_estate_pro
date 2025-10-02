<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate System - Installation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-2xl w-full">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="text-center mb-8">
                    <i class="fas fa-home text-6xl text-blue-600 mb-4"></i>
                    <h1 class="text-3xl font-bold text-gray-800">Real Estate System Installation</h1>
                    <p class="text-gray-600 mt-2">Setup your real estate management platform</p>
                </div>

                <?php
                // Database configuration
                $db_host = 'localhost';
                $db_user = 'root';
                $db_pass = '';
                $db_name = 'real_estate_db';

                $installed = false;
                $errors = [];
                $success_messages = [];

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    // Create database connection
                    $conn = @mysqli_connect($db_host, $db_user, $db_pass);

                    if (!$conn) {
                        $errors[] = 'Failed to connect to MySQL: ' . mysqli_connect_error();
                    } else {
                        // Create database if not exists
                        $create_db = "CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
                        if (mysqli_query($conn, $create_db)) {
                            $success_messages[] = "Database '$db_name' created successfully.";
                        } else {
                            $errors[] = 'Error creating database: ' . mysqli_error($conn);
                        }

                        // Select database
                        mysqli_select_db($conn, $db_name);

                        // Read and execute SQL file
                        $sql_file = 'database.sql';
                        if (file_exists($sql_file)) {
                            $sql = file_get_contents($sql_file);

                            // Split by semicolons to execute multiple queries
                            $queries = array_filter(array_map('trim', explode(';', $sql)));

                            foreach ($queries as $query) {
                                if (!empty($query)) {
                                    if (!mysqli_query($conn, $query)) {
                                        // Skip errors for "database already exists"
                                        if (strpos(mysqli_error($conn), 'database exists') === false) {
                                            $errors[] = 'SQL Error: ' . mysqli_error($conn);
                                        }
                                    }
                                }
                            }

                            if (empty($errors)) {
                                $success_messages[] = 'Database tables created successfully.';
                                $success_messages[] = 'Sample data inserted.';
                                $installed = true;
                            }
                        } else {
                            $errors[] = 'SQL file not found: ' . $sql_file;
                        }

                        mysqli_close($conn);
                    }

                    // Create upload directories
                    $dirs = [
                        'uploads/properties',
                        'uploads/profiles'
                    ];

                    foreach ($dirs as $dir) {
                        if (!is_dir($dir)) {
                            if (mkdir($dir, 0777, true)) {
                                $success_messages[] = "Directory created: $dir";
                            } else {
                                $errors[] = "Failed to create directory: $dir";
                            }
                        }
                    }
                }
                ?>

                <?php if (!empty($errors)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <h3 class="font-bold mb-2">Errors:</h3>
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if (!empty($success_messages)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <h3 class="font-bold mb-2">Success:</h3>
                    <ul class="list-disc list-inside">
                        <?php foreach ($success_messages as $message): ?>
                        <li><?php echo htmlspecialchars($message); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if ($installed): ?>
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                    <h3 class="font-bold mb-2">Installation Complete!</h3>
                    <p class="mb-4">Your Real Estate Management System is now ready to use.</p>

                    <div class="bg-white p-4 rounded mb-4">
                        <h4 class="font-semibold mb-2">Demo Accounts:</h4>
                        <div class="space-y-2 text-sm">
                            <p><strong>Admin:</strong> admin@realestate.com / admin123</p>
                            <p><strong>Agent:</strong> agent@realestate.com / agent123</p>
                            <p><strong>Buyer:</strong> buyer@realestate.com / buyer123</p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <a href="index.php" class="block w-full text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                            <i class="fas fa-home mr-2"></i>Go to Homepage
                        </a>
                        <a href="login.php" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                    </div>

                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-400 rounded">
                        <p class="text-sm text-yellow-700">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Security Note:</strong> Delete this install.php file after installation for security purposes.
                        </p>
                    </div>
                </div>
                <?php else: ?>
                <form method="POST" action="">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Pre-Installation Checklist:</h3>
                        <ul class="space-y-2 text-gray-600">
                            <li><i class="fas fa-check text-green-600 mr-2"></i>PHP 7.4+ installed</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>MySQL/MariaDB running</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>Apache web server active</li>
                            <li><i class="fas fa-check text-green-600 mr-2"></i>database.sql file present</li>
                        </ul>
                    </div>

                    <div class="mb-6 p-4 bg-gray-50 rounded">
                        <h4 class="font-semibold text-gray-800 mb-2">Database Configuration:</h4>
                        <div class="space-y-1 text-sm text-gray-600">
                            <p><strong>Host:</strong> <?php echo $db_host; ?></p>
                            <p><strong>Username:</strong> <?php echo $db_user; ?></p>
                            <p><strong>Database:</strong> <?php echo $db_name; ?></p>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            Modify config/database.php if these settings are incorrect.
                        </p>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        <i class="fas fa-cog mr-2"></i>Start Installation
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
