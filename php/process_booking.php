<?php
session_start();
require_once '../db/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id    = $_SESSION['user_id'];
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $location   = '';
    $billboard_id = 0;
    $start_date = trim($_POST['date'] ?? '');
    $end_date = trim($_POST['end_date'] ?? '');
    $notes      = trim($_POST['notes'] ?? '');
    $amount     = 0.00;
    $status     = 'Pending';

    // Get location and billboard_id from form
    if (isset($_POST['billboard_location']) && $_POST['billboard_location']) {
        $location = trim($_POST['billboard_location']);
        // Find billboard_id from location
        $check = $conn->prepare("SELECT id, is_available FROM billboards WHERE location = ? LIMIT 1");
        $check->bind_param("s", $location);
        $check->execute();
        $result = $check->get_result();
        if ($result->num_rows === 0) {
            $_SESSION['booking_error'] = 'Billboard not found for the specified location. Please select a valid billboard.';
            header('Location: ../booking.php');
            exit();
            exit();
        }
        $bb = $result->fetch_assoc();
        $billboard_id = $bb['id'];
        if ($bb['is_available'] == 0) {
            $_SESSION['booking_error'] = 'This billboard is currently unavailable. Please select another location.';
            header('Location: ../booking.php');
            exit();
            exit();
        }
        $check->close();
    } elseif (isset($_POST['billboard_id']) && $_POST['billboard_id']) {
        $billboard_id = intval($_POST['billboard_id']);
        // Find location from billboard_id
        $check = $conn->prepare("SELECT location, is_available FROM billboards WHERE id = ? LIMIT 1");
        $check->bind_param("i", $billboard_id);
        $check->execute();
        $result = $check->get_result();
        if ($result->num_rows === 0) {
            $_SESSION['booking_error'] = 'Billboard not found. Please select a valid billboard.';
            header('Location: ../booking.php');
            exit();
            exit();
        }
        $bb = $result->fetch_assoc();
        $location = $bb['location'];
        if ($bb['is_available'] == 0) {
            $_SESSION['booking_error'] = 'This billboard is currently unavailable. Please select another one.';
            header('Location: ../booking.php');
            exit();
            exit();
        }
        $check->close();
    }

    if ($name && $email && $phone && $location && $start_date) {

    // 2. Insert booking
    $stmt = $conn->prepare('INSERT INTO bookings (user_id, billboard_id, start_date, end_date, status, amount, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('iisssds', $user_id, $billboard_id, $start_date, $end_date, $status, $amount, $notes);

        if ($stmt->execute()) {
            // 3. Mark billboard unavailable
            $update = $conn->prepare("UPDATE billboards SET is_available = 0 WHERE id = ?");
            $update->bind_param("i", $billboard_id);
            $update->execute();
            $update->close();

            // 4. Add notification for admin
            $message = 'New booking from ' . htmlspecialchars($name) . ' for ' . htmlspecialchars($location);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, '../php/add_notification.php');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['message' => $message]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_exec($ch);
            curl_close($ch);

            // 5. Send email notification to admin
            $admin_email = 'amanaprosper8@gmail.com';
            $subject = 'New Billboard Booking';
            $body = "A new booking has been made:\n"
                . "Name: $name\n"
                . "Email: $email\n"
                . "Phone: $phone\n"
                . "Location: $location\n"
                . "Start Date: $start_date\n"
                . "End Date: $end_date\n"
                . "Notes: $notes\n";
            $headers = "From: $email\r\nReply-To: $email\r\n";
            mail($admin_email, $subject, $body, $headers);

            // 6. Redirect to thank you / summary page with booking info
            header("Location: thankyou.php?"
                ."name=".urlencode($name)
                ."&email=".urlencode($email)
                ."&phone=".urlencode($phone)
                ."&location=".urlencode($location)
                ."&date=".urlencode($start_date)
                ."&end_date=".urlencode($end_date)
                ."&notes=".urlencode($notes)
            );
            exit();
        } else {
            $_SESSION['booking_error'] = 'There was an error submitting your booking. Please try again.';
            header('Location: ../booking.php');
            exit();
        }
        $stmt->close();
    } else {
    $_SESSION['booking_error'] = 'All fields are required. Please fill out the entire form.';
    header('Location: ../booking.php');
    exit();
    }
} else {
    $_SESSION['booking_error'] = 'Invalid request. Please submit the form again.';
    header('Location: ../booking.php');
    exit();
}

$conn->close();
?>
