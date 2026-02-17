<?php
require_once '../db/config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.html');
    exit();
}
$user_id = $_SESSION['user_id'];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($name && $email) {
    // Check for duplicate email (other than self)
    $check = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
    $check->bind_param('si', $email, $user_id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $check->close();
        echo '<script>alert("Email already in use by another account.");window.location.href="../user_dashboard.php";</script>';
        exit();
    }
    $check->close();
    $stmt = $conn->prepare('UPDATE users SET name=?, email=?, phone=? WHERE id=?');
    $stmt->bind_param('sssi', $name, $email, $phone, $user_id);
    if ($stmt->execute()) {
        echo '<script>alert("Profile updated successfully.");window.location.href="../user_dashboard.php";</script>';
    } else {
        echo '<script>alert("Error updating profile.");window.location.href="../user_dashboard.php";</script>';
    }
    $stmt->close();
} else {
    echo '<script>alert("Name and Email are required.");window.location.href="../user_dashboard.php";</script>';
}
$conn->close();
