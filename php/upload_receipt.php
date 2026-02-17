<?php
// Include database configuration from db folder
include __DIR__ . '/../db/config.php';

// Check if connection was successful
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if file was uploaded
    if (!isset($_FILES['receipt_file']) || $_FILES['receipt_file']['error'] !== UPLOAD_ERR_OK) {
        die("Please select a file to upload.");
    }

    // Sanitize inputs
    $payer_name = mysqli_real_escape_string($conn, $_POST['payer_name']);
    $payer_email = mysqli_real_escape_string($conn, $_POST['payer_email']);
    
    // File upload handling
    $target_dir = "../uploads/receipts/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = basename($_FILES["receipt_file"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file is an actual image or PDF
    $allowed_types = array("jpg", "jpeg", "png", "gif", "pdf");
    if (!in_array($fileType, $allowed_types)) {
        echo "Sorry, only JPG, JPEG, PNG, GIF & PDF files are allowed.";
        $uploadOk = 0;
    }

    // Check file size (5MB limit)
    if ($_FILES["receipt_file"]["size"] > 5000000) {
        echo "Sorry, your file is too large. Maximum size is 5MB.";
        $uploadOk = 0;
    }

    // Generate unique filename if file already exists
    if (file_exists($target_file)) {
        $file_name = time() . "_" . $file_name;
        $target_file = $target_dir . $file_name;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($_FILES["receipt_file"]["tmp_name"], $target_file)) {
            // Insert into database
            $sql = "INSERT INTO payment (payer_name, payer_email, receipt_file, status) 
                    VALUES ('$payer_name', '$payer_email', '$file_name', 'pending')";
            
            if (mysqli_query($conn, $sql)) {
                echo "The file ". htmlspecialchars($file_name) . " has been uploaded and payment record created successfully!";
                echo "<br><a href='../index.html'>Return to Home</a>";
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
} else {
    echo "Invalid request method. Please use the form to submit your receipt.";
}
?>