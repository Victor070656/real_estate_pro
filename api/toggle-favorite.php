<?php
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/favorites.php';

// Must be logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

// Must be POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$user_id = $_SESSION['user_id'];
$property_id = isset($_POST['property_id']) ? (int)$_POST['property_id'] : 0;

if ($property_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid property']);
    exit();
}

// Check if already favorited
if (isFavorite($user_id, $property_id)) {
    // Remove from favorites
    $result = removeFromFavorites($user_id, $property_id);
    echo json_encode([
        'success' => $result['success'],
        'message' => $result['message'],
        'action' => 'removed',
        'favorited' => false
    ]);
} else {
    // Add to favorites
    $result = addToFavorites($user_id, $property_id);
    echo json_encode([
        'success' => $result['success'],
        'message' => $result['message'],
        'action' => 'added',
        'favorited' => true
    ]);
}
?>
