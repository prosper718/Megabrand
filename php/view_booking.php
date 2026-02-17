<?php
session_start();
require_once '../db/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.html');
    exit();
}

$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user_id'];

// Fetch booking details
$stmt = $conn->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->bind_param('ii', $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo '<p>Booking not found or you do not have permission to view this booking.</p>';
    exit();
}
$booking = $result->fetch_assoc();
$stmt->close();

// Fetch billboard location
$location = '';
$bb_stmt = $conn->prepare('SELECT location FROM billboards WHERE id = ? LIMIT 1');
$bb_stmt->bind_param('i', $booking['billboard_id']);
$bb_stmt->execute();
$bb_result = $bb_stmt->get_result();
if ($bb_result->num_rows > 0) {
    $location = $bb_result->fetch_assoc()['location'];
}
$bb_stmt->close();

// Handle edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_booking'])) {
    $new_date = trim($_POST['date'] ?? '');
    $new_notes = trim($_POST['notes'] ?? '');
    $update = $conn->prepare('UPDATE bookings SET start_date = ?, end_date = ?, notes = ? WHERE id = ? AND user_id = ?');
    $update->bind_param('ssssi', $new_date, $new_date, $new_notes, $booking_id, $user_id);
    if ($update->execute()) {
        echo '<script>alert("Booking updated successfully.");window.location.href="view_booking.php?id='.$booking_id.'";</script>';
        exit();
    } else {
        echo '<script>alert("Error updating booking.");</script>';
    }
    $update->close();
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_booking'])) {
    $delete = $conn->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
    $delete->bind_param('ii', $booking_id, $user_id);
    if ($delete->execute()) {
        echo '<script>alert("Booking deleted successfully.");window.location.href="../user_dashboard.php";</script>';
        exit();
    } else {
        echo '<script>alert("Error deleting booking.");</script>';
    }
    $delete->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Booking - Mega Brand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #0b1d3a; color: #f1f5f9; font-family: 'Inter', sans-serif; margin: 0; }
        .container { max-width: 600px; margin: 3rem auto; background: #222b3a; padding: 2rem; border-radius: 16px; box-shadow: 0 8px 32px rgba(31,38,135,0.18); }
        h2 { color: #ffae00; text-align: center; }
        .details { margin-bottom: 2rem; }
        .details li { margin-bottom: 0.7rem; background: #1a2233; padding: 0.8rem 1rem; border-radius: 8px; }
        label { color: #ffae00; }
        input, textarea { width: 100%; padding: 0.7rem; border-radius: 6px; border: 1px solid #ccc; margin-bottom: 1rem; }
        button { background: #ffae00; color: #222b3a; font-weight: 700; border: none; border-radius: 8px; padding: 0.7rem 1.5rem; cursor: pointer; margin-right: 1rem; }
        button:hover { background: #e79b00; }
        .actions { text-align: center; }
        a { color: #3b82f6; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Booking Details</h2>
        <ul class="details">
            <li><strong>Location:</strong> <?php echo htmlspecialchars($location); ?></li>
            <li><strong>Start Date:</strong> <?php echo htmlspecialchars($booking['start_date']); ?></li>
            <li><strong>Status:</strong> <?php echo htmlspecialchars($booking['status']); ?></li>
            <li><strong>Notes:</strong> <?php echo htmlspecialchars($booking['notes']); ?></li>
            <li><strong>Created At:</strong> <?php echo htmlspecialchars($booking['created_at']); ?></li>
        </ul>
        <form method="post">
            <label for="date">Edit Start Date</label>
            <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($booking['start_date']); ?>" required>
            <label for="notes">Edit Message</label>
            <textarea id="notes" name="notes" rows="3"><?php echo htmlspecialchars($booking['notes']); ?></textarea>
            <div class="actions">
                <button type="submit" name="edit_booking">Update Booking</button>
                <button type="submit" name="delete_booking" onclick="return confirm('Are you sure you want to delete this booking?');">Delete Booking</button>
            </div>
        </form>
        <div class="actions" style="margin-top:2rem;">
            <a href="../user_dashboard.php">&larr; Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
