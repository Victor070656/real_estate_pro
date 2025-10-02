<?php
// Favorites Functions

// Add to favorites
function addToFavorites($user_id, $property_id) {
    global $conn;

    // Check if already favorited
    $stmt = mysqli_prepare($conn, "SELECT id FROM favorites WHERE user_id = ? AND property_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $property_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        return ['success' => false, 'message' => 'Already in favorites'];
    }

    // Add to favorites
    $stmt = mysqli_prepare($conn, "INSERT INTO favorites (user_id, property_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $property_id);

    if (mysqli_stmt_execute($stmt)) {
        return ['success' => true, 'message' => 'Added to favorites'];
    }

    return ['success' => false, 'message' => 'Failed to add to favorites'];
}

// Remove from favorites
function removeFromFavorites($user_id, $property_id) {
    global $conn;

    $stmt = mysqli_prepare($conn, "DELETE FROM favorites WHERE user_id = ? AND property_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $property_id);

    if (mysqli_stmt_execute($stmt)) {
        return ['success' => true, 'message' => 'Removed from favorites'];
    }

    return ['success' => false, 'message' => 'Failed to remove from favorites'];
}

// Get user favorites
function getUserFavorites($user_id) {
    global $conn;

    $query = "SELECT p.*, c.name as category_name,
              (SELECT image_path FROM property_images WHERE property_id = p.id AND is_primary = 1 LIMIT 1) as primary_image,
              f.created_at as favorited_at
              FROM favorites f
              JOIN properties p ON f.property_id = p.id
              LEFT JOIN categories c ON p.category_id = c.id
              WHERE f.user_id = ?
              ORDER BY f.created_at DESC";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Check if property is favorited
function isFavorite($user_id, $property_id) {
    global $conn;

    $stmt = mysqli_prepare($conn, "SELECT id FROM favorites WHERE user_id = ? AND property_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $property_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_num_rows($result) > 0;
}
?>
