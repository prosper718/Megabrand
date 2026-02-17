<?php
require_once '../db/config.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['username'] ?? ''); // can be name or email
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE name=? OR email=? LIMIT 1");
    $stmt->bind_param('ss', $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            // Redirect to booking page after login
            header('Location: /Megabrand/booking.php');
            exit;
        } else {
            header('Location: /Megabrand/login.html?error=Invalid+credentials');
            exit;
        }
    } else {
        header('Location: /Megabrand/login.html?error=User+not+registered');
        exit;
    }
    $stmt->close();
} else {
    echo '<p>Invalid request.</p>';
}
