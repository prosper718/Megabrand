<?php
require_once '../db/config.php';
require_once 'send_verification.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name && $email && $password) {
        // Check for duplicate email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $check->bind_param('s', $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $check->close();
            header('Location: /Megabrand/signup.html?error=Email+already+exists.+Please+choose+another.');
            exit;
        } else {
            $check->close();
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $token = bin2hex(random_bytes(32));
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, verified, verification_token) VALUES (?, ?, ?, 0, ?)");
            $stmt->bind_param('ssss', $name, $email, $hashed, $token);
            if ($stmt->execute()) {
                // Send welcome email
                // Redirect to login page after signup (do not auto-login)
                header('Location: /Megabrand/login.html');
                exit;
            } else {
                header('Location: /Megabrand/signup.html?error=' . urlencode('Error: ' . $stmt->error));
                exit;
            }
            $stmt->close();
        }
    } else {
    header('Location: /Megabrand/signup.html?error=All+fields+are+required.');
    exit;
    }
} else {
    header('Location: /Megabrand/signup.html?error=Invalid+request.');
    exit;
}
