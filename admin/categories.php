<?php
define('ADMIN_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireAdmin();
$current_user = getCurrentUser();

// Handle add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);

    if (!empty($name)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO categories (name, description) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $name, $description);
        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', 'Category added successfully!');
        } else {
            setFlash('error', 'Failed to add category.');
        }
    } else {
        setFlash('error', 'Category name is required.');
    }
    header('Location: categories.php');
    exit();
}

// Handle edit category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_category'])) {
    $category_id = (int)$_POST['category_id'];
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);

    if (!empty($name)) {
        $stmt = mysqli_prepare($conn, "UPDATE categories SET name = ?, description = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $name, $description, $category_id);
        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', 'Category updated successfully!');
        } else {
            setFlash('error', 'Failed to update category.');
        }
    } else {
        setFlash('error', 'Category name is required.');
    }
    header('Location: categories.php');
    exit();
}

// Handle delete category
if (isset($_GET['delete'])) {
    $category_id = (int)$_GET['delete'];

    // Check if category is in use
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as count FROM properties WHERE category_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $count_data = mysqli_fetch_assoc($result);

    if ($count_data['count'] > 0) {
        setFlash('error', 'Cannot delete category. It is being used by ' . $count_data['count'] . ' properties.');
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $category_id);
        if (mysqli_stmt_execute($stmt)) {
            setFlash('success', 'Category deleted successfully!');
        } else {
            setFlash('error', 'Failed to delete category.');
        }
    }
    header('Location: categories.php');
    exit();
}

// Get all categories with property count
$query = "SELECT c.*, COUNT(p.id) as property_count
          FROM categories c
          LEFT JOIN properties p ON c.id = p.category_id
          GROUP BY c.id
          ORDER BY c.name ASC";
$result = mysqli_query($conn, $query);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Get category for editing
$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $edit_category = mysqli_fetch_assoc($result);
}

$page_title = 'Manage Categories';
require_once 'includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Property Categories</h2>
    <p class="text-gray-600">Manage property categories and types</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add/Edit Category Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?>
            </h3>
            <form method="POST" action="">
                <?php if ($edit_category): ?>
                <input type="hidden" name="category_id" value="<?php echo $edit_category['id']; ?>">
                <?php endif; ?>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Category Name *</label>
                    <input type="text" name="name" required
                           value="<?php echo $edit_category ? htmlspecialchars($edit_category['name']) : ''; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="e.g., Apartment, Villa, House">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="Brief description..."><?php echo $edit_category ? htmlspecialchars($edit_category['description']) : ''; ?></textarea>
                </div>

                <div class="flex items-center space-x-2">
                    <button type="submit" name="<?php echo $edit_category ? 'edit_category' : 'add_category'; ?>"
                            class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas <?php echo $edit_category ? 'fa-save' : 'fa-plus'; ?> mr-2"></i>
                        <?php echo $edit_category ? 'Update' : 'Add'; ?> Category
                    </button>
                    <?php if ($edit_category): ?>
                    <a href="categories.php"
                       class="bg-gray-300 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-400 transition">
                        Cancel
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories List -->
    <div class="lg:col-span-2">
        <?php if (empty($categories)): ?>
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-tags text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">No Categories Yet</h3>
            <p class="text-gray-600">Add your first property category to get started.</p>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-3 px-6 text-gray-700 font-semibold">ID</th>
                        <th class="text-left py-3 px-6 text-gray-700 font-semibold">Name</th>
                        <th class="text-left py-3 px-6 text-gray-700 font-semibold">Description</th>
                        <th class="text-left py-3 px-6 text-gray-700 font-semibold">Properties</th>
                        <th class="text-left py-3 px-6 text-gray-700 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-4 px-6"><?php echo $category['id']; ?></td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-gray-800"><?php echo htmlspecialchars($category['name']); ?></div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="text-sm text-gray-600">
                                <?php echo htmlspecialchars(truncateText($category['description'] ?: 'No description', 50)); ?>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                <?php echo $category['property_count']; ?> properties
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-2">
                                <a href="categories.php?edit=<?php echo $category['id']; ?>"
                                   class="text-blue-600 hover:text-blue-800"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="categories.php?delete=<?php echo $category['id']; ?>"
                                   onclick="return confirm('Are you sure you want to delete this category?')"
                                   class="text-red-600 hover:text-red-800 <?php echo $category['property_count'] > 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>"
                                   title="Delete"
                                   <?php echo $category['property_count'] > 0 ? 'onclick="return false;"' : ''; ?>>
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p class="text-sm text-blue-800">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Total Categories:</strong> <?php echo count($categories); ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
