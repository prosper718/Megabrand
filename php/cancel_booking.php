<?php
require_once '../db/config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /Megabrand/login.html');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = intval($_POST['booking_id'] ?? 0);
    $user_id = $_SESSION['user_id'];
    // Check if booking belongs to user
    $stmt = $conn->prepare('SELECT id FROM bookings WHERE id=? AND user_id=?');
    $stmt->bind_param('ii', $booking_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        // Delete booking
        $delete = $conn->prepare('DELETE FROM bookings WHERE id=?');
        $delete->bind_param('i', $booking_id);
        if ($delete->execute()) {
            header('Location: /Megabrand/user_dashboard.php?msg=Booking+cancelled');
            exit;
        } else {
            echo '<p>Failed to cancel booking.</p>';
        }
        $delete->close();
    } else {
        echo '<p>Unauthorized or booking not found.</p>';
    }
    $stmt->close();
} else {
    echo '<p>Invalid request.</p>';
}
