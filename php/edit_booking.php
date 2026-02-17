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
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $duration = intval($_POST['duration'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    // Check if booking belongs to user
    $stmt = $conn->prepare('SELECT id FROM bookings WHERE id=? AND user_id=?');
    $stmt->bind_param('ii', $booking_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        // Update booking
        $update = $conn->prepare('UPDATE bookings SET date=?, time=?, duration=?, location=? WHERE id=?');
        $update->bind_param('ssisi', $date, $time, $duration, $location, $booking_id);
        if ($update->execute()) {
            header('Location: /Megabrand/user_dashboard.php?msg=Booking+updated');
            exit;
        } else {
            echo '<p>Failed to update booking.</p>';
        }
        $update->close();
    } else {
        echo '<p>Unauthorized or booking not found.</p>';
    }
    $stmt->close();
} else {
    echo '<p>Invalid request.</p>';
}
