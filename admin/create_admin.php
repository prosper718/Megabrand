<?php
require_once '../db/config.php';
// Set admin credentials
$username = 'Megabrand';
$password_plain = 'megabrand123';
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);
// Check if admin already exists
$stmt = $conn->prepare('SELECT id FROM admins WHERE username=?');
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo "Admin user already exists.";
} else {
    $stmt->close();
    $stmt = $conn->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
    $stmt->bind_param('ss', $username, $password_hash);
    if ($stmt->execute()) {
        echo "Admin user created successfully.<br>Username: $username<br>Password: $password_plain";
    } else {
        echo "Error creating admin user.";
    }
}
$stmt->close();
$conn->close();
?>
