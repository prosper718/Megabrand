<?php
// ../db/config.php
$host = 'localhost';      // Default XAMPP MySQL host
$user = 'root';          // Default XAMPP username
$pass = '';              // Default XAMPP password (empty)
$dbname = 'megabrand';   // Your database name

// Create MySQLi connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Optional: Set charset to UTF-8
mysqli_set_charset($conn, 'utf8mb4');