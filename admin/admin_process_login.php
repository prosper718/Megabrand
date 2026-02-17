<?php
session_start();
require_once '../db/config.php'; // Keep this if you need $conn elsewhere

// ===== CONFIGURATION ===== //
$ADMIN_EMAIL = 'admin@megabrand.com';  // Change this to your admin email
$ADMIN_PASS  = 'mega123';              // Change this to your admin password
// ======================== //

// Get and sanitize inputs
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate credentials
if ($email === $ADMIN_EMAIL && $password === $ADMIN_PASS) {
    // Successful login
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = $ADMIN_EMAIL;
    header('Location: admin_dashboard.php');
    exit;
} else {
    // Failed login
    header('Location: admin_login.php?error=Invalid+email+or+password');
    exit;
}
?>