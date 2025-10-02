<?php
define('AGENT_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireAgent();
$current_user = getCurrentUser();

if (!isset($_GET['id']) || !isset($_GET['property_id'])) {
    header('Location: properties.php');
    exit();
}

$image_id = (int)$_GET['id'];
$property_id = (int)$_GET['property_id'];

// Verify the property belongs to current agent
$stmt = mysqli_prepare($conn, "SELECT agent_id FROM properties WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $property_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$property = mysqli_fetch_assoc($result);

if (!$property || $property['agent_id'] != $current_user['id']) {
    setFlash('error', 'Access denied.');
    header('Location: properties.php');
    exit();
}

// Get image details
$stmt = mysqli_prepare($conn, "SELECT * FROM property_images WHERE id = ? AND property_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $image_id, $property_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$image = mysqli_fetch_assoc($result);

if ($image) {
    // Delete file from server
    $file_path = '../' . $image['image_path'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }

    // Delete from database
    $stmt = mysqli_prepare($conn, "DELETE FROM property_images WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $image_id);
    mysqli_stmt_execute($stmt);

    // If it was primary, set another image as primary
    if ($image['is_primary']) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM property_images WHERE property_id = ? ORDER BY display_order ASC LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $property_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($new_primary = mysqli_fetch_assoc($result)) {
            $stmt = mysqli_prepare($conn, "UPDATE property_images SET is_primary = 1 WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $new_primary['id']);
            mysqli_stmt_execute($stmt);
        }
    }

    setFlash('success', 'Image deleted successfully!');
} else {
    setFlash('error', 'Image not found.');
}

header('Location: edit-property.php?id=' . $property_id);
exit();
?>
