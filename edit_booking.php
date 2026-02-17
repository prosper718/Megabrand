<?php
require_once 'db/config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}
$user_id = $_SESSION['user_id'];
$booking_id = intval($_POST['booking_id'] ?? $_GET['id'] ?? 0);
if (!$booking_id) {
    echo '<p>Invalid booking ID.</p>';
    exit();
}
// Fetch booking and check ownership
$stmt = $conn->prepare('SELECT id, billboard, start_date, end_date, status FROM bookings WHERE id=? AND user_id=?');
$stmt->bind_param('ii', $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if (!($booking = $result->fetch_assoc())) {
    echo '<p>Booking not found or unauthorized.</p>';
    exit();
}
$stmt->close();
// Only allow editing if pending
if ($booking['status'] !== 'Pending') {
    echo '<p>Only pending bookings can be edited.</p>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking - Mega Brand</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f7f8fa; color: #222; }
        .edit-container { max-width: 500px; margin: 3rem auto; background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); padding: 2.5rem; }
        h2 { color: #0b1d3a; margin-bottom: 1.5rem; }
        label { font-weight: 600; display: block; margin-top: 1.2rem; }
        input, select { width: 100%; padding: 0.6rem; border-radius: 4px; border: 1px solid #ccc; margin-top: 0.3rem; }
        .btn { margin-top: 1.5rem; background: #ffae00; color: #0b1d3a; border: none; border-radius: 4px; padding: 0.7rem 1.5rem; font-weight: bold; cursor: pointer; }
        .btn:hover { background: #e79b00; color: #fff; }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2>Edit Booking</h2>
        <form method="post" action="php/edit_booking.php">
            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
            <label>Billboard</label>
            <input type="text" name="billboard" value="<?php echo htmlspecialchars($booking['billboard']); ?>" readonly>
            <label>Start Date</label>
            <input type="date" name="date" value="<?php echo htmlspecialchars($booking['start_date']); ?>" required>
            <label>End Date</label>
            <input type="date" name="end_date" value="<?php echo htmlspecialchars($booking['end_date']); ?>" required>
            <button type="submit" class="btn">Save Changes</button>
            <a href="user_dashboard.php" class="btn" style="background:#eee;color:#222;margin-left:1rem;">Cancel</a>
        </form>
    </div>
</body>
</html>
