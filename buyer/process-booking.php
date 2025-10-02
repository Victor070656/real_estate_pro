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

$buyer_id = $_SESSION['user_id'];
$property_id = (int)$_POST['property_id'];
$booking_date = sanitize($_POST['booking_date']);
$visit_time = sanitize($_POST['visit_time']);
$notes = sanitize($_POST['notes']);

// Validate
if (empty($property_id) || empty($booking_date) || empty($visit_time)) {
    setFlash('error', 'Please fill in all required fields.');
    header('Location: ' . SITE_URL . '/property-details.php?id=' . $property_id);
    exit();
}

// Insert booking
$stmt = mysqli_prepare($conn, "INSERT INTO bookings (property_id, buyer_id, booking_date, visit_time, notes, status) VALUES (?, ?, ?, ?, ?, 'pending')");
mysqli_stmt_bind_param($stmt, "iisss", $property_id, $buyer_id, $booking_date, $visit_time, $notes);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Booking request submitted successfully! The agent will contact you soon.');
    header('Location: ' . SITE_URL . '/buyer/bookings.php');
} else {
    setFlash('error', 'Failed to submit booking request. Please try again.');
    header('Location: ' . SITE_URL . '/property-details.php?id=' . $property_id);
}
exit();
?>
