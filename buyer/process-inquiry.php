<?php
define('BUYER_PANEL', true);
require_once '../config/config.php';
require_once '../config/auth.php';
require_once '../functions/helpers.php';

requireBuyer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/properties.php');
    exit();
}

$user = getCurrentUser();
$property_id = (int)$_POST['property_id'];
$message = sanitize($_POST['message']);

if (empty($property_id) || empty($message)) {
    setFlash('error', 'Please provide a message.');
    header('Location: ' . SITE_URL . '/property-details.php?id=' . $property_id);
    exit();
}

// Insert inquiry
$stmt = mysqli_prepare($conn, "INSERT INTO inquiries (property_id, user_id, name, email, phone, message, status) VALUES (?, ?, ?, ?, ?, ?, 'new')");
mysqli_stmt_bind_param($stmt, "iissss", $property_id, $user['id'], $user['name'], $user['email'], $user['phone'], $message);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Inquiry sent successfully! The agent will respond to you shortly.');
    header('Location: ' . SITE_URL . '/buyer/inquiries.php');
} else {
    setFlash('error', 'Failed to send inquiry. Please try again.');
    header('Location: ' . SITE_URL . '/property-details.php?id=' . $property_id);
}
exit();
?>
